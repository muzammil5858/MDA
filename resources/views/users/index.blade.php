
@extends('layouts.apprp')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <h2 class="mb-2">Users Management</h2>

        <a href="{{ route('users.create') }}" class="btn btn-success mb-2">
            Create New User
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead style="background-color: #0f2d59; color: white;">
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Roles</th>
                        <th style="min-width: 210px;">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($data as $key => $user)
                        <tr>
                            <td>{{ $data->firstItem() + $key }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @forelse ($user->getRoleNames() as $role)
                                    <span class="badge badge-success">
                                        {{ $role }}
                                    </span>
                                @empty
                                    <span class="text-muted">No Role</span>
                                @endforelse
                            </td>
                            <td>
                                <a href="{{ route('users.show', $user->id) }}"
                                   class="btn btn-sm btn-info">
                                    Show
                                </a>

                                <a href="{{ route('users.edit', $user->id) }}"
                                   class="btn btn-sm btn-primary">
                                    Edit
                                </a>

                                <form action="{{ route('users.destroy', $user->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($data->hasPages())
            <div class="card-footer">
                {{ $data->links() }}
            </div>
        @endif
    </div>

</div>
@endsection

