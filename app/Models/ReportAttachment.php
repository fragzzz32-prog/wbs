<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportAttachment extends Model
{
    protected $fillable = ['report_id', 'nama_dokumen', 'file_path', 'file_extension', 'file_size_kb'];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
