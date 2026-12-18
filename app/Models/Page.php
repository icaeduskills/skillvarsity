<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class Page extends Model
{
    use HasFactory, SoftDeletes, HasUuids;
    protected $table = 'pages';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'name',
        'slug',
        'banner_image',
        'excerpt',
        'description',
        'template',
        'title',
        'faqs',
        'enable_otp',
        'meta_description',
        'schema',
        'robots',
        'canonical',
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