<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    public const TOPICS = [
        'Programme enquiry',
        'Admissions',
        'Research collaboration',
        'Other enquiry',
    ];

    protected $fillable = ['name', 'email', 'topic', 'message'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }
}
