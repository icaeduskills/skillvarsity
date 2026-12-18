<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class AdPage extends Model
{
    use HasFactory, SoftDeletes, HasUuids;
    protected $table = 'adpages';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'course_type_id',
        'course_id',
        'university_id',
        'name',
        'slug',
        'email',
        'mobile',
        'banner_image',
        'description',
        'template',
        'title',
        'faqs',
        'enable_otp',
        'meta_description',
        'schema',
        'robots',
        'utm_campaign',
        'utm_source',
        'lead_type',
        'status',
        'created_at',
    ];
    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}