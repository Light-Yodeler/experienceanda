<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Share hotel settings globally to all views safely
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $hotelName = \App\Models\Setting::getValue('hotel_name', 'Anda Bungalows and Restaurant');
                $hotelLogo = \App\Models\Setting::getValue('hotel_logo');
                $hotelCopyright = \App\Models\Setting::getValue('hotel_copyright');
                $hotelInitials = \App\Models\Setting::getValue('hotel_initials', 'ABR');
                $hotelAddress = \App\Models\Setting::getValue('hotel_address', 'Bungalows & Restaurant &mdash; Nusa Penida, Bali');
                $hotelPhone = \App\Models\Setting::getValue('hotel_phone', '+62 812-3456-7890');
                
                if (empty($hotelCopyright)) {
                    $hotelCopyright = '&copy; ' . date('Y') . ' ' . $hotelName . '. All Rights Reserved.';
                }
                
                view()->share('hotelName', $hotelName);
                view()->share('hotelLogo', $hotelLogo);
                view()->share('hotelCopyright', $hotelCopyright);
                view()->share('hotelInitials', $hotelInitials);
                view()->share('hotelAddress', $hotelAddress);
                view()->share('hotelPhone', $hotelPhone);
            } else {
                view()->share('hotelName', 'Anda Bungalows and Restaurant');
                view()->share('hotelLogo', null);
                view()->share('hotelCopyright', '&copy; ' . date('Y') . ' Anda Bungalows and Restaurant. All Rights Reserved.');
                view()->share('hotelInitials', 'ABR');
                view()->share('hotelAddress', 'Bungalows & Restaurant &mdash; Nusa Penida, Bali');
                view()->share('hotelPhone', '+62 812-3456-7890');
            }
        } catch (\Exception $e) {
            view()->share('hotelName', 'Anda Bungalows and Restaurant');
            view()->share('hotelLogo', null);
            view()->share('hotelCopyright', '&copy; ' . date('Y') . ' Anda Bungalows and Restaurant. All Rights Reserved.');
            view()->share('hotelInitials', 'ABR');
            view()->share('hotelAddress', 'Bungalows & Restaurant &mdash; Nusa Penida, Bali');
            view()->share('hotelPhone', '+62 812-3456-7890');
        }
    }
}
