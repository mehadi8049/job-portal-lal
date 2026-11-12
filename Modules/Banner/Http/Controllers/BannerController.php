<?php

namespace Modules\Banner\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Modules\Banner\Entities\Banner;

class BannerController extends Controller
{
    public function index(Request $request)
    {
        $query = Banner::query();

        if ($request->filled('search')) {
            $keyword = $request->input('search');
            $query->where(function ($query) use ($keyword) {
                $query->where('title', 'like', '%' . $keyword . '%')
                    ->orWhere('subtitle', 'like', '%' . $keyword . '%')
                    ->orWhere('link_url', 'like', '%' . $keyword . '%');
            });
        }

        $position = $request->input('position', 'all');
        if ($position !== 'all') {
            $query->where('position', $position);
        }

        $status = $request->input('status', 'all');
        if ($status === 'active') {
            $query->active();
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        } elseif ($status === 'scheduled') {
            $query->where('is_active', true)
                ->whereNotNull('starts_at')
                ->where('starts_at', '>', now());
        } elseif ($status === 'expired') {
            $query->whereNotNull('ends_at')
                ->where('ends_at', '<', now());
        }

        $data = $query->ordered()->paginate(10);
        $positions = Banner::positions();

        return view('banner::banners.index', compact('data', 'positions', 'position', 'status'));
    }

    public function create()
    {
        $positions = Banner::positions();

        return view('banner::banners.create', compact('positions'));
    }

    public function store(Request $request)
    {
        $this->validateBanner($request);

        $data = $request->only([
            'title',
            'subtitle',
            'link_url',
            'button_text',
            'position',
            'sort_order',
        ]);

        $data['image'] = $request->file('image')->store('banners', 'public');
        if ($request->hasFile('mobile_image')) {
            $data['mobile_image'] = $request->file('mobile_image')->store('banners', 'public');
        }

        $data['is_active'] = $request->input('is_active') ? true : false;
        $data['open_in_new_tab'] = $request->input('open_in_new_tab') ? true : false;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['starts_at'] = $request->filled('starts_at') ? Carbon::parse($request->input('starts_at')) : null;
        $data['ends_at'] = $request->filled('ends_at') ? Carbon::parse($request->input('ends_at')) : null;

        Banner::create($data);

        return redirect()->route('settings.banners.index')
            ->with('success', __('Banner created successfully'));
    }

    public function edit($id)
    {
        $item = Banner::findOrFail($id);
        $positions = Banner::positions();

        return view('banner::banners.edit', compact('item', 'positions'));
    }

    public function update(Request $request, $id)
    {
        $item = Banner::findOrFail($id);

        $this->validateBanner($request, $item);

        $data = $request->only([
            'title',
            'subtitle',
            'link_url',
            'button_text',
            'position',
            'sort_order',
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($item->image);
            $data['image'] = $request->file('image')->store('banners', 'public');
        }

        if ($request->hasFile('mobile_image')) {
            $this->deleteImage($item->mobile_image);
            $data['mobile_image'] = $request->file('mobile_image')->store('banners', 'public');
        }

        $data['is_active'] = $request->input('is_active') ? true : false;
        $data['open_in_new_tab'] = $request->input('open_in_new_tab') ? true : false;
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['starts_at'] = $request->filled('starts_at') ? Carbon::parse($request->input('starts_at')) : null;
        $data['ends_at'] = $request->filled('ends_at') ? Carbon::parse($request->input('ends_at')) : null;

        $item->update($data);

        return redirect()->route('settings.banners.index')
            ->with('success', __('Banner updated successfully'));
    }

    public function destroy($id)
    {
        $item = Banner::findOrFail($id);

        $this->deleteImage($item->image);
        $this->deleteImage($item->mobile_image);

        $item->delete();

        return redirect()->route('settings.banners.index')
            ->with('success', __('Banner deleted successfully'));
    }

    public function click(Banner $banner)
    {
        $banner->increment('clicks');

        if ($banner->link_url) {
            return redirect()->away($banner->link_url);
        }

        return redirect()->back();
    }

    protected function validateBanner(Request $request, $item = null)
    {
        $imageRule = $item ? 'nullable' : 'required';

        $request->validate([
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'image'       => $imageRule . '|image|mimes:jpg,jpeg,png,gif,webp,svg|max:5120',
            'mobile_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp,svg|max:5120',
            'link_url'    => 'nullable|url|max:2048',
            'button_text' => 'nullable|string|max:100',
            'position'    => 'required|in:' . implode(',', array_keys(Banner::positions())),
            'sort_order'  => 'nullable|integer|min:0',
            'starts_at'   => 'nullable|date',
            'ends_at'     => 'nullable|date',
        ]);

        if ($request->filled('starts_at') && $request->filled('ends_at')) {
            if (Carbon::parse($request->input('ends_at'))->lt(Carbon::parse($request->input('starts_at')))) {
                throw ValidationException::withMessages([
                    'ends_at' => __('The end date must be after or equal to the start date.'),
                ]);
            }
        }
    }

    protected function deleteImage($path)
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
