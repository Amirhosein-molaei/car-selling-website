<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingCreateRequest;
use App\Http\Requests\Admin\SettingUpdateRequest;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display the site settings.
     */
    public function index(Request $request)
    {
        $setting = Setting::current();

        return view('admin.setting.index', compact('setting'));
    }

    /**
     * Show the form for creating the settings.
     */
    public function create()
    {
        if ($existing = Setting::current()) {
            return redirect()
                ->route('admin.setting.edit', $existing)
                ->with('success', 'تنظیمات قبلاً ایجاد شده است. همان رکورد را ویرایش کن.');
        }

        return view('admin.setting.create');
    }

    /**
     * Store the settings. Only one record can exist.
     */
    public function store(SettingCreateRequest $request)
    {
        if ($existing = Setting::current()) {
            return redirect()
                ->route('admin.setting.edit', $existing)
                ->with('success', 'تنظیمات قبلاً ایجاد شده است. همان رکورد را ویرایش کن.');
        }

        $inputs = $request->validated();

        if ($request->hasFile('logo')) {
            $inputs['logo'] = $request->file('logo')->store('settings', 'public');
        }

        if ($request->hasFile('icon')) {
            $inputs['icon'] = $request->file('icon')->store('settings', 'public');
        }

        Setting::create($inputs);

        return redirect()
            ->route('admin.setting.index')
            ->with('success', 'تنظیمات ایجاد شد.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Setting $setting)
    {
        return view('admin.setting.show', compact('setting'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Setting $setting)
    {
        return view('admin.setting.edit', compact('setting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SettingUpdateRequest $request, Setting $setting)
    {
        $inputs = $request->validated();

        if ($request->hasFile('logo')) {
            if ($setting->logo) {
                Storage::disk('public')->delete($setting->logo);
            }
            $inputs['logo'] = $request->file('logo')->store('settings', 'public');
        }

        if ($request->hasFile('icon')) {
            if ($setting->icon) {
                Storage::disk('public')->delete($setting->icon);
            }
            $inputs['icon'] = $request->file('icon')->store('settings', 'public');
        }

        $setting->update($inputs);

        return redirect()
            ->route('admin.setting.index')
            ->with('success', 'اطلاعات تنظیمات به‌روزرسانی شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Setting $setting)
    {
        if ($setting->logo) {
            Storage::disk('public')->delete($setting->logo);
        }

        if ($setting->icon) {
            Storage::disk('public')->delete($setting->icon);
        }

        $setting->delete();

        return redirect()
            ->route('admin.setting.index')
            ->with('success', 'تنظیمات حذف شد.');
    }
}
