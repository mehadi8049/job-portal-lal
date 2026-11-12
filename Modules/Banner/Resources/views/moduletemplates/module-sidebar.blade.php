@can('admin')
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBanners" aria-expanded="false"
        aria-controls="collapseBanners">
        <i class="fas fa-images"></i>
        <span>@lang('Promotional Banners')</span>
    </a>
    <div id="collapseBanners" class="collapse {{ request()->is('settings/banners*') ? 'show' : '' }}"
        aria-labelledby="headingBanners" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item {{ request()->routeIs('settings.banners.index') ? 'active' : '' }}"
                href="{{ route('settings.banners.index') }}">
                <span>@lang('All Banners')</span>
            </a>
            <a class="collapse-item {{ request()->routeIs('settings.banners.create') ? 'active' : '' }}"
                href="{{ route('settings.banners.create') }}">
                <span>@lang('Create Banner')</span>
            </a>
        </div>
    </div>
</li>
@endcan
