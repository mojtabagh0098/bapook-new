<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;
use App\Services\UserService;
use App\Services\ProjectService;

class ProjectPriceMinCommand
{
    protected $userService;
    protected $projectService;

    public function __construct(UserService $userService, ProjectService $projectService)
    {
        $this->userService = $userService;
        $this->projectService = $projectService;
    }
    /**
     * Handle the command to set the minimum price for a project.
     *
     * @param int $chat_id The chat ID of the user.
     * @param int $message_id The message ID of the previous message.
     * @param mixed $query The query data from the user.
     * @return void
     */
    public function handle($chat_id, $message_id, $query)
    {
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
