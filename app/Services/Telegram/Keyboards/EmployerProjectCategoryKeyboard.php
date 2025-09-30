<?php

namespace App\Services\Telegram\Keyboards;

use Telegram\Bot\Keyboard\Keyboard;

class EmployerProjectCategoryKeyboard
{
    /**
     * Generates an inline keyboard for selecting project categories.
     *
     * @param array $categories An array of categories to display in the keyboard.
     * @return \Telegram\Bot\Keyboard\Keyboard The generated inline keyboard.
     */
    public static function get(array $categories = [])
    {
        $inline_keyboard = [];

        if (count($categories) > 0) {
            $chunkedArray = array_chunk($categories, 3); // Split the array into chunks of size 3

            $inline_keyboard = array_map(function ($chunk) {
                return array_map(function ($value) {
                    return ['text' => $value['title'], 'callback_data' => 'project_category_select_' . $value['id']];
                }, $chunk);
            }, $chunkedArray);
        }
        $inline_keyboard[] = [['text' => '🔙 - برگشت', 'callback_data' => 'menu']];

        return Keyboard::make([
            'inline_keyboard' => $inline_keyboard
        ])
        ->setResizeKeyboard(true)
        ->setOneTimeKeyboard(true)
        ->setSelective(true)
        ->inline();
    }
}
