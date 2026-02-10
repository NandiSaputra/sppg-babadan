<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RecipientPhase extends Model
{
    use HasFactory;
    
    protected $touches = ['recipient'];

    protected $table = 'recipient_phases';

    protected $fillable = [
        'recipient_id',
        'phase_number',
        'target_siswa',
        'target_guru',
        'target_tendik',
        'target_lainnya',
        'realisasi_siswa',
        'realisasi_guru',
        'realisasi_tendik',
        'realisasi_lainnya',
    ];

    protected $casts = [
        'phase_number' => 'integer',
        'target_siswa' => 'integer',
        'target_guru' => 'integer',
        'target_tendik' => 'integer',
        'target_lainnya' => 'integer',
        'realisasi_siswa' => 'integer',
        'realisasi_guru' => 'integer',
        'realisasi_tendik' => 'integer',
        'realisasi_lainnya' => 'integer',
    ];

    /**
     * Get the total target for this phase.
     */
    public function getTargetAttribute()
    {
        return $this->target_siswa + $this->target_guru + $this->target_tendik + $this->target_lainnya;
    }

    /**
     * Get the total realization for this phase.
     */
    public function getRealisasiAttribute()
    {
        return $this->realisasi_siswa + $this->realisasi_guru + $this->realisasi_tendik + $this->realisasi_lainnya;
    }

    /**
     * Get the recipient that owns the phase.
     */
    public function recipient()
    {
        return $this->belongsTo(Recipient::class);
    }

    /**
     * Scope to filter by phase number.
     */
    public function scopePhase($query, $phaseNumber)
    {
        return $query->where('phase_number', $phaseNumber);
    }

    /**
     * Get percentage of realization vs target
     */
    public function getPercentageAttribute()
    {
        if ($this->target == 0) {
            return 0;
        }
        return round(($this->realisasi / $this->target) * 100, 2);
    }
}
