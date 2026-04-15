<?php

namespace App\Helpers;

use App\Models\Settings;
use App\Services\BrevoMailService;
use Illuminate\Support\Str;

class Setting 
{
    public static function get($key) {
        try{
            return Settings::select('value')->where('name', $key)->where('status', 1)->first()->value;
        } catch (\Exception $e) {
            return null;
        }
    }
}