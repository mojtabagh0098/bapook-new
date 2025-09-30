<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;
use App\Services\CategoryService;
use App\Services\UserService;

class AddProjectCommand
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
        $categories = $this->categoryService->all();
        $keyboard = KeyboardService::employerProjectCategory($categories);
        MessageService::editMessageWithKeyboard($chat_id, $message_id, __('messages.employer-select-project-category'), $keyboard, 'HTML');
        $this->userService->saveStep($chat_id, 'employer_add_project_category');
    }
}
