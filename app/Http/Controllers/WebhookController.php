<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Services\Telegram\Handlers\CommandHandler;


class WebhookController extends Controller
{
    public function webhook()
    {
        $updates = Telegram::getWebhookUpdate()->toArray();
        CommandHandler::handle($updates);
        return response('Ok', 200);
    }
    public function webhookinfo()
    {
        return Telegram::getWebhookInfo();
    }
}
?>
