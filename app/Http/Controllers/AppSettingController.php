<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class AppSettingController extends Controller
{

    public function change_locale($locale)
    {
        App::setLocale($locale);
        auth()->user()->app_setting->update([
            'locale' => $locale,
        ]);

        return redirect()->back();
    }

    public function change_theme($theme)
    {
        auth()->user()->app_setting->update([
            'theme' => $theme,
        ]);

        return redirect()->back();
    }
}
