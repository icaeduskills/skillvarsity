<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Trait\HasCustomFields;
class University extends Model
{
    use HasFactory, SoftDeletes, HasUuids, HasCustomFields;
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'slug',
        'courses',
        'banner_image',
        'location',
        'city',
        'state',
        'featured_image',
        'excerpt',
        'description',
        'facilities',
        'highlights',
        'faqs',
        'title',
        'zone',
        'crm',
        'enable_otp',
        'meta_description',
        'schema',
        'robots',
        'canonical',
        'utm_campaign',
        'utm_source',
        'lead_type',
        'status',
        'visibility',
        'created_at',
    ];

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_university');
    }
    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
