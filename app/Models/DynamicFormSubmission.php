<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DynamicFormSubmission extends Model
{
    protected $fillable = [
        'dynamic_form_id',
        'submitted_data'
    ];

    protected $casts = [
        'submitted_data' => 'array',
    ];

    public function form()
    {
        return $this->belongsTo(DynamicForm::class, 'dynamic_form_id');
    }
}
