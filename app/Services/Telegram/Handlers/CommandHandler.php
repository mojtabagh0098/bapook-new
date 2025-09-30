<?php

namespace App\Services\Telegram\Handlers;

use App\Services\Telegram\MessageService;
use Telegram\Bot\Keyboard\Keyboard;
use App\Services\UserService;

class CommandHandler
{
    /**
     * پردازش درخواست‌های تلگرام
     *
     * @param array $updates
     * @return void
     */
    public static function handle(array $updates)
    {
        $chat_id = $updates['message']['chat']['id'] ?? $updates['callback_query']['message']['chat']['id'] ?? null;
        $message = $updates['message']['text'] ?? $updates['callback_query']['data'] ?? null;
        $message_id = $updates['callback_query']['message']['message_id'] ?? null;
        $step = UserService::getStep($chat_id);

        if (!$chat_id || !$message) {
            return;
        }

        $query = $updates['callback_query']['data'] ?? null;

        switch ($message) {
            case '/start':
                self::executeCommand('StartCommand', $chat_id);
                break;
            case 'menu':
                self::executeCommand('MenuCommand', $chat_id, $message_id);
                break;
            case 'back_to_menu':
                self::executeCommand('MenuCommand', $chat_id, $message_id);
                break;
            case 'back_to_menu_from_request_contact':
                self::executeCommand('MenuCommand', $chat_id, $message_id);
                break;
            case 'signup_as_freelancer':
                self::executeCommand('FreelancerSignupCommand', $chat_id, $message_id);
                break;
            case str_starts_with($query, 'freelancer_category_'):
                self::executeCommand('FreelancerCategoryCommand', $chat_id, $message_id, $query);
                break;
            case 'signup_as_employer':
                self::executeCommand('EmployerSignupCommand', $chat_id, $message_id);
                break;
            case 'verify':
                self::executeCommand('VerifyCommand', $chat_id);
                break;
            case 'add_project':
                self::executeCommand('AddProjectCommand', $chat_id, $message_id);
                break;

            case str_starts_with($message, 'project_category_'):
                self::executeCommand('ProjectCategoryCommand', $chat_id, $message_id, $message);
                break;
            case str_starts_with($message, 'project_skill_select_'):
                self::executeCommand('ProjectSkillSelectCommand', $chat_id, $message_id, $query);
                break;
            // case 'submit_project_final':
            //     self::executeCommand('ProjectSkillSelectCommand', $chat_id, $message_id, $query);
            //     break;
            case 'submit_project_final':
                self::executeCommand('ProjectSubmitCommand', $chat_id, $message_id);
                break;
            case str_starts_with($message, 'project_cancel_'):
                self::executeCommand('ProjectCancelCommand', $chat_id, $message_id, $message);
                break;
            case str_starts_with($message, 'accept_project_cancel_'):
                self::executeCommand('ProjectCancelAcceptCommand', $chat_id, $message_id, $message);
                break;
            case str_starts_with($message, 'deny_project_cancel_'):
                self::executeCommand('ProjectCancelDenyCommand', $chat_id, $message_id, $message);
                break;
            case str_starts_with($message, 'admin_project_accept_'):
                self::executeCommand('AdminProjectAcceptCommand', $chat_id, $message_id, $message);
                break;

            case str_starts_with($message, 'admin_project_reject_'):
                self::executeCommand('AdminProjectRejectCommand', $chat_id, $message_id, $message);
                break;
            // case str_starts_with($query, 'project_skill_select_'):
            //     self::executeCommand('ProjectSkillSelectCommand', $chat_id, $message_id, $query);
            //     break;
            default:
                // Check if the message is not a command
                switch ($step) {
                    case 'employer_add_project_title':
                        self::executeCommand('ProjectTitleCommand', $chat_id, $message_id, $message);
                        return;
                        break;
                    case 'employer_add_project_description':
                        self::executeCommand('ProjectDescriptionCommand', $chat_id, $message_id, $message);
                        return;
                        break;
                    case 'employer_add_project_price_min':
                        self::executeCommand('ProjectPriceMinCommand', $chat_id, $message_id, $message);
                        return;
                        break;
                    case 'employer_add_project_price_max':
                        self::executeCommand('ProjectPriceMaxCommand', $chat_id, $message_id, $message);
                        return;
                        break;
                    case 'project_skill_select':
                        self::executeCommand('ProjectSkillSelectCommand', $chat_id, $message_id, $query);
                        break;

                    default:
                        MessageService::sendMessage($chat_id, $step);
                        break;
                }
                // MessageService::sendMessage($chat_id, $step);
        }
    }

    /**
     * اجرای یک دستور
     *
     * @param string $command
     * @param int|string $chat_id
     * @param int|null $message_id
     * @return void
     */
    private static function executeCommand(string $command, $chat_id, $message_id = null, $query = null)
    {
        $className = "App\\Services\\Telegram\\Commands\\{$command}";

        if (class_exists($className)) {
            // (new $className)->handle($chat_id, $message_id, $query);
            $instance = app()->make($className);
            $instance->handle($chat_id, $message_id, $query);
        } else {
            MessageService::sendMessage($chat_id, $className);
        }
    }
}
