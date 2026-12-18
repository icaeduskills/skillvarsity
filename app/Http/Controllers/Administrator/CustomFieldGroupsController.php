<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomFieldGroup;
use App\Models\CustomFieldGroupModel;
use App\Models\CustomFields;

class CustomFieldGroupsController extends Controller
{
    /**
     * Display a listing of custom field groups.
     */
    public function index()
    {
        try {
            $groups = CustomFieldGroup::with('models', 'fields')->get();
            return view('administrator.custom-fields.index', compact('groups'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new custom field group.
     */
    public function add()
    {
        try {
            $availableModels = CustomFields::getAvailableModels();
            return view('administrator.custom-fields.add', compact('availableModels'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a newly created custom field group.
     */
    public function create(Request $request)
    {
        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'status' => 'required|in:active,inactive',
                'rules' => 'required|array',
                'rules.*.model_type' => 'required|string',
                'rules.*.model_id' => 'nullable',
                'fields' => 'nullable|array',
                'fields.*.name' => 'required|regex:/^[a-z0-9_]+$/',
                'fields.*.label' => 'required|string|max:255',
                'fields.*.type' => 'required|in:text,textarea,editor,number,select,checkbox,radio,date,email,relation',
                'fields.*.options' => 'nullable',
                'fields.*.is_required' => 'nullable|in:0,1',
            ], [
                'fields.*.name.regex' => 'Each field name must be lowercase alphanumeric characters and underscores only.',
            ]);

            // Create Group
            $group = CustomFieldGroup::create([
                'title' => $request->input('title'),
                'status' => $request->input('status'),
            ]);

            if ($group) {
                // Attach Models (Rules)
                foreach ($request->input('rules') as $ruleData) {
                    CustomFieldGroupModel::create([
                        'custom_field_group_id' => $group->id,
                        'model_type' => $ruleData['model_type'],
                        'model_id' => !empty($ruleData['model_id']) ? (int) $ruleData['model_id'] : null,
                    ]);
                }

                // Create Fields
                $fields = $request->input('fields', []);
                foreach ($fields as $fieldData) {
                    if ($fieldData['type'] === 'relation') {
                        $optionsVal = json_encode($fieldData['relation_options'] ?? []);
                    } elseif (in_array($fieldData['type'], ['select', 'checkbox', 'radio'])) {
                        $optionsVal = $fieldData['choices'] ?? null;
                    } else {
                        $optionsVal = null;
                    }
                    CustomFields::create([
                        'custom_field_group_id' => $group->id,
                        'name' => $fieldData['name'],
                        'label' => $fieldData['label'],
                        'type' => $fieldData['type'],
                        'options' => $optionsVal,
                        'is_required' => isset($fieldData['is_required']) ? (int) $fieldData['is_required'] : 0,
                    ]);
                }
            }

            return redirect()->route('admin-custom-fields')->with('message', 'Custom Field Group created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified custom field group.
     */
    public function show($uuid)
    {
        try {
            $group = CustomFieldGroup::where('uuid', $uuid)->with('fields', 'models')->firstOrFail();
            $availableModels = CustomFields::getAvailableModels();
            $assignedRules = $group->models;

            // Pre-fetch records of any models currently assigned so the view can render dropdown options instantly
            $ruleRecords = [];
            foreach ($assignedRules as $rule) {
                $modelType = $rule->model_type;
                if (class_exists($modelType) && !isset($ruleRecords[$modelType])) {
                    try {
                        $tempInstance = new $modelType;
                        $columns = \Schema::getColumnListing($tempInstance->getTable());
                        $displayColumn = 'id';
                        foreach (['name', 'title', 'label', 'heading', 'username'] as $col) {
                            if (in_array($col, $columns)) {
                                $displayColumn = $col;
                                break;
                            }
                        }
                        $ruleRecords[$modelType] = $modelType::select(['id', $displayColumn])->get()->map(function ($record) use ($displayColumn) {
                            return [
                                'id' => $record->id,
                                'text' => $record->{$displayColumn} . ' (ID: ' . $record->id . ')',
                            ];
                        })->toArray();
                    } catch (\Exception $e) {
                        $ruleRecords[$modelType] = [];
                    }
                }
            }

            return view('administrator.custom-fields.show', compact('group', 'availableModels', 'assignedRules', 'ruleRecords'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /*  
     * Update the specified custom field group.
     */
    public function update(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:custom_field_groups,uuid',
                'title' => 'required|string|max:255',
                'status' => 'required|in:active,inactive',
                'rules' => 'required|array',
                'rules.*.model_type' => 'required|string',
                'rules.*.model_id' => 'nullable',
                'fields' => 'nullable|array',
                'fields.*.uuid' => 'nullable|string',
                'fields.*.name' => 'required|regex:/^[a-z0-9_]+$/',
                'fields.*.label' => 'required|string|max:255',
                'fields.*.type' => 'required|in:text,textarea,editor,number,select,checkbox,radio,date,email,relation',
                'fields.*.options' => 'nullable',
                'fields.*.is_required' => 'nullable|in:0,1',
            ], [
                'fields.*.name.regex' => 'Each field name must be lowercase alphanumeric characters and underscores only.',
            ]);

            $group = CustomFieldGroup::where('uuid', $request->input('uuid'))->firstOrFail();
            $group->update([
                'title' => $request->input('title'),
                'status' => $request->input('status'),
            ]);

            // Sync Models (Rules)
            CustomFieldGroupModel::where('custom_field_group_id', $group->id)->delete();
            foreach ($request->input('rules') as $ruleData) {
                CustomFieldGroupModel::create([
                    'custom_field_group_id' => $group->id,
                    'model_type' => $ruleData['model_type'],
                    'model_id' => !empty($ruleData['model_id']) ? (int) $ruleData['model_id'] : null,
                ]);
            }

            // Sync Fields
            $submittedFields = $request->input('fields', []);
            $submittedFieldUuids = collect($submittedFields)->pluck('uuid')->filter()->toArray();

            // 1. Delete fields that were removed
            CustomFields::where('custom_field_group_id', $group->id)
                ->whereNotIn('uuid', $submittedFieldUuids)
                ->delete();

            // 2. Create or Update submitted fields
            foreach ($submittedFields as $fieldData) {
                $is_required = isset($fieldData['is_required']) ? (int) $fieldData['is_required'] : 0;
                if ($fieldData['type'] === 'relation') {
                    $optionsVal = json_encode($fieldData['relation_options'] ?? []);
                } elseif (in_array($fieldData['type'], ['select', 'checkbox', 'radio'])) {
                    $optionsVal = $fieldData['choices'] ?? null;
                } else {
                    $optionsVal = null;
                }

                if (!empty($fieldData['uuid'])) {
                    // Update existing
                    CustomFields::where('uuid', $fieldData['uuid'])->update([
                        'name' => $fieldData['name'],
                        'label' => $fieldData['label'],
                        'type' => $fieldData['type'],
                        'options' => $optionsVal,
                        'is_required' => $is_required,
                    ]);
                } else {
                    // Create new
                    CustomFields::create([
                        'custom_field_group_id' => $group->id,
                        'name' => $fieldData['name'],
                        'label' => $fieldData['label'],
                        'type' => $fieldData['type'],
                        'options' => $optionsVal,
                        'is_required' => $is_required,
                    ]);
                }
            }

            return redirect()->route('admin-custom-fields')->with('message', 'Custom Field Group updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified custom field group.
     */
    public function delete(Request $request)
    {
        try {
            $request->validate([
                'uuid' => 'required|exists:custom_field_groups,uuid',
            ]);

            $group = CustomFieldGroup::where('uuid', $request->input('uuid'))->firstOrFail();
            $group->delete(); // This deletes pivot models and fields via cascade onDelete

            return redirect()->route('admin-custom-fields')->with('message', 'Custom Field Group deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
    /**
     * Get records of a specified Eloquent model for dropdown selection.
     */
    public function getModelRecords(Request $request)
    {
        try {
            $modelType = $request->query('model');
            if (!$modelType || !class_exists($modelType)) {
                return response()->json([]);
            }

            $tempInstance = new $modelType;
            $columns = \Schema::getColumnListing($tempInstance->getTable());

            $displayColumn = 'id';
            foreach (['name', 'title', 'label', 'heading', 'username'] as $col) {
                if (in_array($col, $columns)) {
                    $displayColumn = $col;
                    break;
                }
            }

            $records = $modelType::select(['id', $displayColumn])->get()->map(function ($record) use ($displayColumn) {
                return [
                    'id' => $record->id,
                    'text' => $record->{$displayColumn} . ' (ID: ' . $record->id . ')',
                ];
            });

            return response()->json($records);
        } catch (\Exception $e) {
            return response()->json([]);
        }
    }
}
