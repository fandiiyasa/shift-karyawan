<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entry extends Model
{
    protected $fillable = ['period_id', 'employee_id', 'tanggal', 'type', 'is_request', 'task'];

    protected $casts = [
        'is_request' => 'boolean',
    ];

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
