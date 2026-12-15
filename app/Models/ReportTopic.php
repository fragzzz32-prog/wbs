<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportTopic extends Model
{
    protected $fillable = ['nama_topik', 'deskripsi', 'is_active'];

    public function getNameAttribute(): string
    {
        return $this->nama_topik ?? '';
    }

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function reports()
    {
        return $this->hasMany(Report::class, 'topic_id');
    }
}
