@php
    $model = $model ?? null;
    $modelClass = $model ? get_class($model) : ($modelClass ?? null);
    if ($modelClass) {
        $groups = \App\Models\CustomFieldGroup::whereHas('models', function ($query) use ($modelClass, $model) {
            $query->where('model_type', $modelClass);
            if (isset($model) && $model->exists) {
                $query->where(function ($q) use ($model) {
                    $q->whereNull('model_id')
                      ->orWhere('model_id', $model->getKey());
                });
            } else {
                $query->whereNull('model_id');
            }
        })->where('status', 'active')->with(['fields' => function ($query) {
            $query->orderBy('id', 'asc');
        }])->get();
    } else {
        $groups = collect();
    }
@endphp

@foreach($groups as $group)
    @if($group->fields->count() > 0)
        <div class="card mt-4 mb-4 border">
            <div class="card-header d-flex justify-content-between align-items-center bg-label-light border-bottom py-2 px-3">
                <h5 class="mb-0 text-primary">{{ $group->title }}</h5>
            </div>
            <div class="card-body pt-3">
                <input type="hidden" name="custom_fields_submitted" value="1">
                @foreach($group->fields as $field)
                    @php
                        $value = isset($model) ? $model->getCustomField($field->name) : null;
                        $isRequired = $field->is_required ? 'required' : '';
                    @endphp
                    <div class="form-group row mb-3">
                        <label for="cf_{{ $field->name }}" class="col-sm-3 control-label col-form-label">
                            {{ $field->label }}
                            @if($field->is_required)
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <div class="col-sm-9">
                            @if($field->type === 'text')
                                <input type="text" class="form-control" name="custom_fields[{{ $field->name }}]" id="cf_{{ $field->name }}" value="{{ old('custom_fields.'.$field->name, $value) }}" {{ $isRequired }} placeholder="Enter {{ $field->label }}">
                            
                            @elseif($field->type === 'number')
                                <input type="number" class="form-control" name="custom_fields[{{ $field->name }}]" id="cf_{{ $field->name }}" value="{{ old('custom_fields.'.$field->name, $value) }}" {{ $isRequired }} placeholder="Enter {{ $field->label }}">
                            
                            @elseif($field->type === 'email')
                                <input type="email" class="form-control" name="custom_fields[{{ $field->name }}]" id="cf_{{ $field->name }}" value="{{ old('custom_fields.'.$field->name, $value) }}" {{ $isRequired }} placeholder="Enter {{ $field->label }}">
                            
                            @elseif($field->type === 'date')
                                <input type="date" class="form-control" name="custom_fields[{{ $field->name }}]" id="cf_{{ $field->name }}" value="{{ old('custom_fields.'.$field->name, $value) }}" {{ $isRequired }}>

                            @elseif($field->type === 'textarea')
                                <textarea class="form-control" name="custom_fields[{{ $field->name }}]" id="cf_{{ $field->name }}" rows="3" {{ $isRequired }} placeholder="Enter {{ $field->label }}">{{ old('custom_fields.'.$field->name, $value) }}</textarea>

                            @elseif($field->type === 'editor')
                                <textarea class="form-control editor" name="custom_fields[{{ $field->name }}]" id="cf_{{ $field->name }}" rows="3" {{ $isRequired }} placeholder="Enter {{ $field->label }}">{{ old('custom_fields.'.$field->name, $value) }}</textarea>
    
                            @elseif($field->type === 'select')
                                @php
                                    $options = [];
                                    if ($field->options) {
                                        $lines = explode("\n", str_replace("\r", "", $field->options));
                                        foreach ($lines as $line) {
                                            $parts = explode(":", $line, 2);
                                            $val = trim($parts[0]);
                                            $lbl = isset($parts[1]) ? trim($parts[1]) : $val;
                                            if ($val !== '') {
                                                $options[$val] = $lbl;
                                            }
                                        }
                                    }
                                    $selectedValue = old('custom_fields.'.$field->name, $value);
                                @endphp
                                <select class="form-control form-select" name="custom_fields[{{ $field->name }}]" id="cf_{{ $field->name }}" {{ $isRequired }}>
                                    <option value="">Select {{ $field->label }}</option>
                                    @foreach($options as $val => $lbl)
                                        <option value="{{ $val }}" {{ $selectedValue == $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>

                            @elseif($field->type === 'checkbox')
                                @php
                                    $options = [];
                                    if ($field->options) {
                                        $lines = explode("\n", str_replace("\r", "", $field->options));
                                        foreach ($lines as $line) {
                                            $parts = explode(":", $line, 2);
                                            $val = trim($parts[0]);
                                            $lbl = isset($parts[1]) ? trim($parts[1]) : $val;
                                            if ($val !== '') {
                                                $options[$val] = $lbl;
                                            }
                                        }
                                    }
                                    $checkedValues = old('custom_fields.'.$field->name, $value);
                                    if (!is_array($checkedValues)) {
                                        $checkedValues = [];
                                    }
                                @endphp
                                <div class="pt-2">
                                    @foreach($options as $val => $lbl)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="custom_fields[{{ $field->name }}][]" id="cf_{{ $field->name }}_{{ $loop->index }}" value="{{ $val }}" {{ in_array($val, $checkedValues) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="cf_{{ $field->name }}_{{ $loop->index }}">{{ $lbl }}</label>
                                        </div>
                                    @endforeach
                                </div>

                            @elseif($field->type === 'radio')
                                @php
                                    $options = [];
                                    if ($field->options) {
                                        $lines = explode("\n", str_replace("\r", "", $field->options));
                                        foreach ($lines as $line) {
                                            $parts = explode(":", $line, 2);
                                            $val = trim($parts[0]);
                                            $lbl = isset($parts[1]) ? trim($parts[1]) : $val;
                                            if ($val !== '') {
                                                $options[$val] = $lbl;
                                            }
                                        }
                                    }
                                    $radioValue = old('custom_fields.'.$field->name, $value);
                                @endphp
                                <div class="pt-2">
                                    @foreach($options as $val => $lbl)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="custom_fields[{{ $field->name }}]" id="cf_{{ $field->name }}_{{ $loop->index }}" value="{{ $val }}" {{ $radioValue == $val ? 'checked' : '' }} {{ $isRequired }}>
                                            <label class="form-check-label" for="cf_{{ $field->name }}_{{ $loop->index }}">{{ $lbl }}</label>
                                        </div>
                                    @endforeach
                                </div>

                            @elseif($field->type === 'relation')
                                @php
                                    $config = is_string($field->options) ? json_decode($field->options, true) : $field->options;
                                    $relatedModel = $config['model'] ?? null;
                                    $relationType = $config['relation_type'] ?? 'all';
                                    $specificRecords = $config['records'] ?? [];
                                    
                                    $records = [];
                                    if ($relatedModel && class_exists($relatedModel)) {
                                        try {
                                            $tempInstance = new $relatedModel;
                                            $columns = \Schema::getColumnListing($tempInstance->getTable());
                                            $displayColumn = 'id';
                                            foreach (['name', 'title', 'label', 'heading', 'username'] as $col) {
                                                if (in_array($col, $columns)) {
                                                    $displayColumn = $col;
                                                    break;
                                                }
                                            }
                                            
                                            $query = $relatedModel::select(['id', $displayColumn]);
                                            if ($relationType === 'specific' && !empty($specificRecords)) {
                                                $query->whereIn('id', $specificRecords);
                                            }
                                            $records = $query->get()->map(function($record) use ($displayColumn) {
                                                return [
                                                    'id' => $record->id,
                                                    'text' => $record->{$displayColumn} . ' (ID: ' . $record->id . ')',
                                                ];
                                            });
                                        } catch (\Exception $e) {
                                            $records = [];
                                        }
                                    }
                                    
                                    $selectedValue = old('custom_fields.'.$field->name, $value);
                                    if (is_string($selectedValue) && (str_starts_with($selectedValue, '[') || str_starts_with($selectedValue, '{'))) {
                                        $selectedValue = json_decode($selectedValue, true);
                                    }
                                    if (!is_array($selectedValue)) {
                                        $selectedValue = $selectedValue ? [$selectedValue] : [];
                                    }
                                    $selectedValue = array_map('strval', $selectedValue);
                                @endphp
                                <select class="form-control form-select" name="custom_fields[{{ $field->name }}][]" id="cf_{{ $field->name }}" {{ $isRequired }} multiple style="height: 150px;">
                                    @foreach($records as $rec)
                                        <option value="{{ $rec['id'] }}" {{ in_array(strval($rec['id']), $selectedValue) ? 'selected' : '' }}>{{ $rec['text'] }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text">Hold Ctrl (Windows) or Cmd (Mac) to select multiple records.</div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endforeach
