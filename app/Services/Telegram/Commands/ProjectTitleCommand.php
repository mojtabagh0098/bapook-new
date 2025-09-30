<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;
use App\Services\UserService;
use App\Services\ProjectService;

class ProjectTitleCommand
{
    protected $userService;
    protected $projectService;

    public function __construct(UserService $userService, ProjectService $projectService)
    {
        $this->userService = $userService;
        $this->projectService = $projectService;
    }

    public function handle($chat_id, $message_id, $query)
    {
        $user_id = $this->userService->findByChatId($chat_id)['id'];
        $project = $this->projectService->findOneBy(['user_id' => $user_id, 'status' => 'draft']);
        $this->projectService->update($project, [
            'title' => $query,
        ]);
        $this->userService->saveStep($chat_id, 'employer_add_project_description');
        MessageService::sendMessage(
            $chat_id,
            __('messages.employer-add-project-description')
        );
    }
}
