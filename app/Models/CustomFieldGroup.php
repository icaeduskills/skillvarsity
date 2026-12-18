<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class CustomFieldGroup extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'custom_field_groups';

    protected $fillable = [
        'title',
        'status',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * Get the fields in this group.
     */
    public function fields()
    {
        return $this->hasMany(CustomFields::class, 'custom_field_group_id');
    }

    /**
     * Get the model assignments for this group.
     */
    public function models()
    {
        return $this->hasMany(CustomFieldGroupModel::class, 'custom_field_group_id');
    }
}
