<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MessageTemplate extends Model
{
    protected $fillable = ['status_key', 'email_subject', 'email_body', 'status_display_message'];
}
