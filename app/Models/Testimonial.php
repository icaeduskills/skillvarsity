<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Testimonial extends Model
{
    use HasFactory, SoftDeletes, HasUuids;
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',
        'featured_image',
        'name',
        'course_id',
        'university',
        'designation',
        'placed_at',
        'comment',
        'video',
        'status',
        'created_at'
    ];
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
    public function uniqueIds(): array
    {
        return ['uuid']; // Tells Laravel to auto-generate a UUID for this column
    }
}
