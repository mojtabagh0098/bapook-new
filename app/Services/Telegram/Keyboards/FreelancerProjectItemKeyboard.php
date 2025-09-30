<?php

namespace App\Services\Telegram\Keyboards;

use Telegram\Bot\Keyboard\Keyboard;

class FreelancerProjectItemKeyboard
{

    public static function get()
    {
        return Keyboard::make([
            'inline_keyboard' => [
                [
                    ['text' => 'ارسال پیشنهاد', 'callback_data' => 'project_bid_freelancer_' . $project['id'] . '_' . $user_id],
                    ['text' => 'پروفایل کارفرما', 'callback_data' => 'view_employer_profile_' . $project['user_id']],
                    ['text' => 'گزارش', 'callback_data' => 'project_report_freelancer_' . $project['id'] . '_' . $user_id],
                ]
            ]
        ])
        ->setResizeKeyboard(true)
        ->setOneTimeKeyboard(true)
        ->setSelective(true)
        ->inline();
    }
}
