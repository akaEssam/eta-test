<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationCustom extends Model
{
    protected $table = 'notification_custom';
    protected $fillable = ['user_id', 'title', 'content', 'message_id', 'is_read', 'url', 'type'];
}
