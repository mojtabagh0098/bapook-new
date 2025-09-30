<?php

namespace App\Services\Telegram;

use Telegram\Bot\Laravel\Facades\Telegram;

class MessageService
{
    /**
     * Send a message to a specific chat
     *
     * @param int|string $chat_id
     * @param string $text
     * @param array $options
     * @param string|null $mode
     * @return mixed
     */
    public static function sendMessage($chat_id, string $text, array $options = [], ?string $mode = 'HTML')
    {
        return Telegram::sendMessage(array_merge([
            'chat_id' => $chat_id,
            'text' => $text,
            'parse_mode' => $mode,
        ], $options));
    }

    /**
     * Edit an existing message
     *
     * @param int|string $chat_id
     * @param int $message_id
     * @param string $text
     * @param array $options
     * @param string|null $mode
     * @return mixed
     */
    public static function editMessage($chat_id, int $message_id, string $text, array $options = [], ?string $mode = 'HTML')
    {
        return Telegram::editMessageText(array_merge([
            'chat_id' => $chat_id,
            'message_id' => $message_id,
            'text' => $text,
            'parse_mode' => $mode,
        ], $options));
    }

    /**
     * Delete a message from chat
     *
     * @param int|string $chat_id
     * @param int $message_id
     * @return mixed
     */
    public static function deleteMessage($chat_id, int $message_id)
    {
        return Telegram::deleteMessage([
            'chat_id' => $chat_id,
            'message_id' => $message_id,
        ]);
    }

    /**
     * Send a message with a custom keyboard
     *
     * @param int|string $chat_id
     * @param string $text
     * @param mixed $keyboard
     * @param string|null $mode
     * @param array $options
     * @return mixed
     */
    public static function sendMessageWithKeyboard($chat_id, string $text, $keyboard, ?string $mode = 'HTML', array $options = [])
    {
        return self::sendMessage($chat_id, $text, array_merge([
            'reply_markup' => $keyboard,
        ], $options), $mode);
    }

    /**
     * Edit a message with a custom keyboard
     *
     * @param int|string $chat_id
     * @param int $message_id
     * @param string $text
     * @param mixed $keyboard
     * @param string|null $mode
     * @param array $options
     * @return mixed
     */
    public static function editMessageWithKeyboard($chat_id, int $message_id, string $text, $keyboard, ?string $mode = 'HTML', array $options = [])
    {
        return self::editMessage($chat_id, $message_id, $text, array_merge([
            'reply_markup' => $keyboard,
        ], $options), $mode);
    }

    /**
     * Answer a callback query
     *
     * @param int $callback_query_id
     * @param string $text
     * @param bool $show_alert
     * @return mixed
     */
    public static function answerCallbackQuery(int $callback_query_id, string $text, bool $show_alert = false)
    {
        return Telegram::answerCallbackQuery([
            'callback_query_id' => $callback_query_id,
            'text' => $text,
            'show_alert' => $show_alert
        ]);
    }
}
