<?php

namespace App\Services\Telegram\Keyboards;

use Telegram\Bot\Keyboard\Keyboard;

class FreelancerMenuKeyboard
{
    public static function get($isVerified = false)
    {
        $keyboard = Keyboard::make()
            ->setResizeKeyboard(true)
            ->setOneTimeKeyboard(true)
            ->setSelective(true)
            ->inline()
            ->row([
                Keyboard::inlineButton(['text' => '🗂️ - پروژه ها', 'callback_data' => 'freelancer_projects']),
                Keyboard::inlineButton(['text' => '💼 - نمونه کارهای من', 'callback_data' => 'freelancer_portfolios']),
            ]);

        if (!$isVerified) {
            $keyboard->row([
                Keyboard::inlineButton(['text' => '✅ - وریفای حساب کاربری', 'callback_data' => 'verify']),
            ]);
        }

        $keyboard->row([
            Keyboard::inlineButton(['text' => '👤 - پروفایل من', 'callback_data' => 'freelancer_profile']),
            Keyboard::inlineButton(['text' => '⚡️ - مهارت های من', 'callback_data' => 'edit_skills_user']),
        ]);

        return $keyboard;
    }
}
