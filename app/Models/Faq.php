<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $fillable = ['pertanyaan', 'jawaban', 'urutan', 'is_active'];

    public function getQuestionAttribute(): string
    {
        return $this->pertanyaan ?? '';
    }

    public function getAnswerAttribute(): string
    {
        return $this->jawaban ?? '';
    }

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
