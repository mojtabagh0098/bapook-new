<?php

namespace App\Services\Telegram;

use App\Services\Telegram\Keyboards\MainMenuKeyboard;
use App\Services\Telegram\Keyboards\EmployerMenuKeyboard;
use App\Services\Telegram\Keyboards\FreelancerMenuKeyboard;
use App\Services\Telegram\Keyboards\FreelancerCategoryKeyboard;
use App\Services\Telegram\Keyboards\FreelancerProjectItemKeyboard;
use App\Services\Telegram\Keyboards\RequestContactKeyboard;
use App\Services\Telegram\Keyboards\FreelancerCategoryAfterKeyboard;
use App\Services\Telegram\Keyboards\EmployerProjectCategoryKeyboard;
use App\Services\Telegram\Keyboards\EmployerProjectSkillKeyboard;
use App\Services\Telegram\Keyboards\EmployerProjectSubmitedKeyboard;
use App\Services\Telegram\Keyboards\AdminNewProjectNotifyKeyboard;

class KeyboardService
{
    public static function mainMenu()
    {
        return MainMenuKeyboard::get();
    }

    public static function employerMenu()
    {
        return EmployerMenuKeyboard::get();
    }

    public static function freelancerMenu($isVerified = false)
    {
        return FreelancerMenuKeyboard::get($isVerified);
    }

    public static function freelancerCategory(array $categories = [])
    {
        return FreelancerCategoryKeyboard::get($categories);
    }
    public static function freelancerCategoryAfter()
    {
        return FreelancerCategoryKeyboard::get();
    }
    public static function freelancerProjectItem()
    {
        return FreelancerProjectItemKeyboard::get();
    }
    public static function requestContact()
    {
        return RequestContactKeyboard::get();
    }
    public static function employerProjectCategory(array $categories = [])
    {
        return EmployerProjectCategoryKeyboard::get($categories);
    }
    public static function employerProjectSkill($project, array $skills = [], array $selected_skills = [])
    {
        return EmployerProjectSkillKeyboard::get($project, $skills, $selected_skills);
    }
    public static function employerProjectSubmited($project)
    {
        return EmployerProjectSubmitedKeyboard::get($project);
    }
    public static function adminNewProjectNotify($project)
    {
        return AdminNewProjectNotifyKeyboard::get($project);
    }
}
