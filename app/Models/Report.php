<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'ticket_code',
        'topic_id',
        'opd_id',
        'tanggal_kejadian',
        'uraian_kejadian',
        'jumlah_rupiah',
        'lainnya_barang',
        'pelapor_nama',
        'pelapor_alamat',
        'pelapor_phone',
        'pelapor_email',
        'is_agreed',
        'status',
        'current_stage',
        'admin_decision_by',
        'admin_decision_at',
        'admin_note',
        'inspektur_decision_by',
        'inspektur_decision_at',
        'inspektur_note',
        'ip_address',
    ];

    protected $casts = [
        'incident_date' => 'date',
        'amount_rupiah' => 'decimal:2',
        'verified_at' => 'datetime',
        'inspected_at' => 'datetime',
    ];

    public function topic()
    {
        return $this->belongsTo(ReportTopic::class, 'topic_id');
    }

    public function opd()
    {
        return $this->belongsTo(Opd::class, 'opd_id');
    }

    public function parties()
    {
        return $this->hasMany(ReportParty::class);
    }

    public function attachments()
    {
        return $this->hasMany(ReportAttachment::class);
    }

    public function histories()
    {
        return $this->hasMany(ReportHistory::class)->orderBy('created_at', 'desc');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function inspector()
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }

    public static function generateTicketCode(): string
    {
        do {
            $code = 'WBS-' . date('Y') . '-' . strtoupper(substr(md5(uniqid((string) mt_rand(), true)), 0, 8));
        } while (self::where('ticket_code', $code)->exists());

        return $code;
    }
}
