@extends('admin.layouts.app')

@section('content')
<style>
.status-form {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
}

.status-switch {
    position: relative;
    display: inline-block;
    width: 46px;
    height: 24px;
    margin: 0;
    flex-shrink: 0;
}

.status-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.status-slider {
    position: absolute;
    cursor: pointer;
    inset: 0;
    background-color: #dc3545;
    border-radius: 24px;
    transition: 0.3s;
}

.status-slider::before {
    content: "";
    position: absolute;
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    border-radius: 50%;
    transition: 0.3s;
}

.status-switch input:checked + .status-slider {
    background-color: #28a745;
}

.status-switch input:checked + .status-slider::before {
    transform: translateX(22px);
}

.status-switch input:disabled + .status-slider {
    opacity: 0.5;
    cursor: not-allowed;
}
</style>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Admin Management</h3>
            <p class="text-muted mb-0">
                Manage administrator accounts and individual permissions.
            </p>
        </div>

        <a href="{{ route('admin.management.create') }}"
           class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> Add New Admin
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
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

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Administrator List</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr>
                        <th width="70">ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Assigned Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($admins as $admin)
                        @php
                            $isSuperAdmin = $admin->hasRole('super_admin');
                            $isCurrentAdmin = $admin->id == auth('admin')->id();
                        @endphp

                        <tr>
                            <td>{{ $admin->id }}</td>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>

                            <td>
                                @forelse($admin->roles as $role)
                                    <span class="badge badge-info mr-1">
                                        {{ $role->display_name ?? $role->name }}
                                    </span>
                                @empty
                                    <span class="text-muted">No role assigned</span>
                                @endforelse
                            </td>

                            <td>
                                @if($admin->status === 'active')
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-danger">Inactive</span>
                                @endif

                                <form
                                    action="{{ route('admin.management.status', $admin->id) }}"
                                    method="POST"
                                    class="status-form mt-2">

                                    @csrf
                                    @method('PATCH')

                                    <label class="status-switch">
                                        <input
                                            type="checkbox"
                                            {{ $admin->status === 'active' ? 'checked' : '' }}
                                            {{ $isCurrentAdmin || $isSuperAdmin ? 'disabled' : '' }}
                                            onchange="if(confirm('Change this admin status?')) { this.form.submit(); } else { this.checked = !this.checked; }">

                                        <span class="status-slider"></span>
                                    </label>

                                    <small class="text-muted">
                                        Toggle status
                                    </small>
                                </form>
                            </td>

                            <td>
                                @if(!$isSuperAdmin)
                                    <a
                                        href="{{ route('admin.management.permissions.edit', $admin->id) }}"
                                        class="btn btn-sm btn-primary">
                                        <i class="fas fa-user-shield mr-1"></i>
                                        Manage Permissions
                                    </a>
                                @else
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-secondary"
                                        disabled>
                                        <i class="fas fa-lock mr-1"></i>
                                        Super Admin Protected
                                    </button>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                No admin accounts found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $admins->links() }}
        </div>
    </div>
</div>
@endsection
