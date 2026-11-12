@php
    $isEdit = isset($item);
    $startsAt = old('starts_at', $isEdit && $item->starts_at ? $item->starts_at->format('Y-m-d\TH:i') : '');
    $endsAt = old('ends_at', $isEdit && $item->ends_at ? $item->ends_at->format('Y-m-d\TH:i') : '');
    $imageUrl = $isEdit && $item->image_url ? $item->image_url : '';
    $mobileImageUrl = $isEdit && $item->mobile_image_url ? $item->mobile_image_url : '';
@endphp

<form method="post"
    action="{{ $isEdit ? route('settings.banners.update', $item->id) : route('settings.banners.store') }}"
    enctype="multipart/form-data">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">@lang('Banner content')</h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">@lang('Title') <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $item->title ?? '') }}"
                            class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">@lang('Subtitle')</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle', $item->subtitle ?? '') }}"
                            class="form-control" placeholder="@lang('Short supporting text shown over the banner')">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Link URL')</label>
                                <input type="url" name="link_url" value="{{ old('link_url', $item->link_url ?? '') }}"
                                    class="form-control" placeholder="https://example.com/offer">
                                <small class="form-text text-muted">
                                    @lang('The banner will be clickable when a link is provided.')</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">@lang('Button text')</label>
                                <input type="text" name="button_text"
                                    value="{{ old('button_text', $item->button_text ?? '') }}" class="form-control"
                                    placeholder="@lang('Learn more')">
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="custom-control custom-checkbox">
                            <input type="hidden" name="open_in_new_tab" value="0">
                            <input type="checkbox" name="open_in_new_tab" value="1" class="custom-control-input"
                                {{ old('open_in_new_tab', $isEdit ? $item->open_in_new_tab : true) ? 'checked' : '' }}>
                            <span class="custom-control-label">@lang('Open link in a new tab')</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">@lang('Images')</h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">@lang('Banner image') @if (!$isEdit)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <div class="custom-file">
                            <input type="file" name="image" id="banner_image"
                                class="custom-file-input st-file-input" accept="image/*">
                            <label class="custom-file-label" for="banner_image">@lang('Choose image')</label>
                        </div>
                        <small class="form-text text-muted">
                            @lang('Recommended size: 1600x500px. JPG, PNG, WEBP or SVG, max 5MB.')</small>
                        <div class="mt-3">
                            <img id="banner_image_preview" src="{{ $imageUrl }}" alt=""
                                class="img-fluid rounded border"
                                style="max-height: 180px; object-fit: cover; {{ $imageUrl ? '' : 'display: none;' }}">
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="form-label">@lang('Mobile image')</label>
                        <div class="custom-file">
                            <input type="file" name="mobile_image" id="banner_mobile_image"
                                class="custom-file-input st-file-input" accept="image/*">
                            <label class="custom-file-label" for="banner_mobile_image">@lang('Choose mobile image')</label>
                        </div>
                        <small class="form-text text-muted">
                            @lang('Optional. Used on small screens when provided.')</small>
                        <div class="mt-3">
                            <img id="banner_mobile_image_preview" src="{{ $mobileImageUrl }}" alt=""
                                class="img-fluid rounded border"
                                style="max-height: 140px; object-fit: cover; {{ $mobileImageUrl ? '' : 'display: none;' }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">@lang('Placement')</h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">@lang('Position') <span class="text-danger">*</span></label>
                        <select name="position" class="form-control" required>
                            @foreach ($positions as $key => $label)
                                <option value="{{ $key }}"
                                    {{ old('position', $item->position ?? 'home_top') === $key ? 'selected' : '' }}>
                                    {{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">@lang('Sort order')</label>
                        <input type="number" name="sort_order" min="0"
                            value="{{ old('sort_order', $item->sort_order ?? 0) }}" class="form-control">
                        <small class="form-text text-muted">@lang('Lower numbers are displayed first.')</small>
                    </div>

                    <div class="form-group mb-0">
                        <label class="custom-control custom-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" class="custom-switch-input"
                                {{ old('is_active', $isEdit ? $item->is_active : true) ? 'checked' : '' }}>
                            <span class="custom-switch-indicator"></span>
                            <span class="custom-switch-description">@lang('Active')</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">@lang('Schedule')</h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">@lang('Start date')</label>
                        <input type="datetime-local" name="starts_at" value="{{ $startsAt }}" class="form-control">
                        <small class="form-text text-muted">@lang('Leave empty to start immediately.')</small>
                    </div>

                    <div class="form-group mb-0">
                        <label class="form-label">@lang('End date')</label>
                        <input type="datetime-local" name="ends_at" value="{{ $endsAt }}" class="form-control">
                        <small class="form-text text-muted">@lang('Leave empty to run indefinitely.')</small>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-save"></i> {{ $isEdit ? __('Update banner') : __('Create banner') }}
                    </button>
                    <a href="{{ route('settings.banners.index') }}" class="btn btn-secondary btn-block">
                        @lang('Cancel')
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function bindPreview(inputId, previewId) {
                var input = document.getElementById(inputId);
                var preview = document.getElementById(previewId);
                if (!input || !preview) {
                    return;
                }

                input.addEventListener('change', function() {
                    var label = input.nextElementSibling;
                    if (label && input.files.length > 0) {
                        label.textContent = input.files[0].name;
                    }

                    if (input.files && input.files[0]) {
                        preview.src = URL.createObjectURL(input.files[0]);
                        preview.style.display = 'block';
                    }
                });
            }

            bindPreview('banner_image', 'banner_image_preview');
            bindPreview('banner_mobile_image', 'banner_mobile_image_preview');
        });
    </script>
@endpush
