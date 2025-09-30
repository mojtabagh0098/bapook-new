<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;
use App\Services\UserService;
use App\Services\CategoryService;
use App\Services\ProjectService;
use App\Services\SkillService;
use Telegram\Bot\Keyboard\Keyboard;

class ProjectCancelAcceptCommand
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
        $project_id = intval(explode('_', $query)[3]);
        $project = $this->projectService->findOneBy(['id' => $project_id, 'user_id' => $user_id]);
        if ($project->delete($project_id)) {
            MessageService::deleteMessage($chat_id, $message_id);
            MessageService::sendMessage(
                $chat_id,
                __('messages.employer-project-removed-successfully'),
                [],
                'HTML'
            );
        }
    }
}
