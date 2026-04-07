<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * ngrok http 8000
     * taskkill /f /im ngrok.exe
     * ipconfig
     */
    public function getBaseUrl()
    {
        return config('services.api.url');
    }
}
