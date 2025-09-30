<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;
use App\Services\UserService;
use App\Services\CategoryService;

class FreelancerSignupCommand
{
    protected $userService;
    protected $categoryService;

    public function __construct(UserService $userService, CategoryService $categoryService)
    {
        $this->userService = $userService;
        $this->categoryService = $categoryService;
    }

    public function handle($chat_id, $message_id)
    {
        if ($this->userService->updateOrCreate($chat_id, ['role' => 'freelancer'])) {
            $categories = $this->categoryService->all();

            MessageService::editMessageWithKeyboard($chat_id, $message_id, __('messages.freelancer-select-category'), KeyboardService::freelancerCategory($categories), 'HTML');
            $this->userService->saveStep($chat_id, 'freelancer_select_category');
        }
    }
}
