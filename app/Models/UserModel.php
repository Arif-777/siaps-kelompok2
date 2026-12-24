<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'app_users';
    protected $primaryKey       = 'user_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'full_name',
        'email',
        'password_hash',
        'role',
        'is_active',
    ];
    protected $useTimestamps = false;
}
