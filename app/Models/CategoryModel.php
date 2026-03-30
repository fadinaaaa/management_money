<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['name', 'type', 'user_id'];
    
    // Timestamps dihandle otomatis oleh MySQL
    protected $useTimestamps = false;
} 