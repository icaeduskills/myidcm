@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		<div class="card">
			<div class="card-header d-flex align-items-center justify-content-between">
				<h5 class="mb-0">Create Custom Field Group</h5>
				<small class="text-muted float-end">WP ACF-Style Field Group Builder</small>
			</div>
			<div class="card-body">
				@if ($errors->any())
					<div class="alert alert-danger">
						<ul>
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif
				@if(session()->has('error'))
					<div class="alert alert-danger">
						{{ session()->get('error') }}
					</div>
				@endif

				<form action="{{ route('admin-create-custom-field') }}" method="POST">
					@csrf

					<!-- Group Configuration -->
					<div class="card bg-lighter mb-4 border">
						<div class="card-body">
							<h6 class="mb-3">Group Configuration</h6>
							<div class="row mb-3">
								<label class="col-sm-2 col-form-label" for="title">Group Title</label>
								<div class="col-sm-10">
									<input type="text" class="form-control" id="title" name="title"
										value="{{ old('title') }}" placeholder="e.g. Course Extra Details" required />
									<div class="form-text">Name of this field group (e.g. Page Settings, Course Info).</div>
								</div>
							</div>

							<div class="row mb-3">
								<label class="col-sm-2 col-form-label" for="status">Status</label>
								<div class="col-sm-10">
									<select class="form-select" id="status" name="status" required>
										<option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active
										</option>
										<option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive
										</option>
									</select>
								</div>
							</div>

							<div class="row mb-3">
								<label class="col-sm-2 col-form-label">Model Rules</label>
								<div class="col-sm-10">
									<div id="rules-container" class="mb-2">
										<!-- Dynamic model rules rows will be appended here -->
									</div>
									<button type="button" class="btn btn-sm btn-outline-primary" id="add-rule-btn">
										<i class="bx bx-plus me-1"></i> Add Rule
									</button>
									<div class="form-text mt-2">Define which models and records this field group should be
										shown for.</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Nested Fields Builder -->
					<h5 class="mb-3 mt-4">Fields in Group</h5>
					<div id="fields-container" class="mb-3">
						<!-- Dynamic fields will be appended here -->
					</div>

					<button type="button" class="btn btn-outline-primary mb-4" id="add-field-btn">
						<i class="bx bx-plus me-1"></i> Add Field
					</button>

					<div class="row justify-content-end border-top pt-4">
						<div class="col-sm-10 text-end">
							<button type="submit" class="btn btn-primary">Save Field Group</button>
							<a href="{{ route('admin-custom-fields') }}" class="btn btn-outline-secondary">Cancel</a>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Field Row Template (hidden) -->
	<template id="field-row-template">
		<div class="card field-row border mb-3" data-index="{index}">
			<div
				class="card-header bg-label-light d-flex justify-content-between align-items-center py-2 px-3 border-bottom">
				<span class="field-title font-weight-bold">New Field</span>
				<button type="button" class="btn btn-sm btn-icon btn-outline-danger remove-field-btn">
					<i class="bx bx-trash"></i>
				</button>
			</div>
			<div class="card-body pt-3">
				<div class="row">
					<div class="col-md-6 mb-3">
						<label class="form-label">Field Label</label>
						<input type="text" name="fields[{index}][label]" class="form-control field-label-input"
							placeholder="e.g. Sub Title" required>
						<div class="form-text">The label displayed on the entry form.</div>
					</div>
					<div class="col-md-6 mb-3">
						<label class="form-label">Field Name (Key)</label>
						<input type="text" name="fields[{index}][name]" class="form-control field-name-input"
							placeholder="e.g. sub_title" required>
						<div class="form-text">Single word, lowercase, alphanumeric and underscores only.</div>
					</div>
				</div>

				<div class="row">
					<div class="col-md-6 mb-3">
						<label class="form-label">Field Type</label>
						<select name="fields[{index}][type]" class="form-select field-type-select" required>
							<option value="text">Text</option>
							<option value="textarea">Textarea</option>
							<option value="editor">Editor</option>
							<option value="number">Number</option>
							<option value="email">Email</option>
							<option value="date">Date</option>
							<option value="select">Select Dropdown</option>
							<option value="checkbox">Checkbox Group</option>
							<option value="radio">Radio Buttons</option>
							<option value="relation">Relation (Model Records)</option>
						</select>
					</div>
					<div class="col-md-6 mb-3">
						<label class="form-label pt-4-custom"></label>
						<div class="form-check form-switch pt-2">
							<input class="form-check-input" type="checkbox" name="fields[{index}][is_required]" value="1">
							<label class="form-check-label">Required Field?</label>
						</div>
					</div>
				</div>

				<div class="row choices-row" style="display: none;">
					<div class="col-12 mb-3">
						<label class="form-label">Choices</label>
						<textarea name="fields[{index}][choices]" class="form-control" rows="3"
							placeholder="value1:Label 1&#10;value2:Label 2"></textarea>
						<div class="form-text">Enter choices. Put each choice on a new line in format
							<code>value:Label</code> or just <code>Label</code>.
						</div>
					</div>
				</div>

				<div class="row relation-row" style="display: none;">
					<div class="col-md-4 mb-3">
						<label class="form-label">Related Model</label>
						<select name="fields[{index}][relation_options][model]" class="form-select relation-model-select">
							<option value="">Select Model</option>
							@foreach($availableModels as $class => $basename)
								<option value="{{ $class }}">{{ $basename }}</option>
							@endforeach
						</select>
					</div>
					<div class="col-md-4 mb-3">
						<label class="form-label">Relation Type</label>
						<select name="fields[{index}][relation_options][relation_type]" class="form-select relation-type-select">
							<option value="all">All Records</option>
							<option value="specific">Specific Records</option>
						</select>
					</div>
					<div class="col-md-4 mb-3 specific-records-wrapper" style="display: none;">
						<label class="form-label">Specific Records</label>
						<select name="fields[{index}][relation_options][records][]" class="form-select relation-records-select"
							multiple data-selected-records="" style="height: 120px;">
							<!-- Dynamically loaded -->
						</select>
						<div class="form-text">Hold Ctrl (Windows) or Cmd (Mac) to select multiple.</div>
					</div>
				</div>
			</div>
		</div>
	</template>

	<!-- Rule Row Template (hidden) -->
	<template id="rule-row-template">
		<div class="row mb-2 align-items-center rule-row" data-index="{index}">
			<div class="col-md-5">
				<select name="rules[{index}][model_type]" class="form-select rule-model-select" required>
					<option value="">Select Model</option>
					@foreach($availableModels as $class => $basename)
						<option value="{{ $class }}">{{ $basename }}</option>
					@endforeach
				</select>
			</div>
			<div class="col-md-5">
				<select name="rules[{index}][model_id]" class="form-select rule-record-select">
					<option value="">All Records</option>
				</select>
			</div>
			<div class="col-md-2">
				<button type="button" class="btn btn-outline-danger remove-rule-btn w-100">
					<i class="bx bx-trash"></i>
				</button>
			</div>
		</div>
	</template>
@endsection

@section('script')
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			// Field builder logic
			const container = document.getElementById('fields-container');
			const addBtn = document.getElementById('add-field-btn');
			const template = document.getElementById('field-row-template').innerHTML;
			let fieldIndex = 0;

			function addFieldRow() {
				let html = template.replace(/{index}/g, fieldIndex);

				// Create a temporary div to parse HTML
				const tempDiv = document.createElement('div');
				tempDiv.innerHTML = html.trim();
				const rowNode = tempDiv.firstChild;

				// Add event listener to remove button
				rowNode.querySelector('.remove-field-btn').addEventListener('click', function () {
					rowNode.remove();
					updateGroupTitles();
				});

				// Add event listener to label input to update header title dynamically
				const labelInput = rowNode.querySelector('.field-label-input');
				const titleSpan = rowNode.querySelector('.field-title');
				labelInput.addEventListener('input', function () {
					titleSpan.textContent = labelInput.value.trim() !== '' ? labelInput.value : 'New Field';
				});

				// Add event listener to format key input automatically (lowercase, replaces spaces with underscores)
				const nameInput = rowNode.querySelector('.field-name-input');
				nameInput.addEventListener('blur', function () {
					nameInput.value = nameInput.value.toLowerCase().replace(/[^a-z0-9_]/g, '_').replace(/_+/g, '_');
				});

				// Add event listener to toggle choices/relation row
				const typeSelect = rowNode.querySelector('.field-type-select');
				const choicesRow = rowNode.querySelector('.choices-row');
				const relationRow = rowNode.querySelector('.relation-row');
				const relationModelSelect = rowNode.querySelector('.relation-model-select');
				const relationTypeSelect = rowNode.querySelector('.relation-type-select');
				const relationRecordsSelect = rowNode.querySelector('.relation-records-select');
				const specificRecordsWrapper = rowNode.querySelector('.specific-records-wrapper');

				typeSelect.addEventListener('change', function () {
					const val = typeSelect.value;
					if (val === 'select' || val === 'checkbox' || val === 'radio') {
						choicesRow.style.display = 'block';
						relationRow.style.display = 'none';
					} else if (val === 'relation') {
						choicesRow.style.display = 'none';
						relationRow.style.display = 'block';
					} else {
						choicesRow.style.display = 'none';
						relationRow.style.display = 'none';
					}
				});

				function loadRelationRecords(modelClass, currentSelectVals = []) {
					if (!modelClass) {
						relationRecordsSelect.innerHTML = '';
						return;
					}

					relationRecordsSelect.innerHTML = '<option value="">Loading...</option>';

					fetch(`{{ route('admin-custom-field-model-records') }}?model=${encodeURIComponent(modelClass)}`)
						.then(response => response.json())
						.then(data => {
							let optionsHtml = '';
							data.forEach(item => {
								const selectedAttr = currentSelectVals.includes(String(item.id)) ? 'selected' : '';
								optionsHtml += `<option value="${item.id}" ${selectedAttr}>${escapeHtml(item.text)}</option>`;
							});
							relationRecordsSelect.innerHTML = optionsHtml;
						})
						.catch(err => {
							console.error(err);
							relationRecordsSelect.innerHTML = '';
						});
				}

				relationModelSelect.addEventListener('change', function () {
					loadRelationRecords(relationModelSelect.value);
				});

				relationTypeSelect.addEventListener('change', function () {
					if (relationTypeSelect.value === 'specific') {
						specificRecordsWrapper.style.display = 'block';
						loadRelationRecords(relationModelSelect.value);
					} else {
						specificRecordsWrapper.style.display = 'none';
					}
				});

				container.appendChild(rowNode);
				fieldIndex++;
			}

			function updateGroupTitles() {
				if (container.children.length === 0) {
					// Optional: show a message if empty
				}
			}

			addBtn.addEventListener('click', addFieldRow);

			// Add first row by default
			addFieldRow();

			// Rule builder logic
			const rulesContainer = document.getElementById('rules-container');
			const addRuleBtn = document.getElementById('add-rule-btn');
			const ruleTemplate = document.getElementById('rule-row-template').innerHTML;
			let ruleIndex = 0;

			function addRuleRow(selectedModel = '', selectedRecord = '') {
				let html = ruleTemplate.replace(/{index}/g, ruleIndex);

				const tempDiv = document.createElement('div');
				tempDiv.innerHTML = html.trim();
				const rowNode = tempDiv.firstChild;

				const modelSelect = rowNode.querySelector('.rule-model-select');
				const recordSelect = rowNode.querySelector('.rule-record-select');
				const removeBtn = rowNode.querySelector('.remove-rule-btn');

				if (selectedModel) {
					modelSelect.value = selectedModel;
				}

				function loadRecords(modelClass, currentSelectVal = '') {
					if (!modelClass) {
						recordSelect.innerHTML = '<option value="">All Records</option>';
						return;
					}

					recordSelect.innerHTML = '<option value="">Loading...</option>';

					fetch(`{{ route('admin-custom-field-model-records') }}?model=${encodeURIComponent(modelClass)}`)
						.then(response => response.json())
						.then(data => {
							let optionsHtml = '<option value="">All Records</option>';
							data.forEach(item => {
								const selectedAttr = String(item.id) === String(currentSelectVal) ? 'selected' : '';
								optionsHtml += `<option value="${item.id}" ${selectedAttr}>${escapeHtml(item.text)}</option>`;
							});
							recordSelect.innerHTML = optionsHtml;
						})
						.catch(err => {
							console.error(err);
							recordSelect.innerHTML = '<option value="">All Records</option>';
						});
				}

				if (selectedModel) {
					loadRecords(selectedModel, selectedRecord);
				}

				modelSelect.addEventListener('change', function () {
					loadRecords(modelSelect.value);
				});

				removeBtn.addEventListener('click', function () {
					rowNode.remove();
				});

				rulesContainer.appendChild(rowNode);
				ruleIndex++;
			}

			function escapeHtml(str) {
				return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
			}

			addRuleBtn.addEventListener('click', function () {
				addRuleRow();
			});

			// Add first rule row by default
			addRuleRow();
		});
	</script>
	<style>
		.bg-lighter {
			background-color: #fbfcfe;
		}

		.pt-4-custom {
			padding-top: 1.5rem;
		}
	</style>
@endsection