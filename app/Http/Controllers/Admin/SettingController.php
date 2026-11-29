<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\ImageUploader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $groups = Setting::orderBy('id')->get()->groupBy('group');

        return view('admin.settings.index', compact('groups'));
    }

    public function update(Request $request, string $group): JsonResponse
    {
        $settings = Setting::where('group', $group)->get();

        abort_if($settings->isEmpty(), 404);

        $rules = [];
        foreach ($settings as $setting) {
            $rules[$setting->key] = match ($setting->type) {
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
                default => 'nullable|string',
            };
        }

        $request->validate($rules);

        foreach ($settings as $setting) {
            if ($setting->type === 'image') {
                if ($request->hasFile($setting->key)) {
                    ImageUploader::delete($setting->value);
                    $setting->value = ImageUploader::store($request->file($setting->key), 'settings');
                    $setting->save();
                } elseif ($request->boolean('remove_'.$setting->key)) {
                    ImageUploader::delete($setting->value);
                    $setting->update(['value' => null]);
                }

                continue;
            }

            $setting->update(['value' => $request->input($setting->key)]);
        }

        return response()->json(['message' => 'Pengaturan berhasil disimpan.']);
    }
}
