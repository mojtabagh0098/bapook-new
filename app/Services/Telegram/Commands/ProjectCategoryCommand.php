<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;
use App\Services\UserService;
use App\Services\CategoryService;
use App\Services\ProjectService;

class ProjectCategoryCommand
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
        $category_id = explode('_', $query)[3];
        $user_id = $this->userService->findByChatId($chat_id)['id'];
        $project = $this->projectService->findOneBy(['user_id' => $user_id, 'status' => 'draft']);
        if (!$project) {
            $project = [
                'user_id' => $user_id,
                'category_id' => $category_id,
                'status' => 'draft',
            ];
            $project = $this->projectService->create($project);
        } else {
            /**
             * Remove all previosly skills from the project and set the new category
             *
             * @var Project $project
             * @return void
             */
            $this->projectService->resetSkillsAndSetCategory($project, $category_id);
        }
        $this->userService->saveStep($chat_id, 'employer_add_project_title');
        MessageService::sendMessage(
            $chat_id,
            __('messages.employer-add-project-title')
        );
    }
}
