<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Recipient extends Model
{
    /** @use HasFactory<\Database\Factories\RecipientFactory> */
    use HasFactory;

    protected $table = 'recipients';

    protected $fillable = [
        'nama_penerima',
        'recipient_category_id',
        'jumlah_siswa',
        'jumlah_guru',
        'jumlah_tendik',
        'jumlah_lainnya',
    ];

    /**
     * Get total individuals (Siswa + Guru + Tendik + Lainnya)
     */
    public function getTotalIndividuAttribute()
    {
        return $this->jumlah_siswa + $this->jumlah_guru + $this->jumlah_tendik + $this->jumlah_lainnya;
    }

    /**
     * Check if recipient is a school based on category name
     */
    public function getIsSchoolAttribute()
    {
        $categoryName = $this->category->name ?? '';
        $schools = ['TK', 'SD', 'SMP', 'SMA', 'SMK', 'MI', 'MTs', 'MA', 'MAK', 'Sekolah', 'Madrasah'];
        
        foreach ($schools as $school) {
            if (stripos($categoryName, $school) !== false) {
                return true;
            }
        }
        return false;
    }

    public function category()
    {
        return $this->belongsTo(RecipientCategory::class, 'recipient_category_id');
    }
}
