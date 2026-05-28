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
                
                if (empty($hotelCopyright)) {
                    $hotelCopyright = '&copy; ' . date('Y') . ' ' . $hotelName . '. All Rights Reserved.';
                }
                
                view()->share('hotelName', $hotelName);
                view()->share('hotelLogo', $hotelLogo);
                view()->share('hotelCopyright', $hotelCopyright);
            } else {
                view()->share('hotelName', 'Anda Bungalows and Restaurant');
                view()->share('hotelLogo', null);
                view()->share('hotelCopyright', '&copy; ' . date('Y') . ' Anda Bungalows and Restaurant. All Rights Reserved.');
            }
        } catch (\Exception $e) {
            view()->share('hotelName', 'Anda Bungalows and Restaurant');
            view()->share('hotelLogo', null);
            view()->share('hotelCopyright', '&copy; ' . date('Y') . ' Anda Bungalows and Restaurant. All Rights Reserved.');
        }
    }
}
