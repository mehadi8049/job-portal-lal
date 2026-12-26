@extends('core::layouts.app')
@section('title', __('Users'))
@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">@lang('Users')</h1>
    <div class="ml-auto d-sm-flex align-items-center">
        <form method="get" action="" class="navbar-search mr-2 mb-2 mb-sm-0">
            <div class="input-group">
                <input type="text" name="search" value="{{ \Request::get('search', '') }}" class="form-control bg-light border-0 small" placeholder="@lang('Search user')" aria-label="Search">
                <select name="role" class="form-control bg-light border-0 small" style="max-width: 140px;">
                    <option value="all" {{ ($role ?? 'all') === 'all' ? 'selected' : '' }}>@lang('All roles')</option>
                    <option value="admin" {{ ($role ?? '') === 'admin' ? 'selected' : '' }}>@lang('Admin')</option>
                    <option value="employer" {{ ($role ?? '') === 'employer' ? 'selected' : '' }}>@lang('Employer')</option>
                    <option value="candidate" {{ ($role ?? '') === 'candidate' ? 'selected' : '' }}>@lang('Candidate')</option>
                </select>
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search fa-sm"></i>
                    </button>
                </div>
            </div>
        </form>
        <a href="{{ route('settings.users.create') }}" class="btn btn-sm btn-success shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> @lang('Create')</a>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        @if($data->count() > 0)
        <div class="card mb-3">
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap">
                    <thead class="thead-dark">
                        <tr>
                            <th>@lang('Name')</th>
                            <th>@lang('E-mail')</th>
                            <th>@lang('Mobile')</th>
                            <th>@lang('Role')</th>
                            <th>@lang('Action')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $item)
                        <tr>
                            <td>
                                <a href="{{ route('settings.users.edit', $item) }}">{{ $item->name }}</a>
                            </td>
                            <td>
                                {{ $item->email }}
                            </td>
                            <td>
                                @if($item->primary_mobile)
                                    {{ $item->primary_mobile }}
                                    @if($item->hasVerifiedMobile())
                                        <span class="badge badge-success ml-1">@lang('Verified')</span>
                                    @else
                                        <span class="badge badge-warning ml-1">@lang('Unverified')</span>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                {{ $item->role }}
                            </td>
                            <td>
                                     <div class="d-flex">
                                        <div class="p-1 ">
                                             <a href="{{ route('settings.users.edit', $item) }}" class="btn btn-sm btn-primary">@lang('Edit')</a>
                                        </div>
                                        
                                        <div class="p-1 ">
                                              <form method="post" action="{{ route('settings.users.destroy', $item) }}" onsubmit="return confirm('@lang('Confirm delete?')');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fe fe-trash"></i> @lang('Delete')
                                                </button>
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
        {{ $data->appends( Request::all() )->links() }}
        @if($data->count() == 0)
        <div class="alert alert-primary text-center">
            <i class="fe fe-alert-triangle mr-2"></i> @lang('No users found')
        </div>
        @endif
    </div>
    
</div>
@stop