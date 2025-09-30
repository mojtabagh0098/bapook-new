<?php

namespace App\Services\Telegram\Keyboards;

use Telegram\Bot\Keyboard\Keyboard;

class EmployerMenuKeyboard
{
    public static function get()
    {
        return Keyboard::make()
            ->setResizeKeyboard(true)
            ->setOneTimeKeyboard(true)
            ->setSelective(true)
            ->inline()
            ->row([
                Keyboard::inlineButton(['text' => '🗂 - پروژه های من', 'callback_data' => 'employer_projects']),
                Keyboard::inlineButton(['text' => '📇 - ثبت پروژه', 'callback_data' => 'add_project']),
            ])->row([
                Keyboard::inlineButton(['text' => '🏠 - منوی اصلی', 'callback_data' => 'menu']),
            ]);
    }
}
