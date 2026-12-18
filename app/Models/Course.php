<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Trait\HasCustomFields;

class Course extends Model
{
    //
    use HasFactory, SoftDeletes, HasUuids, HasCustomFields;
    protected $table = 'courses';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'university_id',
        'subjects',
        'name',
        'display_name',
        'title',
        'slug',
        'video_title',
        'video_link',
        'course_video_image',
        'banner_image',
        'featured_image',
        'brochure_id',
        'description',
        'excerpt',
        'summary',
        'offer_price',
        'price',
        'duration',
        'no_of_module',
        'highlights',
        'criteria',
        'syllabus',
        'number_of_enrolled',
        'number_of_rating',
        'tags',
        'grp',
        'enable_otp',
        'meta_description',
        'schema',
        'robots',
        'canonical',
        'utm_campaign',
        'utm_source',
        'status',
        'created_at',
    ];

    /**
     * The universities that offer the course.
     */
    public function universities()
    {
        return $this->belongsToMany(University::class, 'course_university');
    }
    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
