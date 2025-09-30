<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;
use App\Services\UserService;
use App\Services\CategoryService;
use App\Services\ProjectService;
use App\Services\SkillService;

class ProjectSkillSelectCommand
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
        $project = $this->projectService->findOneBy(['user_id' => $user_id, 'status' => 'draft']);
        $category_id = $project['category_id'];

        $skills = $this->skillService->getByCategoryId($category_id);
        $parts = explode('_', $query);

        if ( count($parts) > 3 ) {
            $skill_id = intval(explode('_', $query)[3]);
            $startIndex = intval(explode('_', $query)[5]);

            $project->skills()->toggle($skill_id);

            $project = $project->refresh();
            $selected_skills = $project->skills->toArray();

 
            // if (!$project) {
            //     $project = [
            //         'user_id' => $user_id,
            //         'category_id' => $category_id,
            //         'status' => 'draft',
            //     ];
            //     $project = $this->projectService->create($project);
            // } else {
            //     /**
            //      * Remove all previosly skills from the project and set the new category
            //      *
            //      * @var Project $project
            //      * @return void
            //      */
            //     // $this->projectService->resetSkillsAndSetCategory($project, $category_id);
            // }
            MessageService::editMessageWithKeyboard(
                $chat_id,
                $message_id,
                __('messages.employer-project-add-skills'),
                KeyboardService::employerProjectSkill($project, $skills, $selected_skills)
            );
        }
        else {
            MessageService::sendMessageWithKeyboard(
                $chat_id,
                __('messages.employer-project-add-skills'),
                KeyboardService::employerProjectSkill($project, $skills, [])
            );
        }

        $this->userService->saveStep($chat_id, 'project_skill_select_');

    }
}
