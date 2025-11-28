@extends('admin.template.layout')
@section('content')
<div class="card mb-5">
    <div class="card-header">
        @can('roles-create')
        <a href="{{ route('admin.roles.create') }}" class="btn-custom btn mr-2 mt-2 mb-2">
            <i class="fa-solid fa-plus"></i> Create Role
        </a>
        @endcan
    </div>
    <div class="card-body">
        <table class="table table-condensed table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    @if(auth()->user()->can('roles-edit') || auth()->user()->can('roles-delete'))
                    <th>Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($roles as $i => $role)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $role->name }}</td>
                    <td>
                        @if(!in_array($role->id, [2,4]))
                        @can('roles-edit')
                        <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        @endcan
                        @can('roles-delete')
                        <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                        @endcan
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
