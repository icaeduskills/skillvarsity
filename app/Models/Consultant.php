<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Consultant extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = 'consultants';
    protected $primaryKey = 'id';
    protected $fillable = [
        'name',
        'designation',
        'email',
        'phone',
        'code',
        'status',
        'universities',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
