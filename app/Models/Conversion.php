<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversion extends Model
{
    protected $table = 'conversions';

    protected $fillable = ['label', 'from_value', 'unit_pair', 'result'];

    protected $casts = ['from_value' => 'decimal:2'];
}
