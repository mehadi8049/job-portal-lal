@php
    $bannerPosition = $position ?? 'home_top';
    $bannerLimit = $limit ?? 3;
    $bannerEmbedded = $embedded ?? false;
    $banners = \Modules\Banner\Entities\Banner::active()
        ->forPosition($bannerPosition)
        ->ordered()
        ->take($bannerLimit)
        ->get();
@endphp

@if ($banners->count() > 0)
    @once
        @push('head')
            <style>
                .promo-banners {
                    padding: 30px 0;
                }

                .promo-banner-card {
                    display: block;
                    position: relative;
                    overflow: hidden;
                    border-radius: 16px;
                    background: #0f172a;
                    box-shadow: 0 12px 30px rgba(15, 23, 42, .14);
                    text-decoration: none !important;
                }

                .promo-banner-img {
                    width: 100%;
                    height: 220px;
                    object-fit: cover;
                    display: block;
                    transition: transform .35s ease;
                }

                .promo-banner-card:hover .promo-banner-img {
                    transform: scale(1.03);
                }

                .promo-banner-overlay {
                    position: absolute;
                    inset: 0;
                    background: linear-gradient(90deg, rgba(15, 23, 42, .85) 0%, rgba(15, 23, 42, .5) 55%, rgba(15, 23, 42, .05) 100%);
                }

                .promo-banner-content {
                    position: absolute;
                    inset: 0;
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                    padding: 24px 28px;
                    color: #fff;
                }

                .promo-banner-content h3 {
                    color: #fff;
                    font-size: 24px;
                    font-weight: 800;
                    margin-bottom: 8px;
                    line-height: 1.2;
                }

                .promo-banner-content p {
                    color: rgba(255, 255, 255, .86);
                    font-size: 14px;
                    margin-bottom: 14px;
                    max-width: 420px;
                }

                .promo-banner-btn {
                    display: inline-flex;
                    align-items: center;
                    gap: 6px;
                    width: fit-content;
                    background: #ed7724;
                    color: #fff;
                    border-radius: 50px;
                    padding: 9px 20px;
                    font-size: 13px;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: .4px;
                }

                .promo-banners-home_sidebar {
                    padding: 0;
                }

                .promo-banners-home_sidebar .promo-banner-img {
                    height: 150px;
                }

                .promo-banners-home_sidebar .promo-banner-content {
                    padding: 16px;
                }

                .promo-banners-home_sidebar .promo-banner-content h3 {
                    font-size: 17px;
                }

                .promo-banners-home_sidebar .promo-banner-content p {
                    font-size: 12px;
                    margin-bottom: 8px;
                }

                .promo-banners-home_sidebar .promo-banner-btn {
                    padding: 6px 14px;
                    font-size: 11px;
                }

                @media (max-width: 767px) {
                    .promo-banner-img {
                        height: 180px;
                    }

                    .promo-banner-content {
                        padding: 18px;
                    }

                    .promo-banner-content h3 {
                        font-size: 19px;
                    }
                }
            </style>
        @endpush
    @endonce

    @php
        $columnClass = $bannerPosition === 'home_sidebar' ? 'col-12' : ($banners->count() === 1 ? 'col-12' : ($banners->count() === 2 ? 'col-md-6' : 'col-lg-4 col-md-6'));
    @endphp

    @if ($bannerEmbedded)
        <div class="row mt-3">
    @else
        <section class="promo-banners promo-banners-{{ $bannerPosition }}">
            <div class="container">
                <div class="row">
    @endif
                @foreach ($banners as $banner)
                    <div class="{{ $columnClass }} mb-4 mb-lg-0">
                        @php
                            $bannerLink = $banner->link_url ? route('banners.click', $banner) : null;
                            $bannerTarget = $banner->open_in_new_tab ? '_blank' : '_self';
                        @endphp

                        <a href="{{ $bannerLink ?? 'javascript:void(0)' }}"
                            @if ($bannerLink) target="{{ $bannerTarget }}" rel="noopener" @endif
                            class="promo-banner-card" @if (!$bannerLink) style="cursor: default;" @endif>
                            <picture>
                                @if ($banner->mobile_image_url)
                                    <source media="(max-width: 767px)" srcset="{{ $banner->mobile_image_url }}">
                                @endif
                                <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}"
                                    class="promo-banner-img" loading="lazy">
                            </picture>

                            @if ($banner->title || $banner->subtitle || $banner->button_text)
                                <div class="promo-banner-overlay"></div>
                                <div class="promo-banner-content">
                                    @if ($banner->title)
                                        <h3>{{ $banner->title }}</h3>
                                    @endif
                                    @if ($banner->subtitle)
                                        <p>{{ $banner->subtitle }}</p>
                                    @endif
                                    @if ($banner->button_text)
                                        <span class="promo-banner-btn">{{ $banner->button_text }}</span>
                                    @endif
                                </div>
                            @endif
                        </a>
                    </div>
                @endforeach
    @if ($bannerEmbedded)
        </div>
    @else
                </div>
            </div>
        </section>
    @endif
@endif
