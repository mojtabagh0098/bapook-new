<?php

namespace App\Services\Telegram\Keyboards;

use Telegram\Bot\Keyboard\Keyboard;

class RequestContactKeyboard
{

    public static function get()
    {
        return Keyboard::make()
        ->setResizeKeyboard(true)
        ->setOneTimeKeyboard(true)
        ->setSelective(true)
        ->row([
            Keyboard::Button(['text' => '📞 - تایید شماره موبایل', 'callback_data' => 'verify_phone', 'request_contact' => true]),
            Keyboard::Button(['text' => '🔙 - برگشت', 'callback_data' => 'back_to_menu_from_request_contact'])
        ]);
    }
}
