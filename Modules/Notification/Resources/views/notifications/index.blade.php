@extends('core::layouts.app')
@section('title', __('Notifications'))

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">@lang('Notifications')</h1>
    @if($notifications->total() > 0)
        <form method="POST" action="{{ route('notifications.markAllRead') }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-check-double mr-1"></i> @lang('Mark All as Read')
            </button>
        </form>
    @endif
</div>

<div class="row">
    <div class="col-lg-12">

        @if($notifications->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($notifications as $notification)
                            @php
                                $data  = $notification->data;
                                $color = $data['color'] ?? 'primary';
                                $icon  = $data['icon']  ?? 'fas fa-bell';
                                $isUnread = is_null($notification->read_at);
                            @endphp
                            <div class="list-group-item list-group-item-action {{ $isUnread ? 'bg-light' : '' }} d-flex align-items-start">

                                <!-- Icon -->
                                <div class="mr-3 mt-1">
                                    <div class="icon-circle bg-{{ $color }}" style="width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                        <i class="{{ $icon }} text-white"></i>
                                    </div>
                                </div>

                                <!-- Content -->
                                <div class="flex-grow-1">
                                    @if($isUnread)
                                        <span class="badge badge-primary badge-pill float-right">@lang('New')</span>
                                    @endif
                                    <strong>{{ $data['title'] ?? '' }}</strong>
                                    <p class="mb-1 text-gray-600 small">{{ $data['message'] ?? '' }}</p>
                                    <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                </div>

                                <!-- Actions -->
                                <div class="ml-3 d-flex flex-column" style="gap:4px;">
                                    @if(isset($data['link']))
                                        <a href="{{ route('notifications.read', $notification->id) }}"
                                            class="btn btn-sm btn-outline-primary py-0 px-2">
                                            <i class="fas fa-eye fa-xs"></i>
                                        </a>
                                    @endif
                                    <form method="POST" action="{{ route('notifications.destroy', $notification->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"
                                            onclick="return confirm('@lang('Delete this notification?')')">
                                            <i class="fas fa-trash fa-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $notifications->links() }}
            </div>

        @else
            <div class="card shadow">
                <div class="card-body text-center py-5">
                    <i class="fas fa-bell-slash fa-4x text-gray-300 mb-3"></i>
                    <p class="lead text-gray-700">@lang('No Notifications')</p>
                    <p class="text-gray-500">@lang("You're all caught up! Check back later.")</p>
                </div>
            </div>
        @endif

    </div>
</div>
@stop
