<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;
use App\Services\UserService;

class EmployerSignupCommand
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function handle($chat_id, $message_id)
    {
        if ($this->userService->updateOrCreate($chat_id, ['role' => 'employer'])) {

            MessageService::editMessageWithKeyboard($chat_id, $message_id, __('messages.main-menu-employer'), KeyboardService::employerMenu(), 'HTML');
            $this->userService->saveStep($chat_id, 'employer_start');
        }
    }
}
