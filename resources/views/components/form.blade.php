@if($form)
<div class="dynamic-form-container">
    @if($form->custom_label)
        <h3 class="dynamic-form-title">{{ $form->custom_label }}</h3>
    @endif
    @if($form->multi_line_quote)
        <div class="dynamic-form-description mb-4">
            {!! nl2br(e($form->multi_line_quote)) !!}
        </div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $form->action_route ? url($form->action_route) : route('dynamic-form.submit') }}" method="{{ $form->post_method == 'GET' ? 'GET' : 'POST' }}" class="dynamic-form">
        @if($form->post_method != 'GET')
            @csrf
        @endif
        
        <input type="hidden" name="dynamic_form_id" value="{{ $form->id }}">

        @foreach($form->fields as $field)
            <div class="form-group mb-3">
                @if($field->label && $field->type != 'checkbox')
                    <label for="field_{{ $field->id }}" class="form-label">{{ $field->label }} @if($field->is_required)<span class="text-danger">*</span>@endif</label>
                @endif
                
                @if(in_array($field->type, ['text', 'email', 'number', 'date','hidden']))
                    <input type="{{ $field->type }}" 
                           class="form-control" 
                           id="field_{{ $field->id }}" 
                           name="{{ $field->name }}" 
                           placeholder="{{ $field->placeholder }}" 
                           value="{{ old($field->name, $field->default_value) }}"
                           {{ $field->is_required ? 'required' : '' }}>
                           
                @elseif($field->type == 'textarea')
                    <textarea class="form-control" 
                              id="field_{{ $field->id }}" 
                              name="{{ $field->name }}" 
                              placeholder="{{ $field->placeholder }}" 
                              {{ $field->is_required ? 'required' : '' }}
                              rows="4">{{ old($field->name, $field->default_value) }}</textarea>
                              
                @elseif($field->type == 'select')
                    <select class="form-select form-control" 
                            id="field_{{ $field->id }}" 
                            name="{{ $field->name }}"
                            {{ $field->is_required ? 'required' : '' }}>
                        <option value="">{{ $field->placeholder ?? 'Select an option' }}</option>
                        @if(is_array($field->options_json))
                            @foreach($field->options_json as $option)
                                <option value="{{ $option }}" {{ old($field->name, $field->default_value) == $option ? 'selected' : '' }}>
                                    {{ $option }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    
                @elseif($field->type == 'radio')
                    <div class="radio-group">
                        @if(is_array($field->options_json))
                            @foreach($field->options_json as $index => $option)
                                <div class="form-check">
                                    <input class="form-check-input" 
                                           type="radio" 
                                           name="{{ $field->name }}" 
                                           id="field_{{ $field->id }}_{{ $index }}" 
                                           value="{{ $option }}"
                                           {{ old($field->name, $field->default_value) == $option ? 'checked' : '' }}
                                           {{ $field->is_required && $index == 0 ? 'required' : '' }}>
                                    <label class="form-check-label" for="field_{{ $field->id }}_{{ $index }}">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    
                @elseif($field->type == 'checkbox')
                    <div class="form-check mb-2">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="{{ $field->name }}" 
                               id="field_{{ $field->id }}" 
                               value="1"
                               {{ old($field->name, $field->default_value) ? 'checked' : '' }}
                               {{ $field->is_required ? 'required' : '' }}>
                        <label class="form-check-label" for="field_{{ $field->id }}">
                            {{ $field->label }} @if($field->is_required)<span class="text-danger">*</span>@endif
                        </label>
                    </div>
                @endif
            </div>
        @endforeach

        @if($form->include_file)
            @include('common.foundationYear')
        @endif

        <div class="form-submit mt-4">
            <button type="{{ $form->button_type }}" class="btn btn-primary">{{ $form->button_label ?: 'Submit' }}</button>
        </div>
    </form>
</div>
@endif