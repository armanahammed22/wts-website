<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';

    public function getAddresses(int $userId): array
    {
        return $this->db->fetchAll(
            'SELECT * FROM user_addresses WHERE user_id = ? ORDER BY is_default DESC',
            [$userId]
        );
    }
}
