<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Faq extends Model
{
    use HasFactory, SoftDeletes, HasUuids;
    protected $table = 'faqs';
    protected $primaryKey = 'id';

    protected $fillable = [
        'uuid',
        'category_id',
        'question',
        'answer',
        'status',
        'created_at'
    ];
    public function uniqueIds(): array
    {
        return ['uuid'];
    }
}
