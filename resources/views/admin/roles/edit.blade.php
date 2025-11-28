@extends('admin.template.layout')
@section('content')
<div class="card mb-5">
    <div class="card-header">
        <h5 class="mb-0">Edit Role</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Role Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $role->name) }}" required>
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="mb-2">Assign Permissions</label>
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="selectAllPermissions" onclick="toggleAllPermissions(this)">
                    <label class="form-check-label" for="selectAllPermissions">Select All</label>
                </div>
                <div class="permissions-list">
                    @php
                        $rolePermissions = $role->permissions->pluck('name')->toArray();
                        $permissions = \Spatie\Permission\Models\Permission::all();
                    @endphp
                    @foreach($permissions as $permission)
                        <div class="row mx-0 mb-2 align-items-center">
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm_{{ $permission->id }}" {{ in_array($permission->name, $rolePermissions) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>

<style>
.permissions-list .row {
    border-bottom: 1px solid #f0f0f0;
    padding-bottom: 0.25rem;
    margin-bottom: 0.25rem;
}
.permissions-list .row:last-child {
    border-bottom: 0;
}
.form-check-input {
    margin-right: 0.75rem;
}
</style>

<script>
function toggleAllPermissions(source) {
    let checkboxes = document.querySelectorAll('.permission-checkbox');
    for (let i = 0; i < checkboxes.length; i++) {
        checkboxes[i].checked = source.checked;
    }
}
</script>
@endsection
