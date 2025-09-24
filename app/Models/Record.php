<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Record extends Model
{
    /** @use HasFactory<\Database\Factories\RecordFactory> */
    use HasFactory;

    protected $fillable = [
        'status',
        'okpo',
        'oked',
        'business_address_flat',
        'name',
        'approved_at',
        'send_id',
        'send_date',
        'subject_full_name',
        'subject_short_name',
        'organization_legal_form',
        'ownership_form',
        'tax_number',
    ];
}
