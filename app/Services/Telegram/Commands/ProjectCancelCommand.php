<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;
use App\Services\UserService;
use App\Services\CategoryService;
use App\Services\ProjectService;
use App\Services\SkillService;
use Telegram\Bot\Keyboard\Keyboard;

class ProjectCancelCommand
{
    protected $userService;
    protected $projectService;
    protected $skillService;

    public function __construct(UserService $userService, ProjectService $projectService, SkillService $skillService)
    {
        $this->userService = $userService;
        $this->projectService = $projectService;
        $this->skillService = $skillService;
    }

    public function handle($chat_id, $message_id, $query)
    {
        $user_id = $this->userService->findByChatId($chat_id)['id'];
        $project_id = intval(explode('_', $query)[2]);
        $project = $this->projectService->findOneBy(['id' => $project_id, 'user_id' => $user_id]);
        if (!$project) {
            MessageService::answerCallbackQuery([
                'callback_query_id' => $updates['callback_query']['id'],
                'text' => __('messages.employer-project-not-found'),
                'show_alert' => 1
            ]);
            return;
        }
        MessageService::editMessageWithKeyboard(
            $chat_id,
            $message_id,
            __('messages.employer-cancel-project-text', ['title' => $project->title]),
            Keyboard::make([
                'inline_keyboard' => [
                    [
                        ['text' => '✅ بله', 'callback_data' => 'accept_project_cancel_' . $project_id],
                        ['text' => '❌ خیر', 'callback_data' => 'deny_project_cancel_' . $project_id],
                    ],
                ]
            ])
        );

    }
}
