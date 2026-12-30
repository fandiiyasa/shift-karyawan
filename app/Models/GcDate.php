<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GcDate extends Model
{
    protected $fillable = ['period_id', 'tanggal'];

    public function period()
    {
        return $this->belongsTo(Period::class);
    }
}
