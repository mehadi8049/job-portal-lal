@auth
<li class="nav-item dropdown no-arrow mx-1">
    <a class="nav-link dropdown-toggle" href="#" id="notificationDropdown" role="button"
        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-bell fa-fw"></i>
        @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
        @if($unreadCount > 0)
            <span class="badge badge-danger badge-counter">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
        @endif
    </a>

    <!-- Dropdown - Notifications -->
    <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
        aria-labelledby="notificationDropdown">

        <h6 class="dropdown-header">
            @lang('Notifications')
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.markAllRead') }}" class="d-inline float-right">
                    @csrf
                    <button type="submit" class="btn btn-link btn-sm text-white p-0" style="font-size:11px;">
                        @lang('Mark all read')
                    </button>
                </form>
            @endif
        </h6>

        @forelse(auth()->user()->notifications()->latest()->take(5)->get() as $notification)
            @php
                $data  = $notification->data;
                $color = $data['color'] ?? 'primary';
                $icon  = $data['icon']  ?? 'fas fa-bell';
                $link  = route('notifications.read', $notification->id);
            @endphp
            <a class="dropdown-item d-flex align-items-center {{ $notification->read_at ? '' : 'font-weight-bold' }}"
                href="{{ $link }}">
                <div class="mr-3">
                    <div class="icon-circle bg-{{ $color }}">
                        <i class="{{ $icon }} text-white"></i>
                    </div>
                </div>
                <div>
                    <div class="small text-gray-500">{{ $notification->created_at->diffForHumans() }}</div>
                    <span class="{{ $notification->read_at ? 'text-gray-600' : '' }}">
                        {{ $data['message'] ?? '' }}
                    </span>
                </div>
            </a>
        @empty
            <div class="dropdown-item text-center text-gray-500 py-3">
                <i class="fas fa-bell-slash fa-2x mb-2 d-block text-gray-300"></i>
                @lang('No notifications yet')
            </div>
        @endforelse

        <a class="dropdown-item text-center small text-gray-500" href="{{ route('notifications.index') }}">
            @lang('Show All Notifications')
        </a>
    </div>
</li>
@endauth
