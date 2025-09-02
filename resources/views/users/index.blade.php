@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Users</h2>

    <div class="mb-3 text-end">
        <a href="{{ route('users.create') }}" class="btn btn-primary">Create User</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->first_name }}</td>
                    <td>{{ $user->last_name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <button class="btn btn-sm {{ $user->is_active ? 'btn-success' : 'btn-secondary' }} ms-2 toggleStatusBtn" 
                                data-id="{{ $user->id }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </button>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                        <a href="{{ route('users.destroy', $user->id) }}" class="btn btn-sm btn-danger deleteBtn">Delete</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Pagination + total records -->
        <div class="px-3">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1080">
    <div id="deleteToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="deleteToastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

@endsection

@section('scripts')
@push('scripts')
<script>
$(document).ready(function(){
    const toastEl = new bootstrap.Toast(document.getElementById('deleteToast'));

    // AJAX delete
    $(document).on('click', '.deleteBtn', function(e){
        e.preventDefault();
        if(!confirm('Are you sure you want to delete this user?')) return;

        let url = $(this).attr('href');

        $.ajax({
            url: url,
            type: 'POST',
            data: {_method:'DELETE', _token:'{{ csrf_token() }}'},
            success: function(res){
                // Show success toast
                $('#deleteToast').removeClass('bg-danger').addClass('bg-success');
                $('#deleteToastMessage').text(res.message || 'User deleted successfully');
                toastEl.show();

                // Optional: remove row without page reload
                setTimeout(() => { location.reload(); }, 1000);
            },
            error: function(err){
                $('#deleteToast').removeClass('bg-success').addClass('bg-danger');
                $('#deleteToastMessage').text('Something went wrong');
                toastEl.show();
            }
        });
    });

    // AJAX toggle Active/Inactive
    $(document).on('click', '.toggleStatusBtn', function(){
        let btn = $(this);
        let userId = btn.data('id');

        $.ajax({
            url: '/users/' + userId + '/toggle-status', // your route
            type: 'POST',
            data: {_token:'{{ csrf_token() }}'},
            success: function(res){
                if(res.status == 1){
                    btn.removeClass('btn-secondary').addClass('btn-success').text('Active');
                } else {
                    btn.removeClass('btn-success').addClass('btn-secondary').text('Inactive');
                }

                $('#deleteToast').removeClass('bg-danger').addClass('bg-success');
                $('#deleteToastMessage').text(res.success || 'Status updated');
                toastEl.show();
            },
            error: function(err){
                $('#deleteToast').removeClass('bg-success').addClass('bg-danger');
                $('#deleteToastMessage').text('Something went wrong');
                toastEl.show();
            }
        });
    });
});
</script>
@endpush
@endsection
