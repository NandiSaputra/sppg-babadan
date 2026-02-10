<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->all();

        foreach ($data as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            
            if (!$setting) continue;

            if ($setting->type === 'image' && $request->hasFile($key)) {
                // Delete old image if exists
                if ($setting->value && !str_starts_with($setting->value, 'http')) {
                    Storage::disk('public')->delete($setting->value);
                }
                
                $path = $request->file($key)->store('settings', 'public');
                $setting->update(['value' => $path]);
            } else if ($setting->type !== 'image') {
                $setting->update(['value' => $value]);
            }
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
