@extends('core::layouts.app')

@section('title', __('Create Banner'))

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">@lang('Create Banner')</h1>
        <a href="{{ route('settings.banners.index') }}" class="btn btn-sm btn-secondary">
            <i class="fas fa-arrow-left"></i> @lang('Back to banners')
        </a>
    </div>

    @include('banner::banners._form', ['positions' => $positions])
@stop
