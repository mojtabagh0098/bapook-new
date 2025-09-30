<?php

namespace App\Services\Telegram\Keyboards;

use Telegram\Bot\Keyboard\Keyboard;

class FreelancerCategoryKeyboard
{

    public static function get(array $categories = [])
    {
        $inline_keyboard = [];
        if (count($categories) > 0) {
            $chunkedArray = array_chunk($categories, 2); // Split the array into chunks of size 3

            $inline_keyboard = array_map(function ($chunk) {
                return array_map(function ($value) {
                    return Keyboard::inlineButton(['text' => $value['title'], 'callback_data' => 'freelancer_category_' . $value['id']]);
                }, $chunk);
            }, $chunkedArray);
        }
        
        return Keyboard::make([
            'inline_keyboard' => $inline_keyboard
        ])
        ->setResizeKeyboard(true)
        ->setOneTimeKeyboard(true)
        ->setSelective(true)
        ->inline();
    }
}