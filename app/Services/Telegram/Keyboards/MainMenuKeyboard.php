<?php

namespace App\Services\Telegram\Keyboards;

use Telegram\Bot\Keyboard\Keyboard;

class MainMenuKeyboard
{
    public static function get()
    {
        return Keyboard::make()
            ->setResizeKeyboard(true)
            ->setOneTimeKeyboard(true)
            ->setSelective(true)
            ->inline()
            ->row([
                Keyboard::inlineButton(['text' => '👔 - کارفرما', 'callback_data' => 'signup_as_employer']),
                Keyboard::inlineButton(['text' => '💼 - فریلنسر', 'callback_data' => 'signup_as_freelancer']),
            ])
            ->row([
                Keyboard::inlineButton(['text' => '📒 - قوانین', 'callback_data' => 'prices']),
            ])->row([
                Keyboard::inlineButton(['text' => '☎️ - پشتیبانی', 'callback_data' => 'my_orders']),
            ]);
    }
}
