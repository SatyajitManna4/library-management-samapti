<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'username',
        'user_email',
        'password',
        'user_role',
    ];

    protected $validationRules = [
        'id'         => 'permit_empty|is_natural_no_zero',
        'username'   => 'required|alpha_space|min_length[2]|max_length[100]',
        'user_email' => 'required|valid_email|max_length[150]|is_unique[users.user_email,id,{id}]',
        'password'   => 'required|min_length[8]|max_length[255]',
        'user_role'  => 'required|in_list[reader,librarian]',
    ];

    protected $useTimestamps = false;
}
