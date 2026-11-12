@extends('core::layouts.app')
@section('title', __('Dashboard'))

@push('head')
<style>
    .smart-dashboard {
        --sd-ink: #0f172a;
        --sd-muted: #64748b;
        --sd-line: #e8edf5;
        --sd-primary: #4f46e5;
        --sd-primary-soft: #eef2ff;
        --sd-success: #10b981;
        --sd-warning: #f59e0b;
        --sd-danger: #ef4444;
        --sd-info: #0ea5e9;
    }

    .smart-dashboard .sd-hero {
        position: relative;
        overflow: hidden;
        border-radius: 1.25rem;
        padding: 2rem;
        color: #fff;
        background: linear-gradient(120deg, #4338ca 0%, #6d28d9 45%, #0ea5e9 100%);
        box-shadow: 0 20px 45px -20px rgba(67, 56, 202, .65);
    }

    .smart-dashboard .sd-hero::after {
        content: "";
        position: absolute;
        width: 340px;
        height: 340px;
        border-radius: 50%;
        right: -110px;
        top: -140px;
        background: rgba(255, 255, 255, .12);
    }

    .smart-dashboard .sd-hero::before {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        right: 90px;
        bottom: -150px;
        background: rgba(255, 255, 255, .08);
    }

    .smart-dashboard .sd-hero-content { position: relative; z-index: 2; }

    .smart-dashboard .sd-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .3rem .75rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, .16);
        font-size: .72rem;
        font-weight: 600;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .smart-dashboard .sd-hero h2 {
        font-size: 1.9rem;
        font-weight: 700;
        margin: .9rem 0 .35rem;
    }

    .smart-dashboard .sd-hero p { color: rgba(255, 255, 255, .82); margin-bottom: 1.25rem; }

    .smart-dashboard .sd-hero .btn { border-radius: .65rem; font-weight: 600; }

    .smart-dashboard .sd-hero-stat {
        position: relative;
        z-index: 2;
        min-width: 210px;
        background: rgba(255, 255, 255, .14);
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 1rem;
        padding: 1.1rem 1.25rem;
        backdrop-filter: blur(8px);
    }

    .smart-dashboard .sd-hero-stat .value { font-size: 2.2rem; font-weight: 700; line-height: 1; }
    .smart-dashboard .sd-hero-stat .label { font-size: .78rem; color: rgba(255, 255, 255, .82); }

    .smart-dashboard .sd-kpi {
        background: #fff;
        border: 1px solid var(--sd-line);
        border-radius: 1rem;
        padding: 1.15rem 1.25rem;
        height: 100%;
        transition: transform .18s ease, box-shadow .18s ease;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
    }

    .smart-dashboard .sd-kpi:hover {
        transform: translateY(-3px);
        box-shadow: 0 18px 35px -22px rgba(15, 23, 42, .35);
    }

    .smart-dashboard .sd-kpi-top { display: flex; align-items: flex-start; justify-content: space-between; }

    .smart-dashboard .sd-icon {
        width: 44px;
        height: 44px;
        border-radius: .85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .smart-dashboard .sd-icon.indigo { background: #eef2ff; color: #4f46e5; }
    .smart-dashboard .sd-icon.sky { background: #e0f2fe; color: #0284c7; }
    .smart-dashboard .sd-icon.amber { background: #fef3c7; color: #b45309; }
    .smart-dashboard .sd-icon.emerald { background: #d1fae5; color: #047857; }
    .smart-dashboard .sd-icon.rose { background: #ffe4e6; color: #be123c; }

    .smart-dashboard .sd-kpi .sd-value {
        font-size: 1.85rem;
        font-weight: 700;
        color: var(--sd-ink);
        line-height: 1.1;
        margin-top: .8rem;
    }

    .smart-dashboard .sd-kpi .sd-label {
        font-size: .78rem;
        font-weight: 600;
        color: var(--sd-muted);
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .smart-dashboard .sd-kpi .sd-hint { font-size: .76rem; color: var(--sd-muted); margin-top: .35rem; }

    .smart-dashboard .sd-panel {
        background: #fff;
        border: 1px solid var(--sd-line);
        border-radius: 1rem;
        height: 100%;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
    }

    .smart-dashboard .sd-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.1rem 1.25rem .35rem;
    }

    .smart-dashboard .sd-panel-head h5 { margin: 0; font-size: .98rem; font-weight: 700; color: var(--sd-ink); }
    .smart-dashboard .sd-panel-head .sub { font-size: .76rem; color: var(--sd-muted); }

    .smart-dashboard .sd-panel-body { padding: 1rem 1.25rem 1.25rem; }

    .smart-dashboard .sd-chart { position: relative; height: 260px; }

    .smart-dashboard .sd-legend { list-style: none; padding: 0; margin: .75rem 0 0; }
    .smart-dashboard .sd-legend li {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: .42rem 0;
        font-size: .82rem;
        color: var(--sd-muted);
        border-bottom: 1px dashed var(--sd-line);
    }
    .smart-dashboard .sd-legend li:last-child { border-bottom: 0; }
    .smart-dashboard .sd-legend .dot { width: 9px; height: 9px; border-radius: 50%; display: inline-block; margin-right: .5rem; }
    .smart-dashboard .sd-legend strong { color: var(--sd-ink); }

    .smart-dashboard .sd-table { margin: 0; }
    .smart-dashboard .sd-table th {
        border-top: 0;
        border-bottom: 1px solid var(--sd-line);
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .05em;
        color: var(--sd-muted);
        font-weight: 600;
        padding: .6rem 1.25rem;
    }
    .smart-dashboard .sd-table td { padding: .8rem 1.25rem; border-color: var(--sd-line); vertical-align: middle; }
    .smart-dashboard .sd-table tr:hover td { background: #f8fafc; }

    .smart-dashboard .sd-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: .8rem;
        background: var(--sd-primary-soft);
        color: var(--sd-primary);
        flex: 0 0 36px;
    }

    .smart-dashboard .sd-name { font-weight: 600; color: var(--sd-ink); font-size: .84rem; }
    .smart-dashboard .sd-sub { font-size: .74rem; color: var(--sd-muted); }

    .smart-dashboard .sd-badge {
        display: inline-flex;
        align-items: center;
        padding: .25rem .55rem;
        border-radius: 999px;
        font-size: .68rem;
        font-weight: 600;
        text-transform: capitalize;
    }
    .smart-dashboard .sd-badge.pending { background: #f1f5f9; color: #475569; }
    .smart-dashboard .sd-badge.reviewed { background: #e0f2fe; color: #0369a1; }
    .smart-dashboard .sd-badge.shortlisted { background: #fef3c7; color: #b45309; }
    .smart-dashboard .sd-badge.interview { background: #e0e7ff; color: #4338ca; }
    .smart-dashboard .sd-badge.approved { background: #d1fae5; color: #047857; }
    .smart-dashboard .sd-badge.rejected { background: #ffe4e6; color: #be123c; }

    .smart-dashboard .sd-job-row { padding: .7rem 0; border-bottom: 1px solid var(--sd-line); }
    .smart-dashboard .sd-job-row:last-child { border-bottom: 0; }
    .smart-dashboard .sd-job-title { font-size: .84rem; font-weight: 600; color: var(--sd-ink); }
    .smart-dashboard .sd-progress { height: 6px; border-radius: 999px; background: #eef2f7; overflow: hidden; margin-top: .45rem; }
    .smart-dashboard .sd-progress span { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #6366f1, #0ea5e9); }

    .smart-dashboard .sd-insight {
        display: flex;
        gap: .75rem;
        padding: .75rem 0;
        border-bottom: 1px dashed var(--sd-line);
    }
    .smart-dashboard .sd-insight:last-child { border-bottom: 0; }
    .smart-dashboard .sd-insight .sd-icon { width: 36px; height: 36px; border-radius: .7rem; font-size: .8rem; flex: 0 0 36px; }
    .smart-dashboard .sd-insight p { margin: 0; font-size: .8rem; color: var(--sd-muted); }
    .smart-dashboard .sd-insight strong { color: var(--sd-ink); }

    .smart-dashboard .sd-empty { text-align: center; padding: 2rem 1rem; color: var(--sd-muted); }
    .smart-dashboard .sd-empty i { font-size: 1.8rem; color: #cbd5e1; margin-bottom: .5rem; display: block; }

    .smart-dashboard .package-item .item { border: 1px solid var(--sd-line); border-radius: 1rem; overflow: hidden; }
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
    $maxJobApplicants = max(1, (int) $topJobs->max('applicants_count'));
@endphp

<div class="smart-dashboard">
    {{-- Hero --}}
    <div class="sd-hero mb-4">
        <div class="sd-hero-content d-flex flex-wrap align-items-center justify-content-between">
            <div class="mb-3 mb-lg-0">
                <span class="sd-eyebrow"><i class="fas fa-bolt"></i> @lang('Employer workspace')</span>
                <h2>@lang('Welcome back'){{ ', ' . $company->company_name }}</h2>
                <p class="mb-3">@lang("Here is a live snapshot of your hiring pipeline and the candidates who need your attention.")</p>
                <div class="d-flex flex-wrap" style="gap: .5rem;">
                    <a href="{{ route('company.jobs.create') }}" class="btn btn-light">
                        <i class="fas fa-plus mr-1"></i> @lang('Post a job')
                    </a>
                    <a href="{{ route('company.applicants.index') }}" class="btn btn-outline-light">
                        <i class="fas fa-users mr-1"></i> @lang('Review applicants')
                    </a>
                </div>
            </div>

            <div class="sd-hero-stat">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="value">{{ $shortlist_rate }}%</div>
                        <div class="label">@lang('Shortlist conversion')</div>
                    </div>
                    <i class="fas fa-chart-line fa-2x" style="opacity:.55;"></i>
                </div>
                <div class="mt-3 small" style="color: rgba(255,255,255,.8);">
                    <i class="fas fa-circle mr-1" style="font-size:.45rem;"></i>
                    {{ $shortlisted + $interviews + $hired }} @lang('candidates moved forward')
                </div>
            </div>
        </div>
    </div>

    {{-- KPI cards --}}
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-3">
            <a href="{{ route('company.jobs.index') }}" class="text-decoration-none">
                <div class="sd-kpi">
                    <div class="sd-kpi-top">
                        <div>
                            <div class="sd-label">@lang('Total jobs')</div>
                            <div class="sd-value">{{ $total_jobs }}</div>
                        </div>
                        <span class="sd-icon indigo"><i class="fas fa-briefcase"></i></span>
                    </div>
                    <div class="sd-hint"><span class="text-success font-weight-bold">{{ $active_jobs }}</span> @lang('active') · {{ $draft_jobs }} @lang('draft')</div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <a href="{{ route('company.applicants.index') }}" class="text-decoration-none">
                <div class="sd-kpi">
                    <div class="sd-kpi-top">
                        <div>
                            <div class="sd-label">@lang('Total applicants')</div>
                            <div class="sd-value">{{ $total_applicants }}</div>
                        </div>
                        <span class="sd-icon sky"><i class="fas fa-user-friends"></i></span>
                    </div>
                    <div class="sd-hint"><span class="text-primary font-weight-bold">+{{ $new_applicants }}</span> @lang('new this week')</div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <a href="{{ route('company.applicants.index', ['status' => 'shortlisted']) }}" class="text-decoration-none">
                <div class="sd-kpi">
                    <div class="sd-kpi-top">
                        <div>
                            <div class="sd-label">@lang('Shortlisted')</div>
                            <div class="sd-value">{{ $shortlisted }}</div>
                        </div>
                        <span class="sd-icon amber"><i class="fas fa-star"></i></span>
                    </div>
                    <div class="sd-hint">{{ $shortlist_rate }}% @lang('of all applicants')</div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <a href="{{ route('company.applicants.index', ['status' => 'interview']) }}" class="text-decoration-none">
                <div class="sd-kpi">
                    <div class="sd-kpi-top">
                        <div>
                            <div class="sd-label">@lang('Interviews')</div>
                            <div class="sd-value">{{ $interviews }}</div>
                        </div>
                        <span class="sd-icon emerald"><i class="fas fa-calendar-check"></i></span>
                    </div>
                    <div class="sd-hint">{{ $hired }} @lang('hired') · {{ $pending_review }} @lang('need review')</div>
                </div>
            </a>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row">
        <div class="col-lg-8 mb-3">
            <div class="sd-panel">
                <div class="sd-panel-head">
                    <div>
                        <h5>@lang('Applications trend')</h5>
                        <div class="sub">@lang('Last 14 days')</div>
                    </div>
                    <span class="sd-badge reviewed"><i class="fas fa-arrow-up mr-1"></i> {{ $new_applicants }} @lang('this week')</span>
                </div>
                <div class="sd-panel-body">
                    <div class="sd-chart">
                        <canvas id="applicationsTrendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-3">
            <div class="sd-panel">
                <div class="sd-panel-head">
                    <div>
                        <h5>@lang('Pipeline breakdown')</h5>
                        <div class="sub">@lang('Applicant status distribution')</div>
                    </div>
                </div>
                <div class="sd-panel-body">
                    <div class="sd-chart" style="height: 190px;">
                        <canvas id="statusBreakdownChart"></canvas>
                    </div>
                    <ul class="sd-legend">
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

    {{-- Recent applicants + top jobs --}}
    <div class="row">
        <div class="col-lg-7 mb-3">
            <div class="sd-panel">
                <div class="sd-panel-head">
                    <div>
                        <h5>@lang('Recent applicants')</h5>
                        <div class="sub">@lang('Latest candidates in your pipeline')</div>
                    </div>
                    <a href="{{ route('company.applicants.index') }}" class="btn btn-sm btn-light">@lang('View all')</a>
                </div>

                @if($recentApplicants->count() > 0)
                    <div class="table-responsive">
                        <table class="table sd-table">
                            <thead>
                                <tr>
                                    <th>@lang('Candidate')</th>
                                    <th>@lang('Job')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Applied')</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentApplicants as $applicant)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center" style="gap: .6rem;">
                                                <span class="sd-avatar">{{ strtoupper(substr($applicant->fullname, 0, 1)) }}</span>
                                                <div>
                                                    <div class="sd-name">{{ $applicant->fullname }}</div>
                                                    <div class="sd-sub">{{ $applicant->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="sd-name">{{ optional($applicant->jobDetail)->title ?? '-' }}</span></td>
                                        <td>
                                            @php $status = $applicant->status ?? 'pending'; @endphp
                                            <span class="sd-badge {{ $status }}">{{ $statusMeta[$status]['label'] ?? ucfirst($status) }}</span>
                                        </td>
                                        <td><span class="sd-sub">{{ $applicant->created_at ? $applicant->created_at->format('d M') : '-' }}</span></td>
                                        <td class="text-right">
                                            <a href="{{ route('company.applicants.show', $applicant->id) }}" class="btn btn-sm btn-light">
                                                <i class="fas fa-arrow-right"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="sd-empty">
                        <i class="fas fa-inbox"></i>
                        @lang('No applications yet. Share your job posts to start receiving candidates.')
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-5 mb-3">
            <div class="sd-panel">
                <div class="sd-panel-head">
                    <div>
                        <h5>@lang('Top performing jobs')</h5>
                        <div class="sub">@lang('Ranked by applicants')</div>
                    </div>
                </div>
                <div class="sd-panel-body">
                    @forelse($topJobs as $job)
                        <div class="sd-job-row">
                            <div class="d-flex justify-content-between align-items-start">
                                <a href="{{ route('company.jobs.edit', $job) }}" class="sd-job-title text-decoration-none">{{ $job->title }}</a>
                                <span class="sd-sub font-weight-bold">{{ $job->applicants_count }} @lang('applicants')</span>
                            </div>
                            <div class="sd-progress">
                                <span style="width: {{ max(4, round(($job->applicants_count / $maxJobApplicants) * 100)) }}%;"></span>
                            </div>
                        </div>
                    @empty
                        <div class="sd-empty">
                            <i class="fas fa-briefcase"></i>
                            @lang('Post a job to see performance insights here.')
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Smart insights --}}
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="sd-panel">
                <div class="sd-panel-body">
                    <div class="sd-insight">
                        <span class="sd-icon amber"><i class="fas fa-bell"></i></span>
                        <div>
                            <p><strong>{{ $pending_review }}</strong> @lang('applications are waiting for your review.')</p>
                            <a href="{{ route('company.applicants.index', ['status' => 'pending']) }}" class="sd-sub">@lang('Review pending') <i class="fas fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="sd-panel">
                <div class="sd-panel-body">
                    <div class="sd-insight">
                        <span class="sd-icon emerald"><i class="fas fa-bullseye"></i></span>
                        <div>
                            <p>@lang('You have responded to') <strong>{{ $response_rate }}%</strong> @lang('of applications.')</p>
                            <span class="sd-sub">@lang('Keep the pipeline moving to improve candidate experience.')</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="sd-panel">
                <div class="sd-panel-body">
                    <div class="sd-insight">
                        <span class="sd-icon sky"><i class="fas fa-trophy"></i></span>
                        <div>
                            @if($bestJob && $bestJob->applicants_count > 0)
                                <p>@lang('Best performing job:') <strong>{{ $bestJob->title }}</strong></p>
                                <span class="sd-sub">{{ $bestJob->applicants_count }} @lang('applicants so far')</span>
                            @else
                                <p>@lang('No applicant data yet.')</p>
                                <span class="sd-sub">@lang('Publish a job to start tracking performance.')</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(Module::find('Saas'))
        <div class="mt-4 mb-4">
            <h1 class="h3 text-gray-800">@lang('Subscription')</h1>
            @if(!$subscribed)
                <div class="alert alert-warning">
                    @lang('Upgrade your account. To get more applicants.')
                </div>
            @endif
        </div>

        @if(!$subscribed)
            <div class="row">
                <div class="col-md-{{ 12 / (count($packages) + 1)}}">
                    <div class="package-item">
                        <div class="item">
                            <div class="header-package">
                                <div class="inner-package">
                                    <div class="top-package-info clearfix flex-middle-lg">
                                        <h3 class="title">@lang('Package Free')</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="bottom-package">
                                <div class="price">
                                    <span class="">@lang('Free')</span>
                                </div>
                                <span class="f-16 text-muted">@lang('Free')</span>
                                <div class="package-des">
                                    <ul>
                                        @if(config('saas.no_job_post') == -1)
                                            <li><i class="fas fa-check"></i>@lang('Unlimited Job posting')</li>
                                        @else
                                            <li><i class="fas fa-check"></i>@lang(':number Job posting',['number' => config('saas.no_job_post')])</li>
                                        @endif
                                        @if(config('saas.no_job_featured') == -1)
                                            <li><i class="fas fa-check"></i>@lang('Unlimited Job featured')</li>
                                        @else
                                            <li><i class="fas fa-check"></i>@lang(':number Job featured',['number' => config('saas.no_job_featured')])</li>
                                        @endif
                                        <li><i class="fas @if(config('saas.featured_company') && config('saas.featured_company') == true) fa-check @else fa-times @endif"></i>@lang('Featured Company')</li>
                                        <li><i class="fas @if(config('saas.support_24_7') && config('saas.support_24_7') == true) fa-check @else fa-times @endif"></i>@lang('Premium Support 24/7')</li>
                                    </ul>
                                </div>
                                <div class="button-action">
                                    <div class="add-cart">
                                        <button class="button btn-block" disabled="">
                                            @lang('Free') </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @foreach($packages as $package)
                    <div class="col-md-{{ 12 / (count($packages) + 1)}}">
                        <div class="package-item @if($package->is_featured == 1) is_featured @endif ">
                            <div class="item">
                                <div class="header-package">
                                    <div class="inner-package">
                                        <div class="top-package-info clearfix flex-middle-lg">
                                            <h3 class="title">{{ $package->title }}</h3>
                                            @if($package->is_featured == 1)
                                                <div class="recommended align-right">
                                                @lang('Recommended')</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="bottom-package">
                                    <div class="price">
                                        <span class="">{{ $currency_symbol }}</span>{{ $package->price }}
                                    </div>
                                    <span class="f-16 text-muted">{{$package->interval_number}} @lang($package->interval)</span>
                                    <div class="package-des">
                                        <ul>
                                            @if($package->settings['no_job_post'] == -1)
                                                <li><i class="fas fa-check"></i>@lang('Unlimited Job posting')</li>
                                            @else
                                                <li><i class="fas fa-check"></i>@lang(':number Job posting',['number' => $package->settings['no_job_post']])</li>
                                            @endif
                                            @if($package->settings['no_job_featured']== -1)
                                                <li><i class="fas fa-check"></i>@lang('Unlimited Job featured')</li>
                                            @else
                                                <li><i class="fas fa-check"></i>@lang(':number Job featured',['number' => $package->settings['no_job_featured']])</li>
                                            @endif
                                            <li><i class="fas @if($package->hasPermissionTo('featured_company') && $package->settings['featured_company'] == true) fa-check @else fa-times @endif"></i>@lang('Featured Company')</li>
                                            <li><i class="fas @if($package->hasPermissionTo('support_24_7') && $package->settings['support_24_7'] == true) fa-check @else fa-times @endif"></i>@lang('Premium Support 24/7')</li>
                                        </ul>
                                    </div>
                                    <div class="button-action">
                                        <a href="{{ route('billing.package', $package) }}" class="button btn-block">@lang('Upgrade Now')</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @if($subscribed)
            <div class="row">
                <div class="col-md-12">
                    <div class="alert alert-success">
                        @lang('Your subscription for <strong>:package</strong> package is currently active and expires in <strong>:expires_in</strong> days!', ['package' => $subscription_title, 'expires_in' => $subscription_expires_in])
                    </div>
                </div>
            </div>
        @endif

        @if($subscribed)
            <div class="row">
                <div class="col-md-12">
                    <div class="text-right">
                        <form action="{{ route('billing.cancel') }}" method="POST" onsubmit="return confirm('@lang('Confirm cancel subscription?')');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-secondary btn-clean">
                                <i class="fe fe-x-circle"></i> @lang('Cancel subscription') &ndash; {{ $subscription_title }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>
@stop

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') {
            return;
        }

        var trendCanvas = document.getElementById('applicationsTrendChart');
        if (trendCanvas) {
            var trendCtx = trendCanvas.getContext('2d');
            var trendGradient = trendCtx.createLinearGradient(0, 0, 0, 260);
            trendGradient.addColorStop(0, 'rgba(79, 70, 229, 0.30)');
            trendGradient.addColorStop(1, 'rgba(79, 70, 229, 0.02)');

            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: @json($applicationTrend->pluck('label')),
                    datasets: [{
                        label: '@lang('Applications')',
                        data: @json($applicationTrend->pluck('total')),
                        borderColor: '#4f46e5',
                        backgroundColor: trendGradient,
                        borderWidth: 2,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#4f46e5',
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

        var statusCanvas = document.getElementById('statusBreakdownChart');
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
