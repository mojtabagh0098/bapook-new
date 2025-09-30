<?php

namespace App\Services;

use App\Models\User;
use App\Contracts\UserServiceInterface;

class UserService implements UserServiceInterface
{
    /**
     * یافتن کاربر بر اساس Chat ID
     *
     * @param int|string $chat_id
     * @return User|null
     */
    public function findByChatId($chat_id): ?User
    {
        return User::where('chat_id', $chat_id)->first();
    }

    /**
     * ذخیره یا به‌روزرسانی اطلاعات کاربر
     *
     * @param int|string $chat_id
     * @param array $data
     * @return User
     */
    public function updateOrCreate($chat_id, array $data): User
    {
        return User::updateOrCreate(
            ['chat_id' => $chat_id],
            $data
        );
    }

    /**
     * بررسی نقش کاربر
     *
     * @param int|string $chat_id
     * @param string $role
     * @return bool
     */
    public function hasRole($chat_id, string $role): bool
    {
        $user = $this->findByChatId($chat_id);
        return $user && $user->role === $role;
    }

    /**
     * Save Currently User Step
     *
     * @param int|string $chat_id
     * @param string $step
     * @return bool
     */
    public function saveStep($chat_id, string $step): bool
    {
        $user = User::where('chat_id', $chat_id)->first();
        if ($user) {
            $user->step = $step;
            $user->save();
        }
        return $user ? true : false;
    }

    /**
     * Get Currently User Step
     *
     * @param int|string $chat_id
     * @return string
     */
    public static function getStep($chat_id): string
    {
        return User::select('step')->where('chat_id', $chat_id)->first()->step ?? '';
    }
}
