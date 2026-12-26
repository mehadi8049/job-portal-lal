<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Modules\User\Entities\User;

class SmsService
{
    public function isEnabled(): bool
    {
        return filter_var(config('services.sms.enabled', false), FILTER_VALIDATE_BOOLEAN);
    }

    public function isOtpEnabled(): bool
    {
        return $this->isEnabled()
            && filter_var(config('services.sms.otp_enabled', false), FILTER_VALIDATE_BOOLEAN);
    }

    public function provider(): string
    {
        return (string) (config('services.sms.provider') ?: 'ismsbd');
    }

    public function isConfigured(): bool
    {
        if ($this->provider() !== 'ismsbd') {
            return false;
        }

        return filled(config('services.sms.ismsbd.api_url'))
            && filled(config('services.sms.ismsbd.api_key'))
            && filled(config('services.sms.ismsbd.sender_id'));
    }

    public function ismsbdOptions(): array
    {
        $method = strtoupper((string) (config('services.sms.ismsbd.method') ?: 'POST'));
        $postFormat = strtolower((string) (config('services.sms.ismsbd.post_format') ?: 'json'));
        $authMode = strtolower((string) (config('services.sms.ismsbd.auth_mode') ?: 'param'));
        $recipientFormat = (string) (config('services.sms.ismsbd.recipient_format') ?: '880');

        return [
            'method'           => in_array($method, ['GET', 'POST'], true) ? $method : 'POST',
            'post_format'      => in_array($postFormat, ['json', 'form'], true) ? $postFormat : 'json',
            'auth_mode'        => in_array($authMode, ['param', 'bearer'], true) ? $authMode : 'param',
            'key_param'        => trim((string) (config('services.sms.ismsbd.key_param') ?: 'api_key')),
            'sender_param'     => trim((string) (config('services.sms.ismsbd.sender_param') ?: 'senderid')),
            'recipient_param'  => trim((string) (config('services.sms.ismsbd.recipient_param') ?: 'numbers')),
            'message_param'    => trim((string) (config('services.sms.ismsbd.message_param') ?: 'msg')),
            'recipient_format' => in_array($recipientFormat, ['880', '+880', '01'], true) ? $recipientFormat : '880',
        ];
    }

    public function statusSummary(): array
    {
        return array_merge([
            'enabled'     => $this->isEnabled(),
            'otp_enabled' => $this->isOtpEnabled(),
            'configured'  => $this->isConfigured(),
            'provider'    => $this->provider(),
            'api_url'     => (string) config('services.sms.ismsbd.api_url', ''),
            'sender_id'   => (string) config('services.sms.ismsbd.sender_id', ''),
            'has_api_key' => filled(config('services.sms.ismsbd.api_key')),
        ], $this->ismsbdOptions());
    }

    public function formatRecipientForGateway(string $normalized, ?string $format = null): string
    {
        $format = $format ?: $this->ismsbdOptions()['recipient_format'];
        $digits = preg_replace('/\D+/', '', $normalized) ?? '';

        if ($format === '+880') {
            return strpos($digits, '88') === 0 ? '+' . $digits : '+88' . $digits;
        }

        if ($format === '880') {
            return strpos($digits, '88') === 0 ? $digits : '88' . $digits;
        }

        return strpos($digits, '8801') === 0 ? substr($digits, 2) : $digits;
    }

    /**
     * Parse raw comma/semicolon/newline separated mobile numbers into valid unique BD numbers.
     *
     * @param  string  $raw
     * @return array{valid: string[], invalid: string[]}
     */
    public function parseRecipientInput(string $raw): array
    {
        $parts = preg_split('/[\r\n,;]+/', $raw) ?: [];
        $valid = [];
        $invalid = [];

        foreach ($parts as $part) {
            $token = trim($part);
            if ($token === '') {
                continue;
            }

            $normalized = User::normalizeMobile($token);
            if ($normalized !== null && preg_match(User::MOBILE_REGEX, $normalized) === 1) {
                $valid[$normalized] = $normalized;
            } else {
                $invalid[] = $token;
            }
        }

        return [
            'valid'   => array_values($valid),
            'invalid' => $invalid,
        ];
    }

    /**
     * Send a single SMS message.
     *
     * @return array{success: bool, message: string, count: int}
     */
    public function send(string $mobile, string $message): array
    {
        $normalized = User::normalizeMobile($mobile);
        if ($normalized === null || preg_match(User::MOBILE_REGEX, $normalized) !== 1) {
            return [
                'success' => false,
                'message' => __('Invalid Bangladesh mobile number: :number', ['number' => $mobile]),
                'count'   => 0,
            ];
        }

        return $this->sendBulk([$normalized], $message);
    }

    /**
     * Send a bulk SMS message to one or more normalized Bangladesh mobile numbers.
     *
     * @param  string[]  $mobiles
     * @return array{success: bool, message: string, count: int}
     */
    public function sendBulk(array $mobiles, string $message): array
    {
        if (!$this->isEnabled()) {
            return [
                'success' => false,
                'message' => __('Bulk SMS is currently disabled in SMS Settings.'),
                'count'   => 0,
            ];
        }

        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'message' => __('SMS gateway credentials are incomplete. Please configure API URL, API Key, and Sender ID first.'),
                'count'   => 0,
            ];
        }

        $recipients = [];
        foreach ($mobiles as $mobile) {
            $normalized = User::normalizeMobile($mobile);
            if ($normalized !== null && preg_match(User::MOBILE_REGEX, $normalized) === 1) {
                $recipients[$normalized] = $normalized;
            }
        }

        $recipients = array_values($recipients);
        if (empty($recipients)) {
            return [
                'success' => false,
                'message' => __('No valid Bangladesh mobile numbers found for the selected recipients.'),
                'count'   => 0,
            ];
        }

        return $this->sendViaIsmsbd($recipients, $message);
    }

    /**
     * Dispatch via ISMSBD HTTP API using configurable request mapping.
     * Adjust parameter names, HTTP method, and auth mode in /settings/sms to match
     * https://login.ismsbd.com/developer/api-info.
     *
     * @param  string[]  $recipients
     * @return array{success: bool, message: string, count: int}
     */
    protected function sendViaIsmsbd(array $recipients, string $message): array
    {
        $apiUrl = trim((string) config('services.sms.ismsbd.api_url'));
        $apiKey = trim((string) config('services.sms.ismsbd.api_key'));
        $senderId = trim((string) config('services.sms.ismsbd.sender_id'));
        $options = $this->ismsbdOptions();

        $formattedRecipients = array_map(function ($number) use ($options) {
            return $this->formatRecipientForGateway($number, $options['recipient_format']);
        }, $recipients);

        $payload = [
            $options['sender_param']    => $senderId,
            $options['recipient_param'] => implode(',', $formattedRecipients),
            $options['message_param']   => $message,
        ];

        $client = Http::timeout(15)->acceptJson();

        if ($options['auth_mode'] === 'bearer') {
            $client = $client->withToken($apiKey);
        } else {
            $payload[$options['key_param']] = $apiKey;
        }

        try {
            if ($options['method'] === 'GET') {
                $response = $client->get($apiUrl, $payload);
            } elseif ($options['post_format'] === 'form') {
                $response = $client->asForm()->post($apiUrl, $payload);
            } else {
                $response = $client->post($apiUrl, $payload);
            }
        } catch (\Throwable $e) {
            Log::error('ISMSBD SMS HTTP request failed.', [
                'error'           => $e->getMessage(),
                'recipient_count' => count($recipients),
            ]);

            return [
                'success' => false,
                'message' => __('Failed to connect to SMS gateway: :error', ['error' => $e->getMessage()]),
                'count'   => 0,
            ];
        }

        $status = $response->status();
        $body = trim($response->body());
        $json = $response->json();

        if (!$response->successful()) {
            Log::warning('ISMSBD SMS gateway returned non-success HTTP status.', [
                'http_status'     => $status,
                'response_body'   => mb_substr($body, 0, 500),
                'recipient_count' => count($recipients),
            ]);

            return [
                'success' => false,
                'message' => __('SMS gateway returned HTTP :status: :body', [
                    'status' => $status,
                    'body'   => mb_substr($body, 0, 200) ?: __('Empty response'),
                ]),
                'count'   => 0,
            ];
        }

        if (is_array($json) && $this->isGatewayErrorResponse($json)) {
            $gatewayMsg = $json['error_message']
                ?? $json['message']
                ?? (is_string($json['error'] ?? null) ? $json['error'] : null)
                ?? $json['msg']
                ?? mb_substr($body, 0, 200);
            if (!is_string($gatewayMsg)) {
                $gatewayMsg = mb_substr($body, 0, 200);
            }
            if (!empty($json['error_code'])) {
                $gatewayMsg .= ' (code ' . $json['error_code'] . ')';
            }

            Log::warning('ISMSBD SMS gateway reported an error.', [
                'http_status'      => $status,
                'response_body'    => mb_substr($body, 0, 500),
                'recipient_count'  => count($recipients),
                'method'           => $options['method'],
                'post_format'      => $options['post_format'],
                'auth_mode'        => $options['auth_mode'],
                'recipient_param'  => $options['recipient_param'],
                'recipient_format' => $options['recipient_format'],
                'sample_recipient' => preg_replace('/(\d{5})\d+(\d{4})/', '$1****$2', $formattedRecipients[0] ?? ''),
            ]);

            return [
                'success' => false,
                'message' => __('SMS gateway error: :error', ['error' => $gatewayMsg]),
                'count'   => 0,
            ];
        }

        Log::info('ISMSBD SMS submitted.', [
            'http_status'     => $status,
            'recipient_count' => count($recipients),
        ]);

        return [
            'success' => true,
            'message' => __('SMS submitted successfully to :count recipient(s).', ['count' => count($recipients)]),
            'count'   => count($recipients),
        ];
    }

    protected function isGatewayErrorResponse(array $json): bool
    {
        if (array_key_exists('success', $json) && $json['success'] === false) {
            return true;
        }

        if (array_key_exists('status', $json)) {
            $status = is_string($json['status']) ? strtolower(trim($json['status'])) : $json['status'];
            if ($status === false || in_array($status, ['error', 'failed', 'fail', 'false', '0'], true)) {
                return true;
            }
        }

        if (!empty($json['error'])) {
            return true;
        }

        if (!empty($json['error_code'])) {
            return true;
        }

        return false;
    }
}
