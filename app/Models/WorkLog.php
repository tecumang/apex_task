<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;

class WorkLog extends Model
{
    use HasFactory;

    protected $table = 'work_logs';

    protected $fillable = [
        'user_id',
        'date',
        'check_in',
        'check_out',
        'total_minutes',
    ];

    protected $casts = [
        'date' => 'date',
        'check_in' => 'datetime',
        'check_out' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


}
