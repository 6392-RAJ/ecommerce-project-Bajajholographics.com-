@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Manage Permissions</h3>
            <p class="text-muted mb-0">
                Admin: {{ $admin->name }} ({{ $admin->email }})
            </p>
        </div>

        <a href="{{ route('admin.management.index') }}"
           class="btn btn-secondary">
            Back to Admin List
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.management.permissions.update', $admin->id) }}">
        @csrf
        @method('PUT')

        @forelse($permissions as $module => $modulePermissions)
            <div class="card mb-3">
                <div class="card-header">
                    <strong>{{ ucwords(str_replace(['-', '_'], ' ', $module)) }}</strong>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>Permission</th>
                                    <th class="text-center">Allow</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($modulePermissions as $permission)
                                    <tr>
                                        <td>
                                            {{ $permission->label ?: $permission->name }}
                                            <small class="text-muted d-block">
                                                {{ $permission->name }}
                                            </small>
                                        </td>

                                        <td class="text-center">
                                            <input
                                                type="checkbox"
                                                name="permission_ids[]"
                                                value="{{ $permission->id }}"
                                                {{ in_array($permission->id, old('permission_ids', $selectedPermissions)) ? 'checked' : '' }}
                                            >
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-warning">
                No permissions found. Add the required module permissions first.
            </div>
        @endforelse

        <button type="submit" class="btn btn-primary">
            Save Permissions
        </button>

        <a href="{{ route('admin.management.index') }}"
           class="btn btn-light">
            Cancel
        </a>
    </form>
</div>
@endsection
