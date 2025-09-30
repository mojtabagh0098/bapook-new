<?php

namespace App\Contracts;

interface UserServiceInterface
{
    public function findByChatId(string|int $chatId): mixed;
    public function updateOrCreate(string|int $chatId, array $data);
    public function hasRole(string|int $chat_id, string $role): bool;
    public function saveStep(string|int $chatId, string $step): bool;
}
