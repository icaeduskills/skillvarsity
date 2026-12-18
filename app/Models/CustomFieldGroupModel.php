<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomFieldGroupModel extends Model
{
    protected $table = 'custom_field_group_model';

    protected $fillable = [
        'custom_field_group_id',
        'model_type',
        'model_id',
    ];

    public $timestamps = false;

    public function group()
    {
        return $this->belongsTo(CustomFieldGroup::class, 'custom_field_group_id');
    }
}
