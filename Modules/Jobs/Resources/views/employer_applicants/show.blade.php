@extends('core::layouts.app')

@section('title', __('Applicant Profile'))

@section('content')

@php
    $statusColors = [
        'pending'     => 'secondary',
        'reviewed'    => 'info',
        'shortlisted' => 'warning',
        'interview'   => 'primary',
        'approved'    => 'success',
        'rejected'    => 'danger',
    ];
    $status = $applicant->status ?? 'pending';
    $statusColor = $statusColors[$status] ?? 'secondary';
    $displayName = $candidate->name ?? $applicant->fullname;
    $displayEmail = $candidate->email ?? $applicant->email;
    $displayPhone = $candidate->primary_mobile ?? null;
    $photo = $candidate && $candidate->photo
        ? URL::to('/') . '/storage/user_storage/' . $candidate->id . '/' . $candidate->photo
        : URL::to('/') . '/img/default-avatar.png';
@endphp

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">@lang('Applicant Profile')</h1>
    <div class="ml-auto d-flex flex-wrap" style="gap: 8px;">
        <a href="{{ route('company.applicants.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> @lang('Back')
        </a>

        @if($applicant->resume_link)
            <a href="{{ $applicant->resume_link }}" target="_blank" class="btn btn-success">
                <i class="fas fa-file-alt mr-1"></i> @lang('View Resume')
            </a>
        @elseif($applicant->resume_pdf)
            <a href="{{ URL::to('/') }}/storage/resume_cvs_apply/{{ $applicant->resume_pdf }}" target="_blank" class="btn btn-success">
                <i class="fas fa-file-pdf mr-1"></i> @lang('View Resume')
            </a>
        @endif

        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#statusModal">
            <i class="fas fa-edit mr-1"></i> @lang('Update Status')
        </button>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center">
                    <img src="{{ $photo }}" alt="{{ $displayName }}" class="rounded-circle mr-4 mb-3"
                        style="width: 110px; height: 110px; object-fit: cover;">

                    <div class="mr-auto mb-3">
                        <h3 class="mb-1">{{ $displayName }}</h3>
                        <div class="text-muted">
                            @if($applicant->job)
                                <span><i class="fas fa-briefcase mr-1"></i>{{ $applicant->job->title }}</span>
                            @endif
                        </div>
                        <div class="text-muted mt-1">
                            @if($displayEmail)
                                <span class="mr-3"><i class="fas fa-envelope mr-1"></i>{{ $displayEmail }}</span>
                            @endif
                            @if($displayPhone)
                                <span><i class="fas fa-phone mr-1"></i>{{ $displayPhone }}</span>
                            @endif
                        </div>
                        <div class="mt-2">
                            <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                            @if($applicant->created_at)
                                <span class="badge badge-light">@lang('Applied') {{ $applicant->created_at->format('d M Y') }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($candidate && ($candidate->career_summary || $candidate->objective))
                    <hr>
                    <h5 class="mb-2">@lang('Career Summary')</h5>
                    <p class="text-muted mb-0">
                        {{ $candidate->career_summary ?: $candidate->objective }}
                    </p>
                @endif

                @if($applicant->description)
                    <hr>
                    <h5 class="mb-2">@lang('Application Message')</h5>
                    <p class="text-muted mb-0">{{ $applicant->description }}</p>
                @endif
            </div>
        </div>

        @if($candidate)
            {{-- Work Experience --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-briefcase mr-2 text-primary"></i>@lang('Work Experience')</h5>
                </div>
                <div class="card-body">
                    @forelse($candidate->experiences as $experience)
                        <div class="{{ $loop->last ? '' : 'border-bottom pb-3 mb-3' }}">
                            <div class="d-flex justify-content-between flex-wrap">
                                <h6 class="mb-1">{{ $experience->designation ?: __('Designation not provided') }}</h6>
                                <small class="text-muted">
                                    @if($experience->employment_from)
                                        {{ optional($experience->employment_from)->format('M Y') }}
                                    @endif
                                    -
                                    {{ $experience->is_current || !$experience->employment_to ? __('Present') : optional($experience->employment_to)->format('M Y') }}
                                </small>
                            </div>
                            <div class="text-muted">
                                {{ $experience->company_name }}
                                @if($experience->company_location)
                                    <span>&middot; {{ $experience->company_location }}</span>
                                @endif
                            </div>
                            @if($experience->department || $experience->company_business)
                                <div class="small text-muted mt-1">
                                    @if($experience->department)
                                        <span class="mr-2">@lang('Department'): {{ $experience->department }}</span>
                                    @endif
                                    @if($experience->company_business)
                                        <span>@lang('Business'): {{ $experience->company_business }}</span>
                                    @endif
                                </div>
                            @endif
                            @if($experience->responsibilities)
                                <p class="text-muted mt-2 mb-0">{{ $experience->responsibilities }}</p>
                            @endif
                            @if(!empty($experience->area_of_expertise) && is_array($experience->area_of_expertise))
                                <div class="mt-2">
                                    @foreach($experience->area_of_expertise as $expertise)
                                        <span class="badge badge-light border mr-1">{{ $expertise }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">@lang('No work experience has been added.')</p>
                    @endforelse
                </div>
            </div>

            {{-- Education / Qualification --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-graduation-cap mr-2 text-primary"></i>@lang('Education & Qualification')</h5>
                </div>
                <div class="card-body">
                    @forelse($candidate->qualifications as $qualification)
                        <div class="{{ $loop->last ? '' : 'border-bottom pb-3 mb-3' }}">
                            <div class="d-flex justify-content-between flex-wrap">
                                <h6 class="mb-1">{{ $qualification->degree_title ?: $qualification->education_level }}</h6>
                                @if($qualification->passing_year)
                                    <small class="text-muted">{{ $qualification->passing_year }}</small>
                                @endif
                            </div>
                            <div class="text-muted">
                                @if($qualification->institute_name)
                                    {{ $qualification->institute_name }}
                                @endif
                                @if($qualification->major)
                                    <span>&middot; {{ $qualification->major }}</span>
                                @endif
                            </div>
                            <div class="small text-muted mt-1">
                                @if($qualification->result_type || $qualification->cgpa)
                                    <span class="mr-2">
                                        @lang('Result'):
                                        {{ $qualification->result_type }}
                                        {{ $qualification->cgpa }}
                                        @if($qualification->scale)
                                            / {{ $qualification->scale }}
                                        @endif
                                    </span>
                                @endif
                                @if($qualification->duration_years)
                                    <span>@lang('Duration'): {{ $qualification->duration_years }} @lang('year(s)')</span>
                                @endif
                            </div>
                            @if($qualification->achievement)
                                <p class="text-muted mt-2 mb-0">{{ $qualification->achievement }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">@lang('No qualification has been added.')</p>
                    @endforelse
                </div>
            </div>

            <div class="row">
                {{-- Skills --}}
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-star mr-2 text-primary"></i>@lang('Skills')</h5>
                        </div>
                        <div class="card-body">
                            @forelse($candidate->skills as $skill)
                                <div class="{{ $loop->last ? '' : 'mb-3' }}">
                                    <strong>{{ $skill->skill_name }}</strong>
                                    @if(!empty($skill->skill_learned_from) && is_array($skill->skill_learned_from))
                                        <div class="small text-muted mt-1">
                                            @lang('Learned from'): {{ implode(', ', $skill->skill_learned_from) }}
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <p class="text-muted mb-0">@lang('No skills have been added.')</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Languages --}}
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-language mr-2 text-primary"></i>@lang('Language Proficiency')</h5>
                        </div>
                        <div class="card-body">
                            @forelse($candidate->languageProficiencies as $language)
                                <div class="{{ $loop->last ? '' : 'border-bottom pb-2 mb-2' }}">
                                    <strong>{{ $language->language_name }}</strong>
                                    <div class="small text-muted mt-1">
                                        <span class="mr-2">@lang('Reading'): {{ $language->reading_level ?: '-' }}</span>
                                        <span class="mr-2">@lang('Writing'): {{ $language->writing_level ?: '-' }}</span>
                                        <span>@lang('Speaking'): {{ $language->speaking_level ?: '-' }}</span>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted mb-0">@lang('No language proficiency has been added.')</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- Preferred Job Categories --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-th-large mr-2 text-primary"></i>@lang('Preferred Job Categories')</h5>
                </div>
                <div class="card-body">
                    @forelse($candidate->preferredJobCategories as $category)
                        <div class="{{ $loop->last ? '' : 'border-bottom pb-3 mb-3' }}">
                            <h6 class="mb-1">{{ $category->functional_area ?: __('Preferred category') }}</h6>
                            @if($category->special_skills)
                                <p class="text-muted mb-2">{{ $category->special_skills }}</p>
                            @endif
                            @if(!empty($category->preferred_locations_inside) && is_array($category->preferred_locations_inside))
                                <div class="small text-muted">
                                    @lang('Preferred locations'): {{ implode(', ', $category->preferred_locations_inside) }}
                                </div>
                            @endif
                            @if(!empty($category->preferred_organization_types) && is_array($category->preferred_organization_types))
                                <div class="small text-muted">
                                    @lang('Organization types'): {{ implode(', ', $category->preferred_organization_types) }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">@lang('No preferred job category has been added.')</p>
                    @endforelse
                </div>
            </div>
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle mr-1"></i>
                @lang('This applicant has not registered an account, so only the submitted application details are available.')
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-clipboard-list mr-2 text-primary"></i>@lang('Application Details')</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block">@lang('Applied For')</small>
                    <strong>{{ optional($applicant->job)->title ?? '-' }}</strong>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">@lang('Applied On')</small>
                    <strong>{{ $applicant->created_at ? $applicant->created_at->format('d M Y, h:i A') : '-' }}</strong>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">@lang('Status')</small>
                    <span class="badge badge-{{ $statusColor }}">{{ ucfirst($status) }}</span>
                </div>
                @if($applicant->status_note)
                    <div class="mb-0">
                        <small class="text-muted d-block">@lang('Note to Candidate')</small>
                        <span>{{ $applicant->status_note }}</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history mr-2 text-primary"></i>@lang('Status History')</h5>
            </div>
            <div class="card-body">
                @forelse($applicant->statusHistories as $history)
                    @php
                        $historyColor = $statusColors[$history->status] ?? 'secondary';
                    @endphp
                    <div class="{{ $loop->last ? '' : 'border-bottom pb-3 mb-3' }}">
                        <div class="d-flex justify-content-between flex-wrap">
                            <span class="badge badge-{{ $historyColor }}">{{ ucfirst($history->status) }}</span>
                            <small class="text-muted">{{ $history->created_at ? $history->created_at->format('d M Y, h:i A') : '-' }}</small>
                        </div>
                        @if($history->note)
                            <p class="text-muted mb-1 mt-2">{{ $history->note }}</p>
                        @endif
                        <small class="text-muted">
                            @lang('By'): {{ optional($history->changedBy)->name ?? __('System') }}
                        </small>
                    </div>
                @empty
                    <p class="text-muted mb-0">@lang('No status changes have been recorded yet.')</p>
                @endforelse
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user mr-2 text-primary"></i>@lang('Personal Information')</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block">@lang('Name')</small>
                    <strong>{{ $displayName }}</strong>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">@lang('Email')</small>
                    <strong>{{ $displayEmail ?: '-' }}</strong>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block">@lang('Phone')</small>
                    <strong>{{ $displayPhone ?: '-' }}</strong>
                </div>
                @if($candidate)
                    @if($candidate->date_of_birth)
                        <div class="mb-3">
                            <small class="text-muted d-block">@lang('Date of Birth')</small>
                            <strong>{{ optional($candidate->date_of_birth)->format('d M Y') }}</strong>
                        </div>
                    @endif
                    @if($candidate->gender)
                        <div class="mb-3">
                            <small class="text-muted d-block">@lang('Gender')</small>
                            <strong>{{ $candidate->gender }}</strong>
                        </div>
                    @endif
                    @if($candidate->marital_status)
                        <div class="mb-3">
                            <small class="text-muted d-block">@lang('Marital Status')</small>
                            <strong>{{ $candidate->marital_status }}</strong>
                        </div>
                    @endif
                    @if($candidate->nationality)
                        <div class="mb-3">
                            <small class="text-muted d-block">@lang('Nationality')</small>
                            <strong>{{ $candidate->nationality }}</strong>
                        </div>
                    @endif
                    @if($candidate->present_address)
                        <div class="mb-0">
                            <small class="text-muted d-block">@lang('Present Address')</small>
                            <strong>{{ $candidate->present_address }}</strong>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-file-alt mr-2 text-primary"></i>@lang('Resume')</h5>
            </div>
            <div class="card-body">
                @if($applicant->resume_link)
                    <a href="{{ $applicant->resume_link }}" target="_blank" class="btn btn-outline-success btn-block">
                        <i class="fas fa-external-link-alt mr-1"></i> @lang('Open Resume Link')
                    </a>
                @elseif($applicant->resume_pdf)
                    <a href="{{ URL::to('/') }}/storage/resume_cvs_apply/{{ $applicant->resume_pdf }}" target="_blank" class="btn btn-outline-success btn-block">
                        <i class="fas fa-file-pdf mr-1"></i> @lang('View Resume PDF')
                    </a>
                @else
                    <p class="text-muted mb-0">@lang('No resume was attached to this application.')</p>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Status Update Modal --}}
<div class="modal fade" id="statusModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="POST" action="{{ route('company.applicants.updateStatus', $applicant->id) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Update Applicant Status')</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Applicant')</label>
                        <p class="form-control-plaintext font-weight-bold">{{ $applicant->fullname }}</p>
                    </div>
                    <div class="form-group">
                        <label for="status">@lang('Status')</label>
                        <select name="status" id="status" class="form-control">
                            @foreach(['pending','reviewed','shortlisted','interview','approved','rejected'] as $s)
                                <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>
                                    {{ ucfirst($s) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="status_note">@lang('Note to Candidate') <small class="text-muted">(@lang('optional'))</small></label>
                        <textarea name="status_note" id="status_note" class="form-control" rows="3"
                            placeholder="@lang('Add a message for the candidate...')">{{ $applicant->status_note }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">@lang('Cancel')</button>
                    <button type="submit" class="btn btn-primary">@lang('Save & Notify')</button>
                </div>
            </form>
        </div>
    </div>
</div>

@stop
