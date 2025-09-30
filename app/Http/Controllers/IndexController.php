<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use Telegram\Bot\Laravel\Facades\Telegram;

class IndexController extends Controller
{
    public function index()
    {
        $response = Telegram::setWebhook(['url' => env('TELEGRAM_WEBHOOK_URL')]);
        dd($response);
    }
}
