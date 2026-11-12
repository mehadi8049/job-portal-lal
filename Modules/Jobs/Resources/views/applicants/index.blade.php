@extends('core::layouts.app')
@section('title', __('All Applicants'))
@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-2">
        <h1 class="h3 mb-4 text-gray-800">@lang('All Applicants')</h1>
        <div class="ml-auto d-sm-flex">
          <form method="get" action="" class="form-inline">
              <div class="input-group mr-2">
                  <input type="text" name="search" value="{{ \Request::get('search', '') }}" class="form-control bg-light border-0 small" placeholder="@lang('Search name or email..')" aria-label="Search" aria-describedby="basic-addon2">
                  <div class="input-group-append">
                      <button class="btn btn-primary" type="submit">
                          <i class="fas fa-search fa-sm"></i>
                      </button>
                  </div>
              </div>
              <select name="status" class="form-control mr-2">
                  <option value="">@lang('All statuses')</option>
                  @foreach(\Modules\Jobs\Entities\JobApplicant::STATUSES as $s)
                      <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                  @endforeach
              </select>
              <button type="submit" class="btn btn-primary">@lang('Filter')</button>
          </form>
        </div>        
</div>
<div class="row">
    <div class="col-md-12">
        @if($data->count() > 0)
            <div class="card">
                <div class="table-responsive">
                     <table class="table card-table table-vcenter">
                        <thead class="thead-dark">
                            <tr>
                                <th>@lang('Job Info')</th>
                                <th>@lang('Company Info')</th>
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
                                @if(isset($item->job))
                                <small>@lang('Job Tile'): 
                                  <a href="{{ route('settings.jobs.edit', ['job' => $item->id]) }}" class="text-dark">
                                    <strong>{{$item->job->title}}</strong>
                                  </a>
                                </small>
                                @endif
                               </td>
                               <td>
                                  @if(isset($item->job->company))
                                   <small>@lang('Name'): <a href="{{ route('settings.companies.edit', ['company' => $item->job->company]) }}" class="text-dark">
                                    <strong>{{ $item->job->company->company_name }}</strong>
                                    </a>
                                   </small><br>
                                   <small>@lang('Email'): <strong>{{ $item->job->company->company_email }}</strong></small>
                                   @endif
                               </td>
                               <td>
                                 <small>@lang('Full name'): <strong>{{$item->fullname}}</strong></small><br>
                                 <small>@lang('Email'): <strong>{{$item->email}}</strong></small>
                               </td>

                               <td class="td_description">
                               <small>{{$item->description}}</small>
                              </td>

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
                              </td>

                                <td>
                                  <div class="d-flex">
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
                                        <div class="p-1"> 
                                          <form method="post" action="{{ route('settings.jobs.applicants.destroy', $item->id) }}" onsubmit="return confirm('@lang('Confirm delete?')');">
                                              @csrf
                                              @method('DELETE')
                                                <button type="submit" class="badge badge-danger border-0">@lang('Delete')</button>
                                          </form>
                                        </div>
                                  </div>
                              </td>
                              
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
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