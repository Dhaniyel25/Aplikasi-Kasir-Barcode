<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $s = collect(array_keys(Setting::DEFAULTS))->mapWithKeys(fn ($k) => [$k => Setting::value($k)]);

        return view('settings.index', compact('s'));
    }

    public function update(Request $request)
    {
        $d = $request->validate([
            'store_name' => ['required', 'string', 'max:60'],
            'store_address' => ['nullable', 'string', 'max:200'],
            'store_phone' => ['nullable', 'string', 'max:30'],
            'receipt_footer' => ['nullable', 'string', 'max:150'],
            'paper' => ['required', 'in:58,80'],
        ]);

        // Pilihan kebijakan hanya diproses jika kolomnya tampil di halaman (V11 dan V12)
        foreach (['kasir_discount', 'require_shift'] as $key) {
            if ($request->has($key . '_present')) {
                $d[$key] = $request->boolean($key) ? '1' : '0';
            }
        }

        Setting::put($d);
        ActivityLog::record('pengaturan', 'Mengubah pengaturan toko');

        return back()->with('success', 'Pengaturan disimpan.');
    }
}
