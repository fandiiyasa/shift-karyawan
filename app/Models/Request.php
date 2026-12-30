<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    protected $fillable = ['period_id', 'employee_id', 'tanggal', 'jenis'];

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
