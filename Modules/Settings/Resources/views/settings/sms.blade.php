@extends('core::layouts.app')

@section('title', __('SMS Settings & Bulk SMS'))

@section('content')
@php
    $activeTab = session('active_sms_tab', $errors->hasAny(['target', 'recipients', 'message']) ? 'bulk' : 'gateway');
@endphp

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">@lang('Bulk SMS Control')</h1>
    <a href="{{ route('settings.dashboard') }}" class="btn btn-sm btn-secondary">
        <i class="fas fa-arrow-left mr-1"></i> @lang('Back to Dashboard')
    </a>
</div>

<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
        <div class="card border-left-{{ $smsStatus['enabled'] ? 'success' : 'secondary' }} shadow-sm h-100 py-2">
            <div class="card-body py-2">
                <div class="text-xs font-weight-bold text-uppercase text-muted mb-1">@lang('Bulk SMS Gateway')</div>
                <div class="h5 mb-0 font-weight-bold {{ $smsStatus['enabled'] ? 'text-success' : 'text-secondary' }}">
                    {{ $smsStatus['enabled'] ? __('Enabled') : __('Disabled') }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3 mb-xl-0">
        <div class="card border-left-{{ $smsStatus['configured'] ? 'info' : 'warning' }} shadow-sm h-100 py-2">
            <div class="card-body py-2">
                <div class="text-xs font-weight-bold text-uppercase text-muted mb-1">@lang('API Credentials')</div>
                <div class="h5 mb-0 font-weight-bold {{ $smsStatus['configured'] ? 'text-info' : 'text-warning' }}">
                    {{ $smsStatus['configured'] ? __('Configured') : __('Incomplete') }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3 mb-md-0">
        <div class="card border-left-{{ $smsStatus['otp_enabled'] ? 'primary' : 'secondary' }} shadow-sm h-100 py-2">
            <div class="card-body py-2">
                <div class="text-xs font-weight-bold text-uppercase text-muted mb-1">@lang('Registration OTP')</div>
                <div class="h5 mb-0 font-weight-bold {{ $smsStatus['otp_enabled'] ? 'text-primary' : 'text-secondary' }}">
                    {{ $smsStatus['otp_enabled'] ? __('Enabled') : __('Disabled') }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-left-dark shadow-sm h-100 py-2">
            <div class="card-body py-2">
                <div class="text-xs font-weight-bold text-uppercase text-muted mb-1">@lang('Users with Mobile')</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($recipientCounts['all']) }}</div>
            </div>
        </div>
    </div>
</div>

<div class="alert alert-info">
    <i class="fas fa-info-circle mr-1"></i>
    @lang('Gateway credentials saved here override .env values. If ISMSBD returns a parameter/auth error when sending, expand "Advanced API Request Mapping" below and match the fields to login.ismsbd.com/developer/api-info.')
</div>

<div class="card shadow-sm">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs">
            <li class="nav-item">
                <a class="nav-link {{ $activeTab === 'gateway' ? 'active' : '' }}" href="#tab_sms_gateway" data-toggle="tab">
                    <i class="fas fa-cogs mr-1"></i> @lang('Gateway Settings')
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $activeTab === 'bulk' ? 'active' : '' }}" href="#tab_bulk_sms" data-toggle="tab">
                    <i class="fas fa-paper-plane mr-1"></i> @lang('Send Bulk SMS')
                </a>
            </li>
        </ul>
    </div>

    <div class="card-body">
        <div class="tab-content">
            <div class="tab-pane {{ $activeTab === 'gateway' ? 'active' : '' }}" id="tab_sms_gateway">
                <form role="form" method="post" action="{{ route('settings.general.update', 'sms') }}" autocomplete="off">
                    @csrf

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">@lang('Bulk SMS Status')</label>
                                <select name="SMS_ENABLED" class="form-control">
                                    <option value="0" {{ !$smsStatus['enabled'] ? 'selected' : '' }}>@lang('Disabled')</option>
                                    <option value="1" {{ $smsStatus['enabled'] ? 'selected' : '' }}>@lang('Enabled')</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">@lang('Registration OTP Verification')</label>
                                <select name="SMS_OTP_ENABLED" class="form-control">
                                    <option value="0" {{ !filter_var(config('services.sms.otp_enabled', false), FILTER_VALIDATE_BOOLEAN) ? 'selected' : '' }}>@lang('Disabled')</option>
                                    <option value="1" {{ filter_var(config('services.sms.otp_enabled', false), FILTER_VALIDATE_BOOLEAN) ? 'selected' : '' }}>@lang('Enabled')</option>
                                </select>
                                <small class="form-text text-muted">@lang('Requires Bulk SMS Status to be Enabled.')</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">@lang('SMS Provider')</label>
                                <select name="SMS_PROVIDER" class="form-control">
                                    <option value="ismsbd" {{ $smsStatus['provider'] === 'ismsbd' ? 'selected' : '' }}>ISMSBD</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h5 class="mb-3">@lang('ISMSBD Credentials')</h5>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('API URL')</label>
                                <input type="url" name="ISMSBD_API_URL" value="{{ old('ISMSBD_API_URL', $smsStatus['api_url']) }}"
                                    class="form-control" placeholder="https://login.ismsbd.com/...">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Sender ID')</label>
                                <input type="text" name="ISMSBD_SENDER_ID" value="{{ old('ISMSBD_SENDER_ID', $smsStatus['sender_id']) }}"
                                    class="form-control" placeholder="@lang('Approved masking or non-masking Sender ID')">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('API Key / Token')</label>
                                <div class="input-group">
                                    <input type="password" name="ISMSBD_API_KEY" id="ismsbd_api_key"
                                        value="{{ old('ISMSBD_API_KEY', config('services.sms.ismsbd.api_key')) }}"
                                        class="form-control" autocomplete="new-password"
                                        placeholder="@lang('Enter API Key / Token')">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-secondary" id="toggleSmsApiKey" title="@lang('Show/Hide')">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                @if ($smsStatus['has_api_key'])
                                    <small class="form-text text-success">@lang('An API key is currently saved.')</small>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-2 mb-3">
                        <a class="small font-weight-bold" data-toggle="collapse" href="#smsAdvancedMapping" role="button" aria-expanded="false" aria-controls="smsAdvancedMapping">
                            <i class="fas fa-sliders-h mr-1"></i> @lang('Advanced API Request Mapping')
                        </a>
                        <div class="collapse mt-3 border rounded p-3 bg-light" id="smsAdvancedMapping">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label">@lang('HTTP Method')</label>
                                        <select name="ISMSBD_METHOD" class="form-control">
                                            <option value="POST" {{ ($smsStatus['method'] ?? 'POST') === 'POST' ? 'selected' : '' }}>POST</option>
                                            <option value="GET" {{ ($smsStatus['method'] ?? '') === 'GET' ? 'selected' : '' }}>GET</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label">@lang('POST Body Format')</label>
                                        <select name="ISMSBD_POST_FORMAT" class="form-control">
                                            <option value="json" {{ ($smsStatus['post_format'] ?? 'json') === 'json' ? 'selected' : '' }}>JSON</option>
                                            <option value="form" {{ ($smsStatus['post_format'] ?? '') === 'form' ? 'selected' : '' }}>Form Data</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label">@lang('Auth Mode')</label>
                                        <select name="ISMSBD_AUTH_MODE" class="form-control">
                                            <option value="param" {{ ($smsStatus['auth_mode'] ?? 'param') === 'param' ? 'selected' : '' }}>@lang('API Key Parameter')</option>
                                            <option value="bearer" {{ ($smsStatus['auth_mode'] ?? '') === 'bearer' ? 'selected' : '' }}>Bearer Token Header</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label">@lang('Recipient Format')</label>
                                        <select name="ISMSBD_RECIPIENT_FORMAT" class="form-control">
                                            <option value="880" {{ ($smsStatus['recipient_format'] ?? '880') === '880' ? 'selected' : '' }}>88017XXXXXXXX</option>
                                            <option value="+880" {{ ($smsStatus['recipient_format'] ?? '') === '+880' ? 'selected' : '' }}>+88017XXXXXXXX</option>
                                            <option value="01" {{ ($smsStatus['recipient_format'] ?? '') === '01' ? 'selected' : '' }}>017XXXXXXXX</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group mb-md-0">
                                        <label class="form-label">@lang('API Key Param Name')</label>
                                        <input type="text" name="ISMSBD_KEY_PARAM" value="{{ old('ISMSBD_KEY_PARAM', $smsStatus['key_param'] ?? 'api_key') }}" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-md-0">
                                        <label class="form-label">@lang('Sender ID Param Name')</label>
                                        <input type="text" name="ISMSBD_SENDER_PARAM" value="{{ old('ISMSBD_SENDER_PARAM', $smsStatus['sender_param'] ?? 'senderid') }}" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-md-0">
                                        <label class="form-label">@lang('Recipient Param Name')</label>
                                        <input type="text" name="ISMSBD_RECIPIENT_PARAM" value="{{ old('ISMSBD_RECIPIENT_PARAM', $smsStatus['recipient_param'] ?? 'numbers') }}" class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-0">
                                        <label class="form-label">@lang('Message Param Name')</label>
                                        <input type="text" name="ISMSBD_MESSAGE_PARAM" value="{{ old('ISMSBD_MESSAGE_PARAM', $smsStatus['message_param'] ?? 'msg') }}" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mt-3">
                        <i class="fe fe-save mr-2"></i> @lang('Save SMS Settings')
                    </button>
                </form>
            </div>

            <div class="tab-pane {{ $activeTab === 'bulk' ? 'active' : '' }}" id="tab_bulk_sms">
                <form role="form" method="post" action="{{ route('settings.sms.send') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Target Audience')</label>
                                @php $selectedTarget = old('target', 'custom'); @endphp
                                <select name="target" id="sms_target" class="form-control">
                                    <option value="custom" {{ $selectedTarget === 'custom' ? 'selected' : '' }}>
                                        @lang('Custom mobile number(s)')
                                    </option>
                                    <option value="candidate" {{ $selectedTarget === 'candidate' ? 'selected' : '' }}>
                                        @lang('All Candidates') ({{ number_format($recipientCounts['candidate']) }})
                                    </option>
                                    <option value="employer" {{ $selectedTarget === 'employer' ? 'selected' : '' }}>
                                        @lang('All Employers') ({{ number_format($recipientCounts['employer']) }})
                                    </option>
                                    <option value="all" {{ $selectedTarget === 'all' ? 'selected' : '' }}>
                                        @lang('All Users') ({{ number_format($recipientCounts['all']) }})
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group" id="sms_custom_recipients_group">
                        <label class="form-label">@lang('Mobile Numbers')</label>
                        <textarea name="recipients" rows="3" class="form-control"
                            placeholder="@lang('Enter Bangladesh mobile numbers separated by comma or new line (e.g. 017XXXXXXXX, +88018XXXXXXXX)')">{{ old('recipients') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">@lang('Message')</label>
                        <textarea name="message" id="sms_message" rows="4" maxlength="1000" class="form-control" required
                            placeholder="@lang('Type your SMS message here...')">{{ old('message') }}</textarea>
                        <small class="form-text text-muted" id="sms_counter">0 @lang('characters') · 0 @lang('SMS segment(s)')</small>
                    </div>

                    <button type="submit" class="btn btn-success btn-block">
                        <i class="fas fa-paper-plane mr-2"></i> @lang('Send Bulk SMS')
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toggleBtn = document.getElementById('toggleSmsApiKey');
        var apiKeyInput = document.getElementById('ismsbd_api_key');
        if (toggleBtn && apiKeyInput) {
            toggleBtn.addEventListener('click', function () {
                var isPassword = apiKeyInput.type === 'password';
                apiKeyInput.type = isPassword ? 'text' : 'password';
                toggleBtn.innerHTML = isPassword ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
            });
        }

        var targetSelect = document.getElementById('sms_target');
        var customGroup = document.getElementById('sms_custom_recipients_group');
        function syncTargetVisibility() {
            if (!targetSelect || !customGroup) return;
            customGroup.style.display = targetSelect.value === 'custom' ? '' : 'none';
        }
        if (targetSelect) {
            targetSelect.addEventListener('change', syncTargetVisibility);
            syncTargetVisibility();
        }

        var messageInput = document.getElementById('sms_message');
        var counter = document.getElementById('sms_counter');
        function updateCounter() {
            if (!messageInput || !counter) return;
            var text = messageInput.value;
            var len = text.length;
            var isUnicode = /[^\x00-\x7F]/.test(text);
            var perSegment = isUnicode ? 70 : 160;
            var segments = len === 0 ? 0 : Math.ceil(len / perSegment);
            counter.textContent = len + ' characters · ' + segments + ' SMS segment(s)' + (isUnicode ? ' (Unicode)' : '');
        }
        if (messageInput) {
            messageInput.addEventListener('input', updateCounter);
            updateCounter();
        }
    });
</script>
@endpush
