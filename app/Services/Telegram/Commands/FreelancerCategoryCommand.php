<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;
use App\Services\UserService;
use App\Services\CategoryService;
use App\Services\ProjectService;

class FreelancerCategoryCommand
{
    protected $userService;
    protected $categoryService;
    protected $projectService;

    public function __construct(UserService $userService, CategoryService $categoryService, ProjectService $projectService)
    {
        $this->userService = $userService;
        $this->categoryService = $categoryService;
    }

    public function handle($chat_id, $message_id, $query)
    {
        $category_id = explode('_', $query)[2];
        $category = $this->categoryService->get($category_id);
        if ($this->userService->updateOrCreate($chat_id, ['category_id' => $category_id])) {
            MessageService::editMessageWithKeyboard(
                $chat_id,
                $message_id,
                __('messages.freelancer-category-selected', ['title' => $category['title']]),
                KeyboardService::freelancerCategoryAfter(),
                'HTML'
            );
            $this->userService->saveStep($chat_id, 'freelancer_waiting_for_new_projects');
            $projects = $this->projectService->findBy(['category_id' => $category->id, 'status' => 'published']);
            if ($projects) {
                foreach ($projects as $project) {
                    $skills = collect($project->skills->toArray())->implode(function (array $item, int $key) {
                        return '#' . str_replace(" ", "_", $item['title']);
                    }, ' ');
                    MessageService::sendMessageWithKeyboard(
                        $chat_id,
                        __('messages.freelancer-message-project-published', ['title' => $project['title'], 'price_min' => number_format($project['price_min']), 'price_max' => number_format($project['price_max']), 'description' => $project['description'], 'skills' => $skills]),
                        KeyboardService::freelancerProjectItem(),
                        'HTML'
                    );
                }
            }
        } else {
            $categories = $this->categoryService->all();
            MessageService::editMessageWithKeyboard(
                $chat_id,
                $message_id,
                __('messages.freelancer-category-not-selected'),
                KeyboardService::freelancerCategory($categories),
                'HTML'
            );
        }
    }
}
