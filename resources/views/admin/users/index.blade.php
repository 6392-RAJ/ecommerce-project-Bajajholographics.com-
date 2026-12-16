@extends('admin.layouts.app')

@section('content')
<style>
    nav[role="navigation"] svg,
    .pagination svg {
        width: 16px !important;
        height: 16px !important;
        max-width: 16px !important;
        max-height: 16px !important;
        display: inline-block !important;
    }

    nav[role="navigation"] a,
    nav[role="navigation"] span {
        align-items: center;
    }
</style>
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h3 class="mb-2">User Management</h3>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.users.export', ['search' => $search]) }}"
               class="btn btn-success">
                <i class="fas fa-file-excel"></i> Download Excel
            </a>

            <a href="{{ route('admin.users.create') }}"
               class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Create User
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            {{-- Search Box --}}
            <form method="GET"
                  action="{{ route('admin.users.index') }}"
                  class="mb-3">

                <div class="row g-2">
                    <div class="col-md-5">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search name, email, phone or state..."
                               value="{{ $search }}">
                    </div>

                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>

                    <div class="col-auto">
                        <a href="{{ route('admin.users.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>State</th>
                            <th>Joining Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $users->firstItem() + $loop->index }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone }}</td>
                                <td>{{ $user->state }}</td>
                                <td>
                                    {{ $user->created_at
                                        ? $user->created_at->format('d-m-Y')
                                        : '' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    No users found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

           <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">

                <small class="text-muted">
                    Showing {{ $users->firstItem() ?? 0 }}
                    to {{ $users->lastItem() ?? 0 }}
                    of {{ $users->total() }} users
                </small>
            
                <div class="users-pagination">
                    {{ $users->links('pagination::bootstrap-5') }}
                </div>
            
            </div>

        </div>
    </div>
</div>
@endsection