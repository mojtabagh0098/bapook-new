<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;

class VerifyCommand
{
    public function handle($chat_id)
    {
        $keyboard = KeyboardService::mainMenu();
        MessageService::sendMessageWithKeyboard($chat_id, __('messages.freelancer-phone-verification-text'), $keyboard, 'HTML', ['request_contact' => true]);
    }
}
