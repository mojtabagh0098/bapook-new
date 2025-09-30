<?php

namespace App\Services\Telegram\Keyboards;

use Telegram\Bot\Keyboard\Keyboard;
use App\Models\Project;

class EmployerProjectSubmitedKeyboard
{
    public static function get(Project $project)
    {
        return Keyboard::make()
            ->setResizeKeyboard(true)
            ->setOneTimeKeyboard(true)
            ->setSelective(true)
            ->inline()
            ->row([
                Keyboard::inlineButton(['text' => '❌ حذف کردن', 'callback_data' => 'project_cancel_' . $project['id']]),
            ]);
    }
}
