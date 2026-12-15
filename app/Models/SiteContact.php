<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteContact extends Model
{
    protected $fillable = ['opd_name', 'address', 'email', 'phone', 'operational_hours'];
}
