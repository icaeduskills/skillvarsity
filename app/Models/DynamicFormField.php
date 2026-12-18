<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DynamicFormField extends Model
{
    protected $fillable = [
        'dynamic_form_id', 'name', 'type', 'label', 'placeholder', 
        'default_value', 'options_json', 'is_required', 'sort_order'
    ];

    protected $casts = [
        'options_json' => 'array',
    ];

    public function form()
    {
        return $this->belongsTo(DynamicForm::class, 'dynamic_form_id');
    }
}
