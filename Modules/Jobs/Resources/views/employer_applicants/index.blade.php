@extends('core::layouts.app')
@section('title', __('All Applicants'))
@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-2">
        <h1 class="h3 mb-4 text-gray-800">@lang('All Applicants')</h1>
</div>

<div class="row">
    @foreach($statusCounts as $status => $count)
        @php
            $statusColors = [
                'pending'     => 'secondary',
                'reviewed'    => 'info',
                'shortlisted' => 'warning',
                'interview'   => 'primary',
                'approved'    => 'success',
                'rejected'    => 'danger',
            ];
            $color = $statusColors[$status] ?? 'secondary';
        @endphp
        <div class="col-md-2 col-sm-4 mb-3">
            <a href="{{ route('company.applicants.index', ['status' => $status]) }}" class="text-decoration-none">
                <div class="card border-left-{{ $color }} shadow h-100 py-2">
                    <div class="card-body py-2">
                        <div class="text-xs font-weight-bold text-{{ $color }} text-uppercase mb-1">
                            @lang(ucfirst($status))
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $count }}</div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="row mb-3">
    <div class="col-md-12">
        <form method="get" action="{{ route('company.applicants.index') }}" class="form-inline flex-wrap">
            <div class="input-group mr-2 mb-2">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control bg-light border-0 small" placeholder="@lang('Search name or email..')">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search fa-sm"></i>
                    </button>
                </div>
            </div>

            <select name="status" class="form-control mr-2 mb-2">
                <option value="">@lang('All statuses')</option>
                @foreach(\Modules\Jobs\Entities\JobApplicant::STATUSES as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>

            <select name="job_id" class="form-control mr-2 mb-2">
                <option value="">@lang('All jobs')</option>
                @foreach($jobs as $job)
                    <option value="{{ $job->id }}" {{ (string) request('job_id') === (string) $job->id ? 'selected' : '' }}>{{ $job->title }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary mb-2">@lang('Filter')</button>
            @if(request()->hasAny(['search', 'status', 'job_id']))
                <a href="{{ route('company.applicants.index') }}" class="btn btn-link mb-2">@lang('Reset')</a>
            @endif
        </form>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        @if($data->count() > 0)
            <form method="post" action="{{ route('company.applicants.bulkShortlist') }}" id="bulkShortlistForm" class="d-flex flex-wrap align-items-center mb-2">
                @csrf
                <label class="mb-0 mr-2 font-weight-bold">@lang('Bulk shortlist')</label>
                <input type="text" name="status_note" class="form-control form-control-sm mr-2" style="max-width: 320px;" placeholder="@lang('Optional note to selected candidates')">
                <button type="submit" class="btn btn-warning btn-sm" onclick="return confirm('@lang('Shortlist selected applicants?')');">
                    <i class="fas fa-check-double mr-1"></i> @lang('Shortlist Selected')
                </button>
            </form>

                <div class="card">
                    <div class="table-responsive">
                         <table class="table card-table table-vcenter">
                            <thead class="thead-dark">
                                <tr>
                                    <th style="width: 32px;">
                                        <input type="checkbox" id="selectAllApplicants">
                                    </th>
                                    <th>@lang('Job Info')</th>
                                    <th>@lang('Applicants Info')</th>
                                    <th>@lang('Description')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $item)
                                <tr>
                                  <td>
                                    <input type="checkbox" name="ids[]" value="{{ $item->id }}" class="applicant-checkbox" form="bulkShortlistForm">
                                  </td>
                                   <td>
                                    @if(isset($item->job))
                                    <small>@lang('Job Tile'):
                                      <a href="{{ route('company.jobs.edit', $item->job) }}" class="text-dark">
                                        <strong>{{$item->job->title}}</strong>
                                      </a>
                                    </small>
                                    @endif
                                   </td>
                                   <td>
                                     <small><strong>@lang('Full name')</strong>: <a href="{{ route('company.applicants.show', $item->id) }}" class="text-dark">{{$item->fullname}}</a></small><br>
                                     <small><strong>@lang('Email')</strong>: {{$item->email}}</small>
                                   </td>

                                   <td class="td_description">
                                   <small>{{$item->description}}</small>
                                  </td>

                                  {{-- Status badge --}}
                                  <td>
                                    @php
                                        $statusColors = [
                                            'pending'     => 'secondary',
                                            'reviewed'    => 'info',
                                            'shortlisted' => 'warning',
                                            'interview'   => 'primary',
                                            'approved'    => 'success',
                                            'rejected'    => 'danger',
                                        ];
                                        $color = $statusColors[$item->status ?? 'pending'] ?? 'secondary';
                                    @endphp
                                    <span class="badge badge-{{ $color }}">{{ ucfirst($item->status ?? 'pending') }}</span>
                                    @if($item->shortlisted_at)
                                        <br><small class="text-muted">{{ $item->shortlisted_at->format('d M Y') }}</small>
                                    @endif
                                  </td>

                                    <td>
                                      <div class="d-flex flex-wrap" style="gap:4px;">
                                            <div class="p-1">
                                              <a href="{{ route('company.applicants.show', $item->id) }}">
                                                <span class="badge badge-primary"><i class="fas fa-user"></i> @lang('View Profile')</span>
                                              </a>
                                            </div>
                                            <div class="p-1">
                                              @if($item->resume_link)
                                                <a href="{{ $item->resume_link }}">
                                                  <span class="badge badge-success">@lang('View Resume')</span>
                                                </a>
                                              @elseif($item->resume_pdf)
                                                <a href="{{ URL::to('/') }}/storage/resume_cvs_apply/{{ $item->resume_pdf }}">
                                                  <span class="badge badge-info">@lang('View Resume')</span>
                                                </a>
                                              @endif
                                            </div>

                                            {{-- Quick shortlist --}}
                                            @if(!$item->isShortlisted())
                                            <div class="p-1">
                                                <button type="submit" form="shortlistForm{{ $item->id }}" class="badge badge-warning border-0">
                                                    <i class="fas fa-check"></i> @lang('Shortlist')
                                                </button>
                                            </div>
                                            @endif

                                            {{-- Update Status --}}
                                            <div class="p-1">
                                                <button type="button" class="badge badge-primary border-0"
                                                    data-toggle="modal"
                                                    data-target="#statusModal{{ $item->id }}">
                                                    @lang('Update Status')
                                                </button>
                                            </div>

                                            <div class="p-1">
                                              <form method="post" action="{{ route('company.applicants.destroy', $item->id) }}" onsubmit="return confirm('@lang('Confirm delete?')');">
                                                  @csrf
                                                  @method('DELETE')
                                                    <button type="submit" class="badge badge-danger border-0">@lang('Delete')</button>
                                              </form>
                                            </div>
                                      </div>
                                  </td>

                                </tr>

                                {{-- Status Update Modal --}}
                                <div class="modal fade" id="statusModal{{ $item->id }}" tabindex="-1" role="dialog">
                                  <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                      <form method="POST" action="{{ route('company.applicants.updateStatus', $item->id) }}">
                                        @csrf
                                        <div class="modal-header">
                                          <h5 class="modal-title">@lang('Update Applicant Status')</h5>
                                          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                          <div class="form-group">
                                            <label>@lang('Applicant')</label>
                                            <p class="form-control-plaintext font-weight-bold">{{ $item->fullname }}</p>
                                          </div>
                                          <div class="form-group">
                                            <label for="status_{{ $item->id }}">@lang('Status')</label>
                                            <select name="status" id="status_{{ $item->id }}" class="form-control">
                                                @foreach(\Modules\Jobs\Entities\JobApplicant::STATUSES as $s)
                                                    <option value="{{ $s }}" {{ ($item->status ?? 'pending') === $s ? 'selected' : '' }}>
                                                        {{ ucfirst($s) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                          </div>
                                          <div class="form-group">
                                            <label for="note_{{ $item->id }}">@lang('Note to Candidate') <small class="text-muted">(@lang('optional'))</small></label>
                                            <textarea name="status_note" id="note_{{ $item->id }}" class="form-control" rows="3"
                                                placeholder="@lang('Add a message for the candidate...')">{{ $item->status_note }}</textarea>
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

                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Quick shortlist forms (outside the table so they never nest) --}}
                @foreach($data as $item)
                    <form method="post" action="{{ route('company.applicants.shortlist', $item->id) }}" id="shortlistForm{{ $item->id }}">
                        @csrf
                    </form>
                @endforeach
        @endif
        <div class="mt-4">
            {{ $data->appends( Request::all() )->links() }}
        </div>
    </div>

</div>

<div class="row">
  <div class="col-lg-12">
    @if($data->count() == 0)
    <div class="text-center">
      <div class="error mx-auto mb-3"><i class="fas fa-bullhorn"></i></div>
      <p class="lead text-gray-800">@lang('No Applicants Found')</p>
      <p class="text-gray-500">@lang("You don't have any applicants. Please share your jobs for candidates").</p>
    </div>
    @endif
  </div>
</div>

@stop

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var selectAll = document.getElementById('selectAllApplicants');
        if (selectAll) {
            selectAll.addEventListener('change', function () {
                document.querySelectorAll('.applicant-checkbox').forEach(function (checkbox) {
                    checkbox.checked = selectAll.checked;
                });
            });
        }
    });
</script>
@endpush
