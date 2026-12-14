<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactMessageModel extends Model
{
    protected $table            = 'contact_messages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'is_read',
        'created_at',
    ];

    protected $useTimestamps = false;

    public function unreadCount(): int
    {
        return $this->where('is_read', 0)->countAllResults();
    }
}
