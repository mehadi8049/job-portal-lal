@extends('core::layouts.app')

@section('title', __('Promotional Banners'))

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-2">
        <h1 class="h3 mb-4 text-gray-800">@lang('Promotional Banners')</h1>
        <div class="ml-auto d-sm-flex align-items-center">
            <form method="get" action="" class="navbar-search mr-2 mb-2 mb-sm-0">
                <div class="input-group">
                    <input type="text" name="search" value="{{ \Request::get('search', '') }}"
                        class="form-control bg-light border-0 small" placeholder="@lang('Search banner')" aria-label="Search">
                    <select name="position" class="form-control bg-light border-0 small" style="max-width: 190px;">
                        <option value="all" {{ ($position ?? 'all') === 'all' ? 'selected' : '' }}>@lang('All positions')</option>
                        @foreach ($positions as $key => $label)
                            <option value="{{ $key }}" {{ ($position ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <select name="status" class="form-control bg-light border-0 small" style="max-width: 140px;">
                        <option value="all" {{ ($status ?? 'all') === 'all' ? 'selected' : '' }}>@lang('All status')</option>
                        <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>@lang('Active')</option>
                        <option value="inactive" {{ ($status ?? '') === 'inactive' ? 'selected' : '' }}>@lang('Inactive')</option>
                        <option value="scheduled" {{ ($status ?? '') === 'scheduled' ? 'selected' : '' }}>@lang('Scheduled')</option>
                        <option value="expired" {{ ($status ?? '') === 'expired' ? 'selected' : '' }}>@lang('Expired')</option>
                    </select>
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search fa-sm"></i>
                        </button>
                    </div>
                </div>
            </form>
            <a href="{{ route('settings.banners.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> @lang('Create banner')
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            @if ($data->count() > 0)
                <div class="card">
                    <div class="table-responsive">
                        <table class="table card-table table-vcenter text-nowrap">
                            <thead class="thead-dark">
                                <tr>
                                    <th>@lang('Banner')</th>
                                    <th>@lang('Position')</th>
                                    <th>@lang('Schedule')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Clicks')</th>
                                    <th>@lang('Order')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($item->image_url)
                                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}"
                                                        class="rounded mr-3" style="width: 72px; height: 42px; object-fit: cover;">
                                                @endif
                                                <div>
                                                    <strong>{{ $item->title }}</strong>
                                                    @if ($item->subtitle)
                                                        <div class="small text-muted">{{ $item->subtitle }}</div>
                                                    @endif
                                                    @if ($item->link_url)
                                                        <div class="small text-muted text-truncate" style="max-width: 260px;">
                                                            {{ $item->link_url }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-light border">
                                                {{ $positions[$item->position] ?? $item->position }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="small text-muted">
                                                @if ($item->starts_at)
                                                    @lang('From'): {{ $item->starts_at->format('M j, Y H:i') }}<br>
                                                @endif
                                                @if ($item->ends_at)
                                                    @lang('To'): {{ $item->ends_at->format('M j, Y H:i') }}
                                                @endif
                                                @if (!$item->starts_at && !$item->ends_at)
                                                    @lang('Always visible')
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if (!$item->is_active)
                                                <span class="badge badge-secondary">@lang('Inactive')</span>
                                            @elseif ($item->is_expired)
                                                <span class="badge badge-danger">@lang('Expired')</span>
                                            @elseif ($item->is_scheduled)
                                                <span class="badge badge-info">@lang('Scheduled')</span>
                                            @else
                                                <span class="badge badge-success">@lang('Active')</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-pill badge-light border">{{ $item->clicks }}</span>
                                        </td>
                                        <td>{{ $item->sort_order }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-default dropdown-toggle"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a href="{{ route('settings.banners.edit', $item->id) }}"
                                                        class="dropdown-item">@lang('Edit')</a>
                                                    @if ($item->link_url)
                                                        <a href="{{ $item->link_url }}" target="_blank"
                                                            class="dropdown-item">@lang('Preview link')</a>
                                                    @endif
                                                    <form method="post"
                                                        action="{{ route('settings.banners.destroy', $item->id) }}"
                                                        onsubmit="return confirm('@lang('Confirm delete?')');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="dropdown-item text-danger">@lang('Delete')</button>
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
                {{ $data->appends(Request::all())->links() }}
            </div>

            @if ($data->count() == 0)
                <div class="text-center py-5">
                    <div class="error mx-auto mb-3"><i class="fas fa-images"></i></div>
                    <p class="lead text-gray-800">@lang('No banners found')</p>
                    <p class="text-gray-500">@lang('Create your first promotional banner to get started.')</p>
                    <a href="{{ route('settings.banners.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> @lang('Create banner')
                    </a>
                </div>
            @endif
        </div>
    </div>
@stop
