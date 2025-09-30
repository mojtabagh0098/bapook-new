<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;
use App\Services\UserService;
use App\Services\CategoryService;
use App\Services\ProjectService;
use App\Services\SkillService;
use Telegram\Bot\Keyboard\Keyboard;

class ProjectCancelDenyCommand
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
        $project = $this->projectService->get($project_id);
        $skills = collect($project->skills->toArray())->implode(function (array $item, int $key) {
            return '#' . str_replace(" ", "_", $item['title']);
        }, ' ');
        if ($project) {
            MessageService::editMessageWithKeyboard(
                $chat_id,
                $message_id,
                __('messages.employee-message-new-project', ['title' => $project->title, 'price_max' => number_format($project->price_max), 'price_min' => number_format($project->price_min), 'description' => $project->description, 'skills' => $skills]),
                KeyboardService::employerProjectSubmited($project),
                'HTML'
            );
        }
    }
}
