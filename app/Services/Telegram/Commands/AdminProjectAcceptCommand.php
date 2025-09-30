<?php

namespace App\Services\Telegram\Commands;

use App\Services\Telegram\MessageService;
use App\Services\Telegram\KeyboardService;
use App\Services\UserService;
use App\Services\CategoryService;
use App\Services\ProjectService;
use App\Services\SkillService;
use Telegram\Bot\Keyboard\Keyboard;

class AdminProjectAcceptCommand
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
        $project = $this->projectService->findOneBy(['user_id' => $user_id, 'status' => 'pending']);
        MessageService::sendMessageWithKeyboard(
                env('TELEGRAM_ADMIN_BOT'),
                "user_id is $user_id",
                KeyboardService::adminNewProjectNotify($project),
                'HTML'
            );
        // if ($project->update(['status' => 'approved'])) {

        //     MessageService::editMessageWithKeyboard(
        //         $chat_id,
        //         $message_id,
        //         __('employer-project-accepted-by-admin', ['title' => $project->title, 'price_max' => number_format($project->price_max), 'price_min' => number_format($project->price_min), 'description' => $project->description, 'skills' => $skills]),
        //         Keyboard::make([]),
        //         'HTML'
        //     );

        //     MessageService::sendMessageWithKeyboard(
        //         env('TELEGRAM_ADMIN_BOT'),
        //         __('messages.admin-message-new-project', ['title' => $project->title, 'price_max' => number_format($project->price_max), 'price_min' => number_format($project->price_min), 'description' => $project->description, 'skills' => $skills]),
        //         KeyboardService::adminNewProjectNotify($project),
        //         'HTML'
        //     );
        //     $project->update(['status' => 'pending']);

        //     // $client = new Client();
        //     // $client->get('http://payammatni.com/webservice/url/send.php?format=json&method=SendSMS&from=920777&to=09364738271&text=پروژه جدید&type=0&username=mojtabagh&password=' . md5('@Mbtj.0098'));
        // } else {
        //     MessageService::answerCallbackQuery([
        //         'callback_query_id' => $updates['callback_query']['id'],
        //         'text' => __('messages.employer-project-add-at-least-one-skill-error'),
        //         'show_alert' => 1
        //     ]);
        // }


        $this->userService->saveStep($chat_id, 'project_skill_select_');

    }
}
