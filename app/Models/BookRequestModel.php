<?php

namespace App\Models;

use CodeIgniter\Model;

class BookRequestModel extends Model
{
    protected $table            = 'book_requests';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;

    protected $allowedFields    = [
        'user_id',
        'book_title',
        'author',
        'description',
        'status',
        'rejection_reason',
    ];

    protected $validationRules = [
        'book_title'               => 'required|alpha_space|min_length[2]|max_length[100]',
        'author'                   => 'required|alpha_space|min_length[2]|max_length[100]',
        'description'              => 'required|alpha_space|min_length[2]|max_length[200]',
        'status'                   => 'required|in_list[pending,accept,reject]',
        'rejection_reason'         => 'required|alpha_space|min_length[2]|max_length[100]',
    ];

    protected $useTimestamps    = false;
}
