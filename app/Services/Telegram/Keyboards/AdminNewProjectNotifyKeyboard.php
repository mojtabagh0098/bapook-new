<?php

namespace App\Services\Telegram\Keyboards;

use Telegram\Bot\Keyboard\Keyboard;
use App\Models\Project;

class AdminNewProjectNotifyKeyboard
{
    public static function get(Project $project)
    {
        return Keyboard::make([
            'inline_keyboard' => [
                [
                    ['text' => 'تایید پروژه', 'callback_data' => 'admin_project_accept_' . $project['id']],
                    ['text' => 'رد کردن پروژه', 'callback_data' => 'admin_project_reject_' . $project['id']],
                ]
            ]
        ]);
    }
}
