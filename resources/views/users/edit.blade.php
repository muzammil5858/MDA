
@extends('layouts.apprp')

@section('content')

@php
    $sectors = DB::table('sectors')->orderBy('name')->get();

    $decodedTown = json_decode($user->town ?? '[]', true);

    $selectedSectors = is_array($decodedTown)
        ? array_map('strval', $decodedTown)
        : (empty($user->town) ? [] : [(string) $user->town]);

    $decodedBlocks = json_decode($user->blocks ?? '[]', true);

    $savedBlocks = is_array($decodedBlocks) ? $decodedBlocks : [];

    $allBlocks = DB::table('blocks')
        ->orderBy('name')
        ->get(['id', 'name', 'sector_id']);
@endphp

<style>
/* =====================================================
   CENTRAL COLOR PALETTE
   Change colors here to update this screen's theme.
   ===================================================== */
:root {
    --user-primary: #0f2d59;
    --user-primary-hover: #17447f;
    --user-accent: #f5a623;
    --user-page-bg: #f4f7fb;
    --user-card-bg: #ffffff;
    --user-text: #243247;
    --user-muted: #718096;
    --user-border: #dce4ee;
    --user-input-bg: #ffffff;
    --user-success: #16845b;
    --user-success-bg: #eaf8f1;
    --user-danger: #c0392b;
    --user-danger-bg: #fff0ee;
    --user-focus: rgba(15, 45, 89, 0.14);
    --user-radius: 12px;
    --user-shadow: 0 8px 28px rgba(22, 42, 72, 0.07);
}

.user-edit-page {
    background: var(--user-page-bg);
    color: var(--user-text);
    padding: 24px;
    border-radius: 16px;
    min-height: 70vh;
}

.user-edit-page * {
    box-sizing: border-box;
}

.user-edit-page .page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
}

.user-edit-page .page-title {
    color: var(--user-primary);
    font-size: 27px;
    font-weight: 750;
    margin: 0 0 6px;
}

.user-edit-page .page-subtitle {
    color: var(--user-muted);
    font-size: 14px;
    margin: 0;
}

.user-edit-page .user-card {
    background: var(--user-card-bg);
    border: 1px solid var(--user-border);
    border-radius: var(--user-radius);
    box-shadow: var(--user-shadow);
    margin-bottom: 20px;
    overflow: hidden;
}

.user-edit-page .card-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 18px 22px;
    background: var(--user-primary);
    color: #ffffff;
}

.user-edit-page .heading-icon {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.13);
    border-radius: 10px;
    font-size: 19px;
    flex-shrink: 0;
}

.user-edit-page .card-heading h3 {
    color: #ffffff;
    font-size: 17px;
    font-weight: 700;
    margin: 0;
}

.user-edit-page .card-heading p {
    color: rgba(255, 255, 255, 0.78);
    font-size: 12px;
    margin: 4px 0 0;
}

.user-edit-page .card-body {
    padding: 24px;
}

.user-edit-page .field-label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: var(--user-text);
    margin-bottom: 8px;
}

.user-edit-page .field-label .required {
    color: var(--user-danger);
}

.user-edit-page .form-control {
    width: 100%;
    min-height: 44px;
    border: 1px solid var(--user-border);
    border-radius: 8px;
    background: var(--user-input-bg);
    color: var(--user-text);
    padding: 10px 13px;
    font-size: 14px;
    box-shadow: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}

.user-edit-page .form-control:focus {
    border-color: var(--user-primary);
    box-shadow: 0 0 0 3px var(--user-focus);
    outline: none;
}

.user-edit-page select.form-control[multiple] {
    min-height: 130px;
    padding: 8px;
}

.user-edit-page .field-help {
    display: block;
    color: var(--user-muted);
    font-size: 12px;
    line-height: 1.6;
    margin-top: 7px;
}

.user-edit-page .field-group {
    margin-bottom: 22px;
}

.user-edit-page .field-group:last-child {
    margin-bottom: 0;
}

.user-edit-page .sector-summary {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 14px;
}

.user-edit-page .sector-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 11px;
    border-radius: 7px;
    background: #edf3fc;
    color: var(--user-primary);
    font-size: 12px;
    font-weight: 700;
}

.user-edit-page .blocks-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.user-edit-page .block-card {
    border: 1px solid var(--user-border);
    border-radius: 10px;
    background: var(--user-card-bg);
    overflow: hidden;
    min-width: 0;
}

.user-edit-page .block-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 13px 15px;
    background: #edf3fc;
    border-bottom: 1px solid var(--user-border);
}

.user-edit-page .block-card-header h4 {
    font-size: 14px;
    font-weight: 750;
    color: var(--user-primary);
    margin: 0;
    overflow-wrap: anywhere;
}

.user-edit-page .block-count {
    flex-shrink: 0;
    color: var(--user-muted);
    font-size: 11px;
}

.user-edit-page .block-list {
    padding: 12px 15px;
    max-height: 250px;
    overflow-y: auto;
}

.user-edit-page .block-option {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 10px;
    margin: 0 0 5px;
    border: 1px solid transparent;
    border-radius: 7px;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    color: var(--user-text);
    overflow-wrap: anywhere;
}

.user-edit-page .block-option:hover {
    background: var(--user-page-bg);
    border-color: var(--user-border);
}

.user-edit-page .block-option input {
    width: 16px;
    height: 16px;
    margin: 1px 0 0;
    accent-color: var(--user-primary);
    flex-shrink: 0;
}

.user-edit-page .block-option:has(input:checked) {
    background: var(--user-success-bg);
    border-color: #b8e6cf;
}

.user-edit-page .block-empty {
    color: var(--user-danger);
    font-size: 13px;
    padding: 14px;
    margin: 0;
}

.user-edit-page .selection-status {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    padding: 12px 15px;
    border-radius: 8px;
    background: var(--user-success-bg);
    color: var(--user-success);
    font-size: 13px;
    margin-bottom: 16px;
}

.user-edit-page .selection-status.invalid {
    background: var(--user-danger-bg);
    color: var(--user-danger);
}

.user-edit-page .alert {
    padding: 14px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 13px;
}

.user-edit-page .alert-danger {
    color: var(--user-danger);
    background: var(--user-danger-bg);
    border: 1px solid #f5c6c1;
}

.user-edit-page .form-actions {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 12px;
    padding-top: 20px;
}

.user-edit-page .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 43px;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    border: 1px solid transparent;
    transition: background 0.2s, transform 0.2s;
}

.user-edit-page .btn-primary {
    background: var(--user-primary);
    color: #ffffff;
    border-color: var(--user-primary);
}

.user-edit-page .btn-primary:hover {
    background: var(--user-primary-hover);
    color: #ffffff;
}

.user-edit-page .btn-secondary {
    background: #ffffff;
    color: var(--user-text);
    border-color: var(--user-border);
}

.user-edit-page .btn-secondary:hover {
    background: var(--user-page-bg);
}

.user-edit-page .empty-state {
    text-align: center;
    padding: 28px 16px;
    border: 1px dashed var(--user-border);
    border-radius: 10px;
    color: var(--user-muted);
    font-size: 13px;
    grid-column: 1 / -1;
}

@media (max-width: 767px) {
    .user-edit-page {
        padding: 14px;
        border-radius: 10px;
    }

    .user-edit-page .page-title {
        font-size: 22px;
    }

    .user-edit-page .card-heading {
        padding: 15px;
    }

    .user-edit-page .card-body {
        padding: 16px;
    }

    .user-edit-page .blocks-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .user-edit-page .form-actions {
        flex-direction: column-reverse;
    }

    .user-edit-page .form-actions .btn {
        width: 100%;
    }
}
</style>

<div class="user-edit-page">

    {{-- Page Header --}}
    <div class="page-header">
        <div>
            <h2 class="page-title">Edit User</h2>
            <p class="page-subtitle">
                Update user details, sector assignments and block permissions.
            </p>
        </div>

        <a href="{{ route('users.index') }}" class="btn btn-secondary">
            <span aria-hidden="true">&larr;</span> Back to Users
        </a>
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the following:</strong>
            <ul style="margin: 8px 0 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('users.update', $user->id) }}"
        method="POST"
        id="edit-user-form"
    >
        @csrf
        @method('PATCH')

        {{-- User Information --}}
        <section class="user-card">
            <div class="card-heading">
                <div class="heading-icon" aria-hidden="true">&#128100;</div>
                <div>
                    <h3>Personal Information</h3>
                    <p>Basic details of the user</p>
                </div>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label" for="name">
                                Full Name <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $user->name) }}"
                                class="form-control"
                                placeholder="Enter full name"
                                required
                            >
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label" for="email">
                                Email Address <span class="required">*</span>
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email', $user->email) }}"
                                class="form-control"
                                placeholder="Enter email address"
                                required
                            >
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label" for="cnic">
                                CNIC <span class="required">*</span>
                            </label>

                            <input
                                type="text"
                                name="cnic"
                                id="cnic"
                                value="{{ old('cnic', $user->cnic) }}"
                                class="form-control"
                                placeholder="Enter CNIC"
                                required
                            >
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label" for="roles">
                                User Roles <span class="required">*</span>
                            </label>

                            <select
                                name="roles[]"
                                id="roles"
                                class="form-control"
                                multiple
                                required
                            >
                                @foreach ($roles as $role)
                                    <option
                                        value="{{ $role }}"
                                        {{ in_array($role, old('roles', $userRole)) ? 'selected' : '' }}
                                    >
                                        {{ $role }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="field-help">
                                Hold Ctrl (Windows) or Command (Mac) to select multiple roles.
                            </small>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- Sector and Block Assignments --}}
        <section class="user-card">
            <div class="card-heading">
                <div class="heading-icon" aria-hidden="true">&#127970;</div>
                <div>
                    <h3>Sector &amp; Block Assignments</h3>
                    <p>Select sectors and assign specific blocks to this user</p>
                </div>
            </div>

            <div class="card-body">

                <div class="field-group">
                    <label class="field-label" for="town">
                        Assigned Sectors <span class="required">*</span>
                    </label>

                    <select
                        name="town[]"
                        id="town"
                        class="form-control"
                        multiple
                        required
                    >
                        @foreach ($sectors as $sector)
                            <option
                                value="{{ $sector->id }}"
                                {{ in_array((string) $sector->id, old('town', $selectedSectors), true) ? 'selected' : '' }}
                            >
                                {{ $sector->name }}
                            </option>
                        @endforeach
                    </select>

                    <small class="field-help">
                        Select the sectors this user is allowed to access.
                    </small>

                    <div class="sector-summary" id="sector-summary"></div>
                </div>

                <div class="field-group">
                    <label class="field-label">Available Blocks</label>

                    <div id="block-error" class="alert alert-danger" style="display:none;">
                        Please select at least one block for every selected sector.
                    </div>

                    <div id="block-status" class="selection-status">
                        Select a sector to view its blocks.
                    </div>

                    <div id="blocks-container" class="blocks-grid">
                        <div class="empty-state">
                            Select one or more sectors to load their blocks.
                        </div>
                    </div>

                    <small class="field-help">
                        Each selected sector must have at least one assigned block.
                    </small>
                </div>

            </div>
        </section>

        {{-- Password --}}
        <section class="user-card">
            <div class="card-heading">
                <div class="heading-icon" aria-hidden="true">&#128273;</div>
                <div>
                    <h3>Change Password</h3>
                    <p>Leave both fields empty to keep the current password</p>
                </div>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label" for="password">
                                New Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Enter new password"
                                autocomplete="new-password"
                            >

                            <small class="field-help">
                                Use at least 8 characters if changing the password.
                            </small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="field-label" for="confirm-password">
                                Confirm New Password
                            </label>

                            <input
                                type="password"
                                name="confirm-password"
                                id="confirm-password"
                                class="form-control"
                                placeholder="Confirm new password"
                                autocomplete="new-password"
                            >
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- Actions --}}
        <div class="form-actions">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                Save Changes
            </button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const allBlocks = @json($allBlocks);
    const savedBlocks = @json($savedBlocks);

    const sectorSelect = document.getElementById('town');
    const container = document.getElementById('blocks-container');
    const error = document.getElementById('block-error');
    const status = document.getElementById('block-status');
    const summary = document.getElementById('sector-summary');
    const form = document.getElementById('edit-user-form');

    if (!sectorSelect || !container || !form) {
        return;
    }

    const selectedBlocks = {};

    Object.keys(savedBlocks).forEach(function (sectorId) {
        selectedBlocks[String(sectorId)] = Array.isArray(savedBlocks[sectorId])
            ? savedBlocks[sectorId].map(String)
            : [];
    });

    // Restore old form selections after a validation error.
    const oldBlocks = @json(old('blocks', null));

    if (oldBlocks && typeof oldBlocks === 'object') {
        Object.keys(oldBlocks).forEach(function (sectorId) {
            selectedBlocks[String(sectorId)] = Array.isArray(oldBlocks[sectorId])
                ? oldBlocks[sectorId].map(String)
                : [];
        });
    }

    function getSelectedSectorIds() {
        return Array.from(sectorSelect.selectedOptions)
            .map(function (option) {
                return String(option.value);
            });
    }

    function renderSectorSummary() {
        summary.innerHTML = '';

        Array.from(sectorSelect.selectedOptions).forEach(function (option) {
            const chip = document.createElement('span');
            chip.className = 'sector-chip';
            chip.textContent = option.textContent.trim();
            summary.appendChild(chip);
        });
    }

    function validateBlocks() {
        const sectorIds = getSelectedSectorIds();

        const valid = sectorIds.length > 0 && sectorIds.every(function (sectorId) {
            return Array.isArray(selectedBlocks[sectorId]) &&
                selectedBlocks[sectorId].length > 0;
        });

        error.style.display = valid ? 'none' : 'block';

        if (sectorIds.length === 0) {
            status.classList.add('invalid');
            status.textContent = 'Please select at least one sector.';
        } else if (!valid) {
            status.classList.add('invalid');
            status.textContent = 'Select at least one block in each selected sector.';
        } else {
            status.classList.remove('invalid');
            status.textContent = 'All selected sectors have at least one assigned block.';
        }

        return valid;
    }

    function renderBlocks() {
        container.innerHTML = '';

        const sectorIds = getSelectedSectorIds();

        renderSectorSummary();

        if (sectorIds.length === 0) {
            container.innerHTML =
                '<div class="empty-state">Select one or more sectors to view their blocks.</div>';

            validateBlocks();
            return;
        }

        sectorIds.forEach(function (sectorId) {

            const sectorOption = Array.from(sectorSelect.options)
                .find(function (option) {
                    return String(option.value) === sectorId;
                });

            const sectorName = sectorOption
                ? sectorOption.textContent.trim()
                : 'Sector ' + sectorId;

            const blocks = allBlocks.filter(function (block) {
                return String(block.sector_id) === sectorId;
            });

            const group = document.createElement('div');
            group.className = 'block-card';

            const header = document.createElement('div');
            header.className = 'block-card-header';

            const title = document.createElement('h4');
            title.textContent = sectorName;

            const count = document.createElement('span');
            count.className = 'block-count';

            header.appendChild(title);
            header.appendChild(count);
            group.appendChild(header);

            const list = document.createElement('div');
            list.className = 'block-list';

            if (blocks.length === 0) {
                const message = document.createElement('p');
                message.className = 'block-empty';
                message.textContent = 'No blocks available for this sector.';
                list.appendChild(message);
            }

            blocks.forEach(function (block) {
                const label = document.createElement('label');
                label.className = 'block-option';

                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.name = 'blocks[' + sectorId + '][]';
                checkbox.value = String(block.id);

                checkbox.checked = (
                    selectedBlocks[sectorId] || []
                ).includes(String(block.id));

                const text = document.createElement('span');
                text.textContent = block.name;

                checkbox.addEventListener('change', function () {
                    selectedBlocks[sectorId] = Array.from(
                        list.querySelectorAll('input[type="checkbox"]:checked')
                    ).map(function (input) {
                        return input.value;
                    });

                    updateCount();
                    validateBlocks();
                });

                label.appendChild(checkbox);
                label.appendChild(text);
                list.appendChild(label);
            });

            function updateCount() {
                const total = list.querySelectorAll(
                    'input[type="checkbox"]'
                ).length;

                const checked = list.querySelectorAll(
                    'input[type="checkbox"]:checked'
                ).length;

                count.textContent = checked + ' / ' + total + ' selected';
            }

            group.appendChild(list);
            container.appendChild(group);

            updateCount();
        });

        validateBlocks();
    }

    sectorSelect.addEventListener('change', renderBlocks);

    form.addEventListener('submit', function (event) {
        if (!validateBlocks()) {
            event.preventDefault();

            error.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    });

    renderBlocks();
});
</script>

@endsection
