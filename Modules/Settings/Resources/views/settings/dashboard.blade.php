@extends('core::layouts.app')
@section('title', __('Dashboard'))

@push('head')
<style>
    .admin-dashboard {
        --ad-ink: #0f172a;
        --ad-muted: #64748b;
        --ad-line: #e8edf5;
        --ad-primary: #2563eb;
        --ad-primary-soft: #eff6ff;
    }

    .admin-dashboard .ad-hero {
        position: relative;
        overflow: hidden;
        border-radius: 1.25rem;
        padding: 2rem;
        color: #fff;
        background: linear-gradient(120deg, #0f172a 0%, #1e3a8a 48%, #0f766e 100%);
        box-shadow: 0 20px 45px -20px rgba(15, 23, 42, .7);
    }

    .admin-dashboard .ad-hero::after {
        content: "";
        position: absolute;
        width: 360px;
        height: 360px;
        border-radius: 50%;
        right: -120px;
        top: -150px;
        background: rgba(255, 255, 255, .10);
    }

    .admin-dashboard .ad-hero::before {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        right: 100px;
        bottom: -160px;
        background: rgba(255, 255, 255, .07);
    }

    .admin-dashboard .ad-hero-content { position: relative; z-index: 2; }

    .admin-dashboard .ad-eyebrow {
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

    .admin-dashboard .ad-hero h2 {
        font-size: 1.9rem;
        font-weight: 700;
        margin: .9rem 0 .35rem;
    }

    .admin-dashboard .ad-hero p { color: rgba(255, 255, 255, .80); margin-bottom: 1.25rem; }
    .admin-dashboard .ad-hero .btn { border-radius: .65rem; font-weight: 600; }

    .admin-dashboard .ad-pulse {
        position: relative;
        z-index: 2;
        min-width: 250px;
        background: rgba(255, 255, 255, .12);
        border: 1px solid rgba(255, 255, 255, .20);
        border-radius: 1rem;
        padding: 1rem 1.15rem;
        backdrop-filter: blur(8px);
    }

    .admin-dashboard .ad-pulse-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: .55rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, .16);
    }

    .admin-dashboard .ad-pulse-row:last-child { border-bottom: 0; }
    .admin-dashboard .ad-pulse-row .label { font-size: .78rem; color: rgba(255, 255, 255, .78); }
    .admin-dashboard .ad-pulse-row .value { font-size: 1.15rem; font-weight: 700; }

    .admin-dashboard .ad-kpi {
        background: #fff;
        border: 1px solid var(--ad-line);
        border-radius: 1rem;
        padding: 1.15rem 1.25rem;
        height: 100%;
        transition: transform .18s ease, box-shadow .18s ease;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
    }

    .admin-dashboard .ad-kpi:hover {
        transform: translateY(-3px);
        box-shadow: 0 18px 35px -22px rgba(15, 23, 42, .35);
    }

    .admin-dashboard .ad-kpi-top { display: flex; align-items: flex-start; justify-content: space-between; }

    .admin-dashboard .ad-icon {
        width: 44px;
        height: 44px;
        border-radius: .85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex: 0 0 44px;
    }

    .admin-dashboard .ad-icon.blue { background: #eff6ff; color: #2563eb; }
    .admin-dashboard .ad-icon.indigo { background: #eef2ff; color: #4f46e5; }
    .admin-dashboard .ad-icon.teal { background: #ccfbf1; color: #0f766e; }
    .admin-dashboard .ad-icon.amber { background: #fef3c7; color: #b45309; }
    .admin-dashboard .ad-icon.emerald { background: #d1fae5; color: #047857; }
    .admin-dashboard .ad-icon.rose { background: #ffe4e6; color: #be123c; }
    .admin-dashboard .ad-icon.sky { background: #e0f2fe; color: #0284c7; }

    .admin-dashboard .ad-kpi .ad-value {
        font-size: 1.85rem;
        font-weight: 700;
        color: var(--ad-ink);
        line-height: 1.1;
        margin-top: .8rem;
    }

    .admin-dashboard .ad-kpi .ad-label {
        font-size: .78rem;
        font-weight: 600;
        color: var(--ad-muted);
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .admin-dashboard .ad-kpi .ad-hint { font-size: .76rem; color: var(--ad-muted); margin-top: .35rem; }

    .admin-dashboard .ad-panel {
        background: #fff;
        border: 1px solid var(--ad-line);
        border-radius: 1rem;
        height: 100%;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
    }

    .admin-dashboard .ad-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.1rem 1.25rem .35rem;
    }

    .admin-dashboard .ad-panel-head h5 { margin: 0; font-size: .98rem; font-weight: 700; color: var(--ad-ink); }
    .admin-dashboard .ad-panel-head .sub { font-size: .76rem; color: var(--ad-muted); }
    .admin-dashboard .ad-panel-body { padding: 1rem 1.25rem 1.25rem; }

    .admin-dashboard .ad-chart { position: relative; height: 260px; }

    .admin-dashboard .ad-legend { list-style: none; padding: 0; margin: .75rem 0 0; }
    .admin-dashboard .ad-legend li {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: .42rem 0;
        font-size: .82rem;
        color: var(--ad-muted);
        border-bottom: 1px dashed var(--ad-line);
    }
    .admin-dashboard .ad-legend li:last-child { border-bottom: 0; }
    .admin-dashboard .ad-legend .dot { width: 9px; height: 9px; border-radius: 50%; display: inline-block; margin-right: .5rem; }
    .admin-dashboard .ad-legend strong { color: var(--ad-ink); }

    .admin-dashboard .ad-list { list-style: none; margin: 0; padding: 0; }
    .admin-dashboard .ad-list-item {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: .72rem 0;
        border-bottom: 1px solid var(--ad-line);
    }
    .admin-dashboard .ad-list-item:last-child { border-bottom: 0; }
    .admin-dashboard .ad-list-icon {
        width: 36px;
        height: 36px;
        border-radius: .7rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 36px;
        font-size: .8rem;
    }
    .admin-dashboard .ad-list-title { font-size: .84rem; font-weight: 600; color: var(--ad-ink); }
    .admin-dashboard .ad-list-sub { font-size: .74rem; color: var(--ad-muted); }

    .admin-dashboard .ad-table { margin: 0; }
    .admin-dashboard .ad-table th {
        border-top: 0;
        border-bottom: 1px solid var(--ad-line);
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--ad-muted);
        font-weight: 600;
        padding: .6rem 1.25rem;
    }
    .admin-dashboard .ad-table td { padding: .8rem 1.25rem; border-color: var(--ad-line); vertical-align: middle; }
    .admin-dashboard .ad-table tr:hover td { background: #f8fafc; }

    .admin-dashboard .ad-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: .8rem;
        background: var(--ad-primary-soft);
        color: var(--ad-primary);
        flex: 0 0 36px;
    }

    .admin-dashboard .ad-badge {
        display: inline-flex;
        align-items: center;
        padding: .25rem .55rem;
        border-radius: 999px;
        font-size: .68rem;
        font-weight: 600;
        text-transform: capitalize;
    }
    .admin-dashboard .ad-badge.pending { background: #f1f5f9; color: #475569; }
    .admin-dashboard .ad-badge.reviewed { background: #e0f2fe; color: #0369a1; }
    .admin-dashboard .ad-badge.shortlisted { background: #fef3c7; color: #b45309; }
    .admin-dashboard .ad-badge.interview { background: #e0e7ff; color: #4338ca; }
    .admin-dashboard .ad-badge.approved { background: #d1fae5; color: #047857; }
    .admin-dashboard .ad-badge.rejected { background: #ffe4e6; color: #be123c; }

    .admin-dashboard .ad-progress { height: 6px; border-radius: 999px; background: #eef2f7; overflow: hidden; margin-top: .45rem; }
    .admin-dashboard .ad-progress span { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #2563eb, #0f766e); }

    .admin-dashboard .ad-insight {
        display: flex;
        gap: .75rem;
        padding: .75rem 0;
        border-bottom: 1px dashed var(--ad-line);
    }
    .admin-dashboard .ad-insight:last-child { border-bottom: 0; }
    .admin-dashboard .ad-insight .ad-icon { width: 36px; height: 36px; border-radius: .7rem; font-size: .8rem; flex: 0 0 36px; }
    .admin-dashboard .ad-insight p { margin: 0; font-size: .8rem; color: var(--ad-muted); }
    .admin-dashboard .ad-insight strong { color: var(--ad-ink); }

    .admin-dashboard .ad-empty { text-align: center; padding: 2rem 1rem; color: var(--ad-muted); }
    .admin-dashboard .ad-empty i { font-size: 1.8rem; color: #cbd5e1; margin-bottom: .5rem; display: block; }
</style>
@endpush

@section('content')
@php
    $statusMeta = [
        'pending'     => ['label' => __('Pending'), 'color' => '#94a3b8'],
        'reviewed'    => ['label' => __('Reviewed'), 'color' => '#0ea5e9'],
        'shortlisted' => ['label' => __('Shortlisted'), 'color' => '#f59e0b'],
        'interview'   => ['label' => __('Interview'), 'color' => '#6366f1'],
        'approved'    => ['label' => __('Hired'), 'color' => '#10b981'],
        'rejected'    => ['label' => __('Rejected'), 'color' => '#ef4444'],
    ];
    $maxCompanyJobs = max(1, (int) $topCompanies->max('jobs_count'));
@endphp

<div class="admin-dashboard">
    {{-- Hero --}}
    <div class="ad-hero mb-4">
        <div class="ad-hero-content d-flex flex-wrap align-items-center justify-content-between">
            <div class="mb-3 mb-lg-0">
                <span class="ad-eyebrow"><i class="fas fa-shield-alt"></i> @lang('Admin control center')</span>
                <h2>@lang('Platform overview')</h2>
                <p class="mb-3">@lang("Monitor growth, hiring activity and the health of the entire job marketplace from one place.")</p>
                <div class="d-flex flex-wrap" style="gap: .5rem;">
                    <a href="{{ route('settings.jobs.index') }}" class="btn btn-light">
                        <i class="fas fa-briefcase mr-1"></i> @lang('Manage jobs')
                    </a>
                    <a href="{{ route('settings.users.index') }}" class="btn btn-outline-light">
                        <i class="fas fa-users mr-1"></i> @lang('Manage users')
                    </a>
                    <a href="{{ route('settings.companies.index') }}" class="btn btn-outline-light">
                        <i class="fas fa-building mr-1"></i> @lang('Companies')
                    </a>
                    <a href="{{ route('settings.sms') }}" class="btn btn-outline-light">
                        <i class="fas fa-sms mr-1"></i> @lang('Bulk SMS')
                    </a>
                </div>
            </div>

            <div class="ad-pulse">
                <div class="d-flex align-items-center justify-content-between mb-1">
                    <span class="label text-uppercase" style="letter-spacing:.08em;">@lang('Platform pulse')</span>
                    <i class="fas fa-heartbeat" style="opacity:.65;"></i>
                </div>
                <div class="ad-pulse-row">
                    <span class="label">@lang('Registered users')</span>
                    <span class="value">{{ $total_users }}</span>
                </div>
                <div class="ad-pulse-row">
                    <span class="label">@lang('Live jobs')</span>
                    <span class="value">{{ $total_jobs }}</span>
                </div>
                <div class="ad-pulse-row">
                    <span class="label">@lang('Applications')</span>
                    <span class="value">{{ $total_applicants }}</span>
                </div>
                <div class="ad-pulse-row">
                    <a href="{{ route('settings.sms') }}" class="label text-white text-decoration-none">
                        @lang('Bulk SMS') <i class="fas fa-external-link-alt ml-1" style="font-size:.65rem;opacity:.75;"></i>
                    </a>
                    <span class="badge {{ ($smsStatus['enabled'] ?? false) ? 'badge-success' : 'badge-secondary' }}">
                        {{ ($smsStatus['enabled'] ?? false) ? __('ON') : __('OFF') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- KPI cards --}}
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-3">
            <a href="{{ route('settings.companies.index') }}" class="text-decoration-none">
                <div class="ad-kpi">
                    <div class="ad-kpi-top">
                        <div>
                            <div class="ad-label">@lang('Total companies')</div>
                            <div class="ad-value">{{ $total_companies }}</div>
                        </div>
                        <span class="ad-icon blue"><i class="fas fa-building"></i></span>
                    </div>
                    <div class="ad-hint"><span class="text-primary font-weight-bold">+{{ $new_companies }}</span> @lang('new this week')</div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <a href="{{ route('settings.jobs.index') }}" class="text-decoration-none">
                <div class="ad-kpi">
                    <div class="ad-kpi-top">
                        <div>
                            <div class="ad-label">@lang('Total jobs')</div>
                            <div class="ad-value">{{ $total_jobs }}</div>
                        </div>
                        <span class="ad-icon indigo"><i class="fas fa-briefcase"></i></span>
                    </div>
                    <div class="ad-hint"><span class="text-success font-weight-bold">{{ $active_jobs }}</span> @lang('active') · {{ $draft_jobs }} @lang('draft')</div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <a href="{{ route('settings.users.index') }}" class="text-decoration-none">
                <div class="ad-kpi">
                    <div class="ad-kpi-top">
                        <div>
                            <div class="ad-label">@lang('Total employers')</div>
                            <div class="ad-value">{{ $total_employers }}</div>
                        </div>
                        <span class="ad-icon teal"><i class="fas fa-user-shield"></i></span>
                    </div>
                    <div class="ad-hint"><span class="text-success font-weight-bold">+{{ $new_users }}</span> @lang('new users this week')</div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <a href="{{ route('settings.users.index') }}" class="text-decoration-none">
                <div class="ad-kpi">
                    <div class="ad-kpi-top">
                        <div>
                            <div class="ad-label">@lang('Total candidates')</div>
                            <div class="ad-value">{{ $total_candidates }}</div>
                        </div>
                        <span class="ad-icon emerald"><i class="fas fa-user-tag"></i></span>
                    </div>
                    <div class="ad-hint">{{ $total_applicants }} @lang('applications submitted')</div>
                </div>
            </a>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row">
        <div class="col-lg-8 mb-3">
            <div class="ad-panel">
                <div class="ad-panel-head">
                    <div>
                        <h5>@lang('Application activity')</h5>
                        <div class="sub">@lang('Platform-wide applications in the last 14 days')</div>
                    </div>
                    <span class="ad-badge reviewed"><i class="fas fa-arrow-up mr-1"></i> {{ $new_applicants }} @lang('this week')</span>
                </div>
                <div class="ad-panel-body">
                    <div class="ad-chart">
                        <canvas id="adminApplicationsTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-3">
            <div class="ad-panel">
                <div class="ad-panel-head">
                    <div>
                        <h5>@lang('Hiring pipeline')</h5>
                        <div class="sub">@lang('All applicant statuses')</div>
                    </div>
                </div>
                <div class="ad-panel-body">
                    <div class="ad-chart" style="height: 190px;">
                        <canvas id="adminStatusChart"></canvas>
                    </div>
                    <ul class="ad-legend">
                        @foreach($statusMeta as $key => $meta)
                            <li>
                                <span><span class="dot" style="background: {{ $meta['color'] }};"></span>{{ $meta['label'] }}</span>
                                <strong>{{ $statusCounts[$key] }}</strong>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent companies and jobs --}}
    <div class="row">
        <div class="col-lg-6 mb-3">
            <div class="ad-panel">
                <div class="ad-panel-head">
                    <div>
                        <h5>@lang('Recent companies')</h5>
                        <div class="sub">@lang('Newest employers on the platform')</div>
                    </div>
                    <a href="{{ route('settings.companies.index') }}" class="btn btn-sm btn-light">@lang('View all')</a>
                </div>
                <div class="ad-panel-body">
                    @if($recent_20_companies->count() > 0)
                        <ul class="ad-list">
                            @foreach($recent_20_companies->take(6) as $company)
                                <li class="ad-list-item">
                                    <span class="ad-list-icon" style="background:#eff6ff;color:#2563eb;"><i class="fas fa-building"></i></span>
                                    <div class="mr-auto">
                                        <a href="{{ route('settings.companies.edit', $company) }}" class="ad-list-title text-decoration-none">{{ $company->company_name }}</a>
                                        <div class="ad-list-sub">
                                            {{ $company->company_email }}
                                            @if($company->city)
                                                · <i class="fas fa-map-marker-alt"></i> {{ $company->city->name }}
                                            @endif
                                        </div>
                                    </div>
                                    <span class="ad-badge reviewed">{{ $company->created_at ? $company->created_at->format('d M') : '-' }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="ad-empty">
                            <i class="fas fa-building"></i>
                            @lang('No companies registered yet.')
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-3">
            <div class="ad-panel">
                <div class="ad-panel-head">
                    <div>
                        <h5>@lang('Recent jobs')</h5>
                        <div class="sub">@lang('Latest published opportunities')</div>
                    </div>
                    <a href="{{ route('settings.jobs.index') }}" class="btn btn-sm btn-light">@lang('View all')</a>
                </div>
                <div class="ad-panel-body">
                    @if($recent_20_jobs->count() > 0)
                        <ul class="ad-list">
                            @foreach($recent_20_jobs->take(6) as $job)
                                <li class="ad-list-item">
                                    <span class="ad-list-icon" style="background:#eef2ff;color:#4f46e5;"><i class="fas fa-briefcase"></i></span>
                                    <div class="mr-auto">
                                        <a href="{{ route('settings.jobs.edit', $job) }}" class="ad-list-title text-decoration-none">{{ $job->title }}</a>
                                        <div class="ad-list-sub">
                                            {{ optional($job->company)->company_name ?? __('Unknown company') }}
                                            @if($job->city)
                                                · <i class="fas fa-map-marker-alt"></i> {{ $job->city->name }}
                                            @endif
                                        </div>
                                    </div>
                                    <span class="ad-badge {{ $job->isDraft() ? 'shortlisted' : 'approved' }}">
                                        {{ $job->isDraft() ? __('Draft') : __('Published') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="ad-empty">
                            <i class="fas fa-briefcase"></i>
                            @lang('No jobs have been posted yet.')
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Top companies + insights --}}
    <div class="row">
        <div class="col-lg-6 mb-3">
            <div class="ad-panel">
                <div class="ad-panel-head">
                    <div>
                        <h5>@lang('Top hiring companies')</h5>
                        <div class="sub">@lang('Ranked by total job posts')</div>
                    </div>
                </div>
                <div class="ad-panel-body">
                    @forelse($topCompanies as $company)
                        <div style="padding: .7rem 0; border-bottom: 1px solid var(--ad-line);">
                            <div class="d-flex justify-content-between align-items-start">
                                <a href="{{ route('settings.companies.edit', $company) }}" class="ad-list-title text-decoration-none">{{ $company->company_name }}</a>
                                <span class="ad-list-sub font-weight-bold">{{ $company->jobs_count }} @lang('jobs')</span>
                            </div>
                            <div class="ad-progress">
                                <span style="width: {{ max(4, round(($company->jobs_count / $maxCompanyJobs) * 100)) }}%;"></span>
                            </div>
                        </div>
                    @empty
                        <div class="ad-empty">
                            <i class="fas fa-chart-bar"></i>
                            @lang('Company activity will appear here.')
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-3">
            <div class="ad-panel">
                <div class="ad-panel-head">
                    <div>
                        <h5>@lang('Smart insights')</h5>
                        <div class="sub">@lang('What needs attention right now')</div>
                    </div>
                </div>
                <div class="ad-panel-body">
                    <div class="ad-insight">
                        <span class="ad-icon amber"><i class="fas fa-clock"></i></span>
                        <div>
                            <p><strong>{{ $pending_review }}</strong> @lang('applications are waiting for employer review.')</p>
                            <a href="{{ route('settings.jobs.applicants.index') }}" class="ad-list-sub">@lang('Open applicants') <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                    <div class="ad-insight">
                        <span class="ad-icon emerald"><i class="fas fa-check-circle"></i></span>
                        <div>
                            <p><strong>{{ $hired }}</strong> @lang('candidates hired') · <strong>{{ $hire_rate }}%</strong> @lang('hire rate')</p>
                            <span class="ad-list-sub">@lang('Employer response rate is') {{ $response_rate }}%.</span>
                        </div>
                    </div>
                    <div class="ad-insight">
                        <span class="ad-icon sky"><i class="fas fa-user-plus"></i></span>
                        <div>
                            <p><strong>{{ $new_users }}</strong> @lang('new users joined this week.')</p>
                            <span class="ad-list-sub">{{ $new_jobs }} @lang('new jobs') · {{ $new_companies }} @lang('new companies')</span>
                        </div>
                    </div>
                    <div class="ad-insight">
                        <span class="ad-icon indigo"><i class="fas fa-trophy"></i></span>
                        <div>
                            @if($topCompanies->first())
                                <p>@lang('Most active company:') <strong>{{ $topCompanies->first()->company_name }}</strong></p>
                                <span class="ad-list-sub">{{ $topCompanies->first()->jobs_count }} @lang('job posts')</span>
                            @else
                                <p>@lang('No company activity yet.')</p>
                                <span class="ad-list-sub">@lang('Activity will appear as employers post jobs.')</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent applications --}}
    <div class="row">
        <div class="col-12 mb-3">
            <div class="ad-panel">
                <div class="ad-panel-head">
                    <div>
                        <h5>@lang('Recent applications')</h5>
                        <div class="sub">@lang('Latest candidate activity across all employers')</div>
                    </div>
                    <a href="{{ route('settings.jobs.applicants.index') }}" class="btn btn-sm btn-light">@lang('View all')</a>
                </div>

                @if($recentApplicants->count() > 0)
                    <div class="table-responsive">
                        <table class="table ad-table">
                            <thead>
                                <tr>
                                    <th>@lang('Candidate')</th>
                                    <th>@lang('Job')</th>
                                    <th>@lang('Company')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Applied')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentApplicants as $applicant)
                                    @php $status = $applicant->status ?? 'pending'; @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center" style="gap: .6rem;">
                                                <span class="ad-avatar">{{ strtoupper(substr($applicant->fullname, 0, 1)) }}</span>
                                                <div>
                                                    <div class="ad-list-title">{{ $applicant->fullname }}</div>
                                                    <div class="ad-list-sub">{{ $applicant->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="ad-list-title">{{ optional($applicant->jobDetail)->title ?? '-' }}</span></td>
                                        <td><span class="ad-list-sub">{{ optional(optional($applicant->jobDetail)->company)->company_name ?? '-' }}</span></td>
                                        <td><span class="ad-badge {{ $status }}">{{ $statusMeta[$status]['label'] ?? ucfirst($status) }}</span></td>
                                        <td><span class="ad-list-sub">{{ $applicant->created_at ? $applicant->created_at->format('d M Y') : '-' }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="ad-empty">
                        <i class="fas fa-inbox"></i>
                        @lang('No applications have been submitted yet.')
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@stop

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') {
            return;
        }

        var trendCanvas = document.getElementById('adminApplicationsTrendChart');
        if (trendCanvas) {
            var trendCtx = trendCanvas.getContext('2d');
            var trendGradient = trendCtx.createLinearGradient(0, 0, 0, 260);
            trendGradient.addColorStop(0, 'rgba(37, 99, 235, 0.30)');
            trendGradient.addColorStop(1, 'rgba(37, 99, 235, 0.02)');

            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: @json($applicationTrend->pluck('label')),
                    datasets: [{
                        label: '@lang('Applications')',
                        data: @json($applicationTrend->pluck('total')),
                        borderColor: '#2563eb',
                        backgroundColor: trendGradient,
                        borderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#2563eb',
                        pointBorderWidth: 2,
                        fill: true,
                        lineTension: 0.35
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: { display: false },
                    tooltips: {
                        backgroundColor: '#0f172a',
                        titleFontColor: '#ffffff',
                        bodyFontColor: '#e2e8f0',
                        displayColors: false,
                        callbacks: {
                            label: function (item) {
                                return item.yLabel + ' @lang('applications')';
                            }
                        }
                    },
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                precision: 0,
                                fontColor: '#94a3b8',
                                fontFamily: 'Poppins'
                            },
                            gridLines: { color: '#eef2f7', drawBorder: false, zeroLineColor: '#eef2f7' }
                        }],
                        xAxes: [{
                            gridLines: { display: false },
                            ticks: { fontColor: '#94a3b8', fontFamily: 'Poppins', maxTicksLimit: 7 }
                        }]
                    }
                }
            });
        }

        var statusCanvas = document.getElementById('adminStatusChart');
        if (statusCanvas) {
            new Chart(statusCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: @json(collect($statusMeta)->pluck('label')->values()),
                    datasets: [{
                        data: @json($statusCounts->values()),
                        backgroundColor: @json(collect($statusMeta)->pluck('color')->values()),
                        borderWidth: 0,
                        hoverBorderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutoutPercentage: 72,
                    legend: { display: false },
                    tooltips: {
                        backgroundColor: '#0f172a',
                        titleFontColor: '#ffffff',
                        bodyFontColor: '#e2e8f0'
                    }
                }
            });
        }
    });
</script>
@endpush
