<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipientCategory extends Model
{
    protected $table = 'recipient_categories';

    protected $fillable = ['name', 'slug'];

    public function recipients()
    {
        return $this->hasMany(Recipient::class, 'recipient_category_id');
    }
}
