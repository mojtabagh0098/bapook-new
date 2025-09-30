<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;
use App\Services\UserService;

class MenuCommand
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function handle($chat_id, $message_id)
    {
        if ($this->userService->hasRole($chat_id, 'employer')) {
            MessageService::editMessageWithKeyboard($chat_id, $message_id, __('messages.main-menu-employer'), KeyboardService::employerMenu());
        } 
        elseif ($this->userService->hasRole($chat_id, 'freelancer')) {
            $isVerified = $this->userService->findByChatId($chat_id)->phone ? true : false;
            MessageService::editMessageWithKeyboard($chat_id, $message_id, __('messages.main-menu-freelancer'), KeyboardService::freelancerMenu($isVerified));
        }
    }
}
