<?php

namespace App\Services\Telegram\Keyboards;

use Telegram\Bot\Keyboard\Keyboard;
use App\Models\Project;

class EmployerProjectSkillKeyboard
{
    /**
     * Generates an inline keyboard for selecting project skills.
     *
     * @param int $category_id An id of category to display in the keyboard.
     * @return \Telegram\Bot\Keyboard\Keyboard The generated inline keyboard.
     */
    public static function get(Project $project, array $skills, array $selected_skills, int $offset = 0)
    {
        $inline_keyboard = [];
        $finalSkills = array_slice($skills, ($offset - 1) * 12, 12);
        $chunkedArray = array_chunk($finalSkills, 3);
        $inline_keyboard = array_map(function ($chunk) use ($selected_skills, $offset) {
            return array_map(function ($value) use ($selected_skills, $offset) {
                if (in_array($value['id'], array_column($selected_skills, 'id'))) {
                    return ['text' => $value['title'] . ' ✅', 'callback_data' => 'project_skill_select_' . $value['id'] . '_page_' . $offset];
                } else {
                    return ['text' => $value['title'], 'callback_data' => 'project_skill_select_' . $value['id'] . '_page_' . $offset];
                }

            }, $chunk);
        }, $chunkedArray);

        // $inline_keyboard = array_map(function ($chunk) {
        //     return array_map(function ($value) {
        //         return ['text' => $value['title'], 'callback_data' => 'project_skill_select_' . $value['id'] . '_page_1'];
        //     }, $chunk);
        // }, $chunkedArray);
        $additional_buttons = [['text' => 'ثبت پروژه ✅', 'callback_data' => 'submit_project_final']];
        if (count($skills) > 12) {
            $additional_buttons[] = ['text' => 'بعدی ⬅️', 'callback_data' => 'project_skill_page_'. $offset+1];
        }
        $inline_keyboard[] = $additional_buttons;

        return Keyboard::make([
            'inline_keyboard' => $inline_keyboard
        ])
        ->setResizeKeyboard(true)
        ->setOneTimeKeyboard(true)
        ->setSelective(true)
        ->inline();
    }
}
