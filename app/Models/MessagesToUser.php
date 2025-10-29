<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MessagesToUser extends Model
{
    protected $table = 'messages_to_users';
    protected $fillable = ['created_by', 'title', 'content'];
}
