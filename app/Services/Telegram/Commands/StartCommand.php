<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;

class StartCommand
{
    public function handle($chat_id)
    {
        $text = __('messages.main-menu-employer');
        $keyboard = KeyboardService::mainMenu();
        MessageService::sendMessageWithKeyboard($chat_id, $text, $keyboard);
    }
}
