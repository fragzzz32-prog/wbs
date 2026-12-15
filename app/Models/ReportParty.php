<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportParty extends Model
{
    protected $fillable = ['report_id', 'nama_terlapor', 'nip', 'jabatan', 'unit_kerja'];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
