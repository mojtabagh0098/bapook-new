<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;
use App\Services\UserService;
use App\Services\ProjectService;
use App\Services\SkillService;

class ProjectPriceMaxCommand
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
        $price_min = $project['price_min'];
        $category_id = $project['category_id'];
        if (intval($query)) {
            if (intval($query) >= intval($price_min)) {
                $this->projectService->update($project, ['price_max' => intval($query)]);
                $this->userService->saveStep($chat_id, 'project_skill_select');
                $skills = $this->skillService->getByCategoryId($category_id);
                MessageService::SendMessageWithKeyboard(
                    $chat_id,
                    __('messages.employer-project-add-skills'),
                    KeyboardService::employerProjectSkill($skills)
                );
            } else {
                $this->userService->saveStep($chat_id, 'employer_add_project_price_max');
                MessageService::SendMessage(
                    $chat_id,
                    __('messages.employer-project-add-price-max-range-error')
                );
            }
        } else {
            $this->userService->saveStep($chat_id, 'employer_add_project_price_max');
            MessageService::SendMessage(
                $chat_id,
                __('messages.employer-project-step-price-error')
            );
        }
        $user_id = $this->userService->findByChatId($chat_id)['id'];
        $project = $this->projectService->findOneBy(['user_id' => $user_id, 'status' => 'draft']);
        if (intval($query)) {
            $this->projectService->update($project, [
                'price_min' => intval($query)
            ]);
            $this->userService->saveStep($chat_id, 'employer_add_project_price_max');
            MessageService::sendMessage(
                $chat_id,
                __('messages.employer-project-add-price-max')
            );
        } else {
            $this->userService->saveStep($chat_id, 'employer_add_project_price_min');
            MessageService::sendMessage(
                $chat_id,
                __('messages.employee-project-step-price-error')
            );
        }
    }
}

