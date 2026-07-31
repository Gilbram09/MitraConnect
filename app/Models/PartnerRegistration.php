<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerRegistration extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Kuliner',
        'Fashion',
        'Kerajinan',
        'Jasa',
        'Teknologi',
        'Lainnya',
    ];

    public const STATUSES = [
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];

    protected $fillable = [
        'name',
        'business_name',
        'category',
        'email',
        'phone',
        'address',
        'status',
    ];
}
