<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DynamicForm extends Model
{
    protected $fillable = [
        'name', 'post_method', 'action_route', 'custom_label', 
        'multi_line_quote', 'button_type', 'button_label', 
<<<<<<< HEAD
        'email_options', 'status'
=======
        'email_options', 'redirect_url', 'webhook_url', 'include_file', 'status'
>>>>>>> abc12e1496a366073d08df554a95958a72523d9a
    ];

    protected $casts = [
        'email_options' => 'array',
    ];

    public function fields()
    {
        return $this->hasMany(DynamicFormField::class, 'dynamic_form_id')->orderBy('sort_order', 'asc');
    }
<<<<<<< HEAD
=======

    public function submissions()
    {
        return $this->hasMany(DynamicFormSubmission::class, 'dynamic_form_id');
    }
>>>>>>> abc12e1496a366073d08df554a95958a72523d9a
}
