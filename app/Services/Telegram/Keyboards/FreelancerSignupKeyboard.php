<?php

namespace App\Services\Telegram\Keyboards;

use Telegram\Bot\Keyboard\Keyboard;

class MainMenuKeyboard
{
    public static function get(Array $inline_keyboard = [])
    {
        if (empty($inline_keyboard)) {
            $inline_keyboard = [
                [
                    Keyboard::inlineButton(['text' => '👔 - کارفرما', 'callback_data' => 'signup_as_employer']),
                    Keyboard::inlineButton(['text' => '💼 - فریلنسر', 'callback_data' => 'signup_as_freelancer']),
                ],
                [
                    Keyboard::inlineButton(['text' => '📒 - قوانین', 'callback_data' => 'prices']),
                ],
                [
                    Keyboard::inlineButton(['text' => '☎️ - پشتیبانی', 'callback_data' => 'my_orders']),
                ]
            ];
        }
        else {
            return Keyboard::make([
                'inline_keyboard' => $inline_keyboard
            ])
            ->setResizeKeyboard(true)
            ->setOneTimeKeyboard(true)
            ->setSelective(true)
            ->inline();
        }
    }
}