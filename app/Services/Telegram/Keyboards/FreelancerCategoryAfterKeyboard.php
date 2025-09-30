<?php

namespace App\Services\Telegram\Keyboards;

use Telegram\Bot\Keyboard\Keyboard;

class FreelancerCategoryAfterKeyboard
{

    public static function get()
    {
        return Keyboard::make([
            'inline_keyboard' => [
                [
                    ['text' => '➕ - ثبت مهارت', 'callback_data' => 'edit_skills_user'],
                    ['text' => '🏠 - منوی اصلی', 'callback_data' => 'menu'],
                ]
            ]
        ])
        ->setResizeKeyboard(true)
        ->setOneTimeKeyboard(true)
        ->setSelective(true)
        ->inline();
    }
}
