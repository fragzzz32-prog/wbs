<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportHistory extends Model
{
    public $timestamps = false;

    protected $fillable = ['report_id', 'actor_id', 'actor_role', 'status', 'stage', 'catatan', 'created_at'];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
