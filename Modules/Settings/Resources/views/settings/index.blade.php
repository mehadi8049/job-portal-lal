@extends('core::layouts.app')

@section('title', __('Settings'))

@push('head')
<style>
    .settings-page {
        --st-ink: #0f172a;
        --st-muted: #64748b;
        --st-line: #e8edf5;
        --st-primary: #2563eb;
        --st-primary-soft: #eff6ff;
        --st-success: #10b981;
    }

    .settings-page .st-header {
        position: relative;
        overflow: hidden;
        border-radius: 1.25rem;
        padding: 1.75rem 2rem;
        color: #fff;
        background: linear-gradient(120deg, #0f172a 0%, #1e3a8a 52%, #0e7490 100%);
        box-shadow: 0 20px 45px -22px rgba(15, 23, 42, .65);
    }

    .settings-page .st-header::after {
        content: "";
        position: absolute;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        right: -110px;
        top: -150px;
        background: rgba(255, 255, 255, .10);
    }

    .settings-page .st-header-content { position: relative; z-index: 2; }

    .settings-page .st-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .3rem .75rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, .14);
        font-size: .72rem;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .settings-page .st-header h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin: .8rem 0 .35rem;
    }

    .settings-page .st-header p { color: rgba(255, 255, 255, .80); margin: 0; }
    .settings-page .st-header .btn { border-radius: .65rem; font-weight: 600; }

    .settings-page .st-card {
        background: #fff;
        border: 1px solid var(--st-line);
        border-radius: 1rem;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
        overflow: hidden;
    }

    .settings-page .st-card + .st-card { margin-top: 1rem; }

    .settings-page .st-card-head {
        display: flex;
        align-items: center;
        gap: .85rem;
        padding: 1.15rem 1.35rem;
        border-bottom: 1px solid var(--st-line);
    }

    .settings-page .st-card-head h5 {
        margin: 0;
        font-size: .98rem;
        font-weight: 700;
        color: var(--st-ink);
    }

    .settings-page .st-card-head .sub {
        font-size: .76rem;
        color: var(--st-muted);
    }

    .settings-page .st-icon {
        width: 42px;
        height: 42px;
        border-radius: .8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: .95rem;
        flex: 0 0 42px;
    }

    .settings-page .st-icon.blue { background: #eff6ff; color: #2563eb; }
    .settings-page .st-icon.indigo { background: #eef2ff; color: #4f46e5; }
    .settings-page .st-icon.teal { background: #ccfbf1; color: #0f766e; }
    .settings-page .st-icon.amber { background: #fef3c7; color: #b45309; }

    .settings-page .st-card-body { padding: 1.35rem; }

    .settings-page .form-label {
        font-size: .78rem;
        font-weight: 600;
        color: var(--st-ink);
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: .4rem;
    }

    .settings-page .form-control {
        border-radius: .6rem;
        border-color: #dfe6f0;
        min-height: 42px;
        font-size: .86rem;
        color: #334155;
    }

    .settings-page .form-control:focus {
        border-color: #93b4fd;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .12);
    }

    .settings-page textarea.form-control { min-height: auto; }

    .settings-page .help-block {
        font-size: .74rem;
        color: var(--st-muted);
        margin-top: .35rem;
        display: block;
    }

    .settings-page .st-upload {
        border: 1.5px dashed #d7e0ec;
        border-radius: .8rem;
        padding: .9rem;
        background: #f8fafc;
        transition: border-color .18s ease, background .18s ease;
    }

    .settings-page .st-upload:hover {
        border-color: #93b4fd;
        background: #f5f9ff;
    }

    .settings-page .st-upload .custom-file-label {
        border-radius: .5rem;
        border-color: #dfe6f0;
        font-size: .82rem;
        color: var(--st-muted);
        height: auto;
        padding: .55rem .75rem;
    }

    .settings-page .st-upload .custom-file-label::after {
        height: auto;
        padding: .55rem .75rem;
        background: #eef2f7;
        color: #334155;
        border-radius: 0 .5rem .5rem 0;
    }

    .settings-page .st-preview {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 92px;
        padding: .75rem;
        border-radius: .8rem;
        border: 1px solid var(--st-line);
        background-color: #fff;
        background-image: linear-gradient(45deg, #f1f5f9 25%, transparent 25%),
            linear-gradient(-45deg, #f1f5f9 25%, transparent 25%),
            linear-gradient(45deg, transparent 75%, #f1f5f9 75%),
            linear-gradient(-45deg, transparent 75%, #f1f5f9 75%);
        background-size: 16px 16px;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0;
    }

    .settings-page .st-preview.dark {
        background: #0f172a;
        background-image: none;
    }

    .settings-page .st-preview img { max-height: 46px; max-width: 100%; }

    .settings-page .st-preview-label {
        font-size: .7rem;
        font-weight: 600;
        color: var(--st-muted);
        text-transform: uppercase;
        letter-spacing: .05em;
        margin-bottom: .4rem;
    }

    .settings-page .st-side {
        position: sticky;
        top: 1rem;
    }

    .settings-page .st-side-card {
        background: #fff;
        border: 1px solid var(--st-line);
        border-radius: 1rem;
        padding: 1.25rem;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
    }

    .settings-page .st-side-card + .st-side-card { margin-top: 1rem; }
    .settings-page .st-side-card h6 {
        font-size: .82rem;
        font-weight: 700;
        color: var(--st-ink);
        text-transform: uppercase;
        letter-spacing: .05em;
        margin-bottom: .9rem;
    }

    .settings-page .st-quick-link {
        display: flex;
        align-items: center;
        gap: .7rem;
        padding: .6rem .7rem;
        border-radius: .65rem;
        color: #334155;
        font-size: .82rem;
        font-weight: 500;
        transition: background .15s ease, color .15s ease;
    }

    .settings-page .st-quick-link:hover {
        background: var(--st-primary-soft);
        color: var(--st-primary);
        text-decoration: none;
    }

    .settings-page .st-quick-link i { width: 18px; text-align: center; color: var(--st-muted); }
    .settings-page .st-quick-link:hover i { color: var(--st-primary); }

    .settings-page .st-tip {
        display: flex;
        gap: .65rem;
        padding: .55rem 0;
        font-size: .78rem;
        color: var(--st-muted);
        border-bottom: 1px dashed var(--st-line);
    }

    .settings-page .st-tip:last-child { border-bottom: 0; padding-bottom: 0; }
    .settings-page .st-tip i { color: var(--st-success); margin-top: .15rem; }

    .settings-page .st-save-bar {
        position: sticky;
        bottom: 1rem;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: .85rem 1.1rem;
        border-radius: .9rem;
        background: rgba(255, 255, 255, .92);
        border: 1px solid var(--st-line);
        box-shadow: 0 18px 35px -22px rgba(15, 23, 42, .4);
        backdrop-filter: blur(8px);
    }

    .settings-page .st-save-bar .hint { font-size: .78rem; color: var(--st-muted); }

    .settings-page .btn-primary {
        background: linear-gradient(120deg, #2563eb, #4f46e5);
        border: 0;
        border-radius: .6rem;
        font-weight: 600;
        padding: .55rem 1.2rem;
    }

    .settings-page .st-counter { font-size: .72rem; color: var(--st-muted); float: right; }
</style>
@endpush

@section('content')
<div class="settings-page">
    {{-- Header --}}
    <div class="st-header mb-4">
        <div class="st-header-content d-flex flex-wrap align-items-center justify-content-between">
            <div class="mb-3 mb-md-0">
                <span class="st-eyebrow"><i class="fas fa-sliders-h"></i> @lang('Configuration')</span>
                <h2>@lang('General settings')</h2>
                <p>@lang('Manage your site identity, branding assets and search engine metadata.')</p>
            </div>
            <div class="d-flex flex-wrap" style="gap: .5rem;">
                <a href="{{ url('/') }}" target="_blank" class="btn btn-light">
                    <i class="fas fa-external-link-alt mr-1"></i> @lang('View site')
                </a>
                <a href="{{ route('settings.dashboard') }}" class="btn btn-outline-light">
                    <i class="fas fa-chart-line mr-1"></i> @lang('Dashboard')
                </a>
            </div>
        </div>
    </div>

    <form role="form" method="post" action="{{ route('settings.general.update') }}" autocomplete="off" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-lg-8">
                {{-- Site identity --}}
                <div class="st-card">
                    <div class="st-card-head">
                        <span class="st-icon blue"><i class="fas fa-globe"></i></span>
                        <div>
                            <h5>@lang('Site identity')</h5>
                            <div class="sub">@lang('Basic information used across the platform')</div>
                        </div>
                    </div>
                    <div class="st-card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">@lang('Site URL')</label>
                                    <input type="text" name="APP_URL" value="{{ config('app.url') }}" class="form-control" placeholder="https://example.com">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">@lang('Site name')</label>
                                    <input type="text" name="APP_NAME" value="{{ config('app.name') }}" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">@lang('Site slogan')</label>
                                    <input type="text" name="SITE_SLOGAN" value="{{ config('app.SITE_SLOGAN') }}" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-md-0">
                                    <label class="form-label">@lang('Server IP')</label>
                                    <input type="text" name="SERVER_IP" value="{{ config('app.SERVER_IP') }}" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Branding --}}
                <div class="st-card">
                    <div class="st-card-head">
                        <span class="st-icon indigo"><i class="fas fa-palette"></i></span>
                        <div>
                            <h5>@lang('Branding assets')</h5>
                            <div class="sub">@lang('Upload a favicon and logos for light and dark backgrounds')</div>
                        </div>
                    </div>
                    <div class="st-card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">@lang('Favicon')</label>
                                    <div class="st-upload">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input st-file-input" id="logo_favicon" name="logo_favicon" accept="image/*">
                                            <label class="custom-file-label" for="logo_favicon">@lang('Choose favicon')</label>
                                        </div>
                                    </div>
                                    <small class="help-block">@lang('Recommended size: :size', ['size' => '48x48'])</small>
                                </div>
                                <div class="st-preview-label">@lang('Current favicon')</div>
                                <div class="st-preview">
                                    <img src="{{ asset(config('app.logo_favicon'))}}" alt="@lang('Favicon')" id="preview_favicon">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">@lang('Logo')</label>
                                    <div class="st-upload">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input st-file-input" id="logo_frontend" name="logo_frontend" accept="image/*">
                                            <label class="custom-file-label" for="logo_frontend">@lang('Choose logo')</label>
                                        </div>
                                    </div>
                                    <small class="help-block">@lang('Recommended size: :size', ['size' => '170x45'])</small>
                                </div>
                                <div class="st-preview-label">@lang('Current logo')</div>
                                <div class="st-preview">
                                    <img src="{{ asset(config('app.logo_frontend')) }}" alt="@lang('Logo')" id="preview_logo">
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group mb-md-0">
                                    <label class="form-label">@lang('Logo light')</label>
                                    <div class="st-upload">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input st-file-input" id="logo_light" name="logo_light" accept="image/*">
                                            <label class="custom-file-label" for="logo_light">@lang('Choose light logo')</label>
                                        </div>
                                    </div>
                                    <small class="help-block">@lang('Recommended size: :size', ['size' => '170x45'])</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="st-preview-label">@lang('Preview on dark background')</div>
                                <div class="st-preview dark">
                                    <img src="{{ asset(config('app.logo_light')) }}" alt="@lang('Logo light')" id="preview_logo_light">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SEO --}}
                <div class="st-card">
                    <div class="st-card-head">
                        <span class="st-icon teal"><i class="fas fa-search"></i></span>
                        <div>
                            <h5>@lang('Search engine optimization')</h5>
                            <div class="sub">@lang('How your site appears in search results')</div>
                        </div>
                    </div>
                    <div class="st-card-body">
                        <div class="form-group">
                            <label class="form-label">@lang('Description') <span class="st-counter" id="description_counter"></span></label>
                            <textarea name="SITE_DESCRIPTION" id="SITE_DESCRIPTION" rows="3" class="form-control">{{ config('app.SITE_DESCRIPTION') }}</textarea>
                            <small class="help-block">@lang('Recommended length of the description is 150-160 characters')</small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">@lang('Keywords')</label>
                            <textarea name="SITE_KEYWORDS" rows="3" class="form-control">{{ config('app.SITE_KEYWORDS')}}</textarea>
                            <small class="help-block">@lang('Separate keywords with commas')</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label class="form-label">@lang('Skins')</label>
                                    <select name="SITE_LANDING" class="form-control">
                                        @foreach($skins as $item)
                                            <option value="{{ $item }}" {{ $item == config('app.SITE_LANDING') ? 'selected' : '' }}>{{ $item }}</option>
                                        @endforeach
                                    </select>
                                    <small class="help-block">@lang('Choose the public landing theme')</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="st-save-bar mt-3">
                    <span class="hint"><i class="fas fa-info-circle mr-1"></i> @lang('Changes apply to the public website immediately after saving.')</span>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> @lang('Save settings')
                    </button>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="st-side">
                    <div class="st-side-card">
                        <h6>@lang('Quick links')</h6>
                        <a href="{{ route('settings.localization') }}" class="st-quick-link">
                            <i class="fas fa-language"></i> @lang('Localization')
                            <i class="fas fa-chevron-right ml-auto" style="font-size:.65rem;"></i>
                        </a>
                        <a href="{{ route('settings.email') }}" class="st-quick-link">
                            <i class="fas fa-envelope"></i> @lang('Email settings')
                            <i class="fas fa-chevron-right ml-auto" style="font-size:.65rem;"></i>
                        </a>
                        <a href="{{ route('settings.integrations') }}" class="st-quick-link">
                            <i class="fas fa-plug"></i> @lang('Integrations')
                            <i class="fas fa-chevron-right ml-auto" style="font-size:.65rem;"></i>
                        </a>
                        <a href="{{ route('settings.manage-ads') }}" class="st-quick-link">
                            <i class="fas fa-ad"></i> @lang('Manage ads')
                            <i class="fas fa-chevron-right ml-auto" style="font-size:.65rem;"></i>
                        </a>
                    </div>

                    <div class="st-side-card">
                        <h6>@lang('Brand preview')</h6>
                        <div class="st-preview mb-2">
                            <img src="{{ asset(config('app.logo_frontend')) }}" alt="@lang('Logo')" style="max-height: 40px;">
                        </div>
                        <div class="st-preview dark">
                            <img src="{{ asset(config('app.logo_light')) }}" alt="@lang('Logo light')" style="max-height: 40px;">
                        </div>
                        <p class="help-block mb-0 mt-2">@lang('Make sure your logo stays readable on both light and dark backgrounds.')</p>
                    </div>

                    <div class="st-side-card">
                        <h6>@lang('Good to know')</h6>
                        <div class="st-tip">
                            <i class="fas fa-check-circle"></i>
                            <span>@lang('Use a square PNG favicon for crisp browser tabs.')</span>
                        </div>
                        <div class="st-tip">
                            <i class="fas fa-check-circle"></i>
                            <span>@lang('Keep the meta description between 150-160 characters.')</span>
                        </div>
                        <div class="st-tip">
                            <i class="fas fa-check-circle"></i>
                            <span>@lang('Upload a transparent light logo for dark headers.')</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@stop

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var description = document.getElementById('SITE_DESCRIPTION');
        var counter = document.getElementById('description_counter');

        function updateCounter() {
            if (!description || !counter) {
                return;
            }

            var length = description.value.length;
            counter.textContent = length + ' / 160';
            counter.style.color = length > 160 ? '#ef4444' : '#64748b';
        }

        if (description) {
            description.addEventListener('input', updateCounter);
            updateCounter();
        }

        document.querySelectorAll('.st-file-input').forEach(function (input) {
            input.addEventListener('change', function () {
                var label = input.nextElementSibling;
                if (label && input.files.length > 0) {
                    label.textContent = input.files[0].name;
                }

                var previewMap = {
                    logo_favicon: 'preview_favicon',
                    logo_frontend: 'preview_logo',
                    logo_light: 'preview_logo_light'
                };

                var previewId = previewMap[input.id];
                var preview = previewId ? document.getElementById(previewId) : null;

                if (preview && input.files && input.files[0]) {
                    preview.src = URL.createObjectURL(input.files[0]);
                }
            });
        });
    });
</script>
@endpush
