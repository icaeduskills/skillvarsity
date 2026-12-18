<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\DynamicForm as DynamicFormModel;

class DynamicForm extends Component
{
    public $form;

    /**
     * Create a new component instance.
     */
    public function __construct($formId = null, DynamicFormModel $form = null)
    {
        if ($form) {
            $this->form = $form;
        } elseif ($formId) {
            $this->form = DynamicFormModel::with('fields')->where('id', $formId)->where('status', 1)->first();
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.dynamic-form', ['form' => $this->form]);
    }
}
