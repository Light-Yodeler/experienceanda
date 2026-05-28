<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        return view('admin.settings.index');
    }

    /**
     * Update the hotel profile settings.
     */
    public function update(Request $request)
    {
        $request->validate([
            'hotel_name' => ['required', 'string', 'max:255'],
            'hotel_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'hotel_copyright' => ['required', 'string', 'max:255'],
        ]);

        // Update settings
        Setting::setValue('hotel_name', $request->hotel_name);
        Setting::setValue('hotel_copyright', $request->hotel_copyright);

        // Handle hotel logo upload
        if ($request->hasFile('hotel_logo')) {
            // Delete old logo file if it exists
            $oldLogo = Setting::getValue('hotel_logo');
            if ($oldLogo) {
                // Strip the "storage/" prefix to get the relative path inside storage/app/public
                $oldPath = str_replace('storage/', '', $oldLogo);
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            // Store the new logo on public disk under 'logos' directory
            $path = $request->file('hotel_logo')->store('logos', 'public');
            
            // Save path accessible by asset() helper, e.g. "storage/logos/filename.ext"
            Setting::setValue('hotel_logo', 'storage/' . $path);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan profil hotel berhasil diperbarui.',
        ]);
    }
}
