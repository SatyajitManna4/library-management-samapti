<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $createdField     ='created_at';


    protected $allowedFields    = [
        'username',
        'user_email',
        'password',
        'user_role',
    ];
    
    protected $validationRules = [
        'username'                    => 'required|alpha_space|min_length[2]|max_length[100]',
        'email'                       => 'required|valid_email|max_length[150]',
        'author'                      => 'required|alpha_space|min_length[2]|max_length[100]',
        'password'                    => 'required|min_length[8]|max_length[12]',
        'user_role'                   => 'required|in_list[reader,libraian]',
    ];

    protected $useTimestamps    = false;
}
