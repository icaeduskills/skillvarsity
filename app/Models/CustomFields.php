<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class CustomFields extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'custom_fields';

    protected $fillable = [
        'custom_field_group_id',
        'name',
        'label',
        'type',
        'options',
        'is_required',
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    /**
     * The group this custom field belongs to.
     */
    public function group()
    {
        return $this->belongsTo(CustomFieldGroup::class, 'custom_field_group_id');
    }

    /**
     * Scope to filter custom fields assigned to a specific model via group association.
     */
    public function scopeForModel($query, $model)
    {
        $modelType = is_object($model) ? get_class($model) : $model;
        $modelId = is_object($model) ? $model->getKey() : null;

        return $query->whereHas('group.models', function ($q) use ($modelType, $modelId) {
            $q->where('model_type', $modelType);
            if ($modelId !== null) {
                $q->where(function ($sub) use ($modelId) {
                    $sub->whereNull('model_id')
                        ->orWhere('model_id', $modelId);
                });
            } else {
                $q->whereNull('model_id');
            }
        })->whereHas('group', function ($q) {
            $q->where('status', 'active');
        });
    }

    /**
     * Get available Eloquent models in app/Models
     */
    public static function getAvailableModels()
    {
        $modelPath = app_path('Models');
        if (!is_dir($modelPath)) {
            return [];
        }
        $modelFiles = scandir($modelPath);
        $models = [];
        foreach ($modelFiles as $file) {
            if ($file === '.' || $file === '..') continue;
            $basename = pathinfo($file, PATHINFO_FILENAME);
            $className = "App\\Models\\" . $basename;
            if (class_exists($className)) {
                $models[$className] = $basename;
            }
        }
        return $models;
    }
}
