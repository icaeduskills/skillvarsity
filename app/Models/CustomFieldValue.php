<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomFieldValue extends Model
{
    protected $table = 'custom_field_values';

    protected $fillable = [
        'custom_field_id',
        'model_type',
        'model_id',
        'value',
    ];

    public function customField()
    {
        return $this->belongsTo(CustomFields::class, 'custom_field_id');
    }

    public function model()
    {
        return $this->morphTo();
    }
}
