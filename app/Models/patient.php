<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class patient extends Model
{
    use HasFactory;

    protected $table = 'patients';

    protected $fillable = [
        'name',
        'date_of_birth',
        'address',
        'phone_number',
        'sickness',
        'item_id',
        'created_at',
        'updated_at',
    ];
}
