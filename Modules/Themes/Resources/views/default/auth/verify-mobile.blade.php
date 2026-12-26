@extends('themes::default.layout')
@section('content')
<div class="row m-0">
    <div class="col-md-6 p-0">
        <div class="half">
            <div class="login-logo">
                <a href="{{ url('/') }}">
                    <img src="{{ asset(config('app.logo_frontend')) }}" height="50" alt="logo">
                </a>
            </div>

            <h4 class="mb-2">@lang('Verify your mobile number')</h4>
            <p class="text-muted mb-3">
                @lang('Enter the 6-digit OTP sent to') <strong>{{ $maskedMobile }}</strong>.
            </p>

            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="list-unstyled mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="actionLogin mb-3" action="{{ route('mobile.verify.submit') }}" method="post">
                @csrf
                <div class="form-group first">
                    <input class="form-control text-center font-weight-bold" type="text" name="otp"
                        inputmode="numeric" maxlength="6" pattern="\d{6}" autocomplete="one-time-code"
                        placeholder="@lang('Enter 6-digit OTP')" required autofocus
                        style="letter-spacing: 0.35em; font-size: 1.25rem;">
                </div>
                <button class="btn btn-block btn-primary mt-2" type="submit">@lang('Verify Mobile')</button>
            </form>

            <form action="{{ route('mobile.verify.resend') }}" method="post" class="mb-3">
                @csrf
                <button class="btn btn-block btn-outline-secondary" type="submit" id="resendOtpBtn"
                    data-retry="{{ (int) ($retryAfter ?? 0) }}" {{ ($retryAfter ?? 0) > 0 ? 'disabled' : '' }}>
                    @if (($retryAfter ?? 0) > 0)
                        @lang('Resend OTP in') <span id="resendOtpTimer">{{ (int) $retryAfter }}</span>s
                    @else
                        @lang('Resend OTP')
                    @endif
                </button>
            </form>

            <p class="mt-2 mb-0 text-center">
                <a href="{{ route('logout') }}">@lang('Log out')</a>
            </p>
        </div>
    </div>
    <div class="col-md-6 bg-auth-layout"></div>
</div>

@if (($retryAfter ?? 0) > 0)
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var btn = document.getElementById('resendOtpBtn');
            var timerEl = document.getElementById('resendOtpTimer');
            if (!btn || !timerEl) return;
            var remaining = parseInt(btn.getAttribute('data-retry'), 10) || 0;
            var interval = setInterval(function () {
                remaining -= 1;
                if (remaining <= 0) {
                    clearInterval(interval);
                    btn.disabled = false;
                    btn.textContent = @json(__('Resend OTP'));
                    return;
                }
                timerEl.textContent = remaining;
            }, 1000);
        });
    </script>
    @endpush
@endif
@endsection
