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
            'hotel_initials' => ['required', 'string', 'max:10'],
            'hotel_address' => ['required', 'string', 'max:500'],
            'hotel_phone' => ['required', 'string', 'max:50'],
        ]);

        // Update settings
        Setting::setValue('hotel_name', $request->hotel_name);
        Setting::setValue('hotel_copyright', $request->hotel_copyright);
        Setting::setValue('hotel_initials', strtoupper($request->hotel_initials));
        Setting::setValue('hotel_address', $request->hotel_address);
        Setting::setValue('hotel_phone', $request->hotel_phone);

        // Handle hotel logo upload
        if ($request->hasFile('hotel_logo')) {
            // Folder tujuan: public/logos/ (langsung di public_html, tidak perlu symlink)
            $logoDir = public_path('logos');
            if (!file_exists($logoDir)) {
                mkdir($logoDir, 0775, true);
            }

            // Hapus logo lama jika ada
            $oldLogo = Setting::getValue('hotel_logo');
            if ($oldLogo) {
                $oldFile = public_path(str_replace('logos/', 'logos/', ltrim($oldLogo, '/')));
                // Coba hapus dari public/logos/
                $oldBasename = basename($oldLogo);
                $oldFilePath = $logoDir . '/' . $oldBasename;
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
                // Fallback: hapus dari storage disk jika masih ada
                $oldStoragePath = str_replace('storage/', '', $oldLogo);
                if (Storage::disk('public')->exists($oldStoragePath)) {
                    Storage::disk('public')->delete($oldStoragePath);
                }
            }

            // Simpan logo baru langsung ke public/logos/
            $file = $request->file('hotel_logo');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->move($logoDir, $filename);

            // Simpan path yang bisa diakses via asset() — "logos/filename.ext"
            Setting::setValue('hotel_logo', 'logos/' . $filename);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan profil hotel berhasil diperbarui.',
        ]);
    }

    /**
     * Delete the hotel logo.
     */
    public function deleteLogo(Request $request)
    {
        $logo = Setting::getValue('hotel_logo');
        if ($logo) {
            // Hapus dari public/logos/
            $basename = basename($logo);
            $publicPath = public_path('logos/' . $basename);
            if (file_exists($publicPath)) {
                unlink($publicPath);
            }

            // Fallback: hapus dari storage disk juga jika ada
            $storagePath = str_replace('storage/', '', $logo);
            if (Storage::disk('public')->exists($storagePath)) {
                Storage::disk('public')->delete($storagePath);
            }

            Setting::setValue('hotel_logo', null);
        }

        return response()->json([
            'success' => true,
            'message' => 'Logo hotel berhasil dihapus.',
        ]);
    }
}
