<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OathCandidate extends Model
{
    protected $fillable = [
        'period_id',
        'sort_order',
        'user_id',
        'nim',
        'nik',
        'full_name',
        'gender',
        'birth_place',
        'birth_date',
        'father_name',
        'mother_name',
        'whatsapp_number',
        'admission_path',
        'admission_path_note',
        'religion',
        'agreed_rules',
        'agreed_at',
        'ppt_file_path',
        'is_speech_rep',
        'speech_notes',
        'is_oath_coordinator',
        'coordinator_notes',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'birth_date' => 'date',
        'agreed_rules' => 'boolean',
        'agreed_at' => 'datetime',
        'is_speech_rep' => 'boolean',
        'is_oath_coordinator' => 'boolean',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(OathPeriod::class, 'period_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        $raw = preg_replace('/[^0-9]/', '', (string) $this->whatsapp_number);
        if ($raw === '') {
            return null;
        }

        if (str_starts_with($raw, '0')) {
            $raw = '62'.substr($raw, 1);
        } elseif (! str_starts_with($raw, '62')) {
            $raw = '62'.$raw;
        }

        return 'https://wa.me/'.$raw;
    }
}
