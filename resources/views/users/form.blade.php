@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">{{ isset($user) ? 'Edit User' : 'Create User' }}</h2>

    <form id="userForm" method="POST" 
          action="{{ isset($user) ? route('users.update', $user->id) : route('users.store') }}">
        @csrf
        @if(isset($user)) @method('PUT') @endif

        <x-form-input label="First Name" name="first_name" value="{{ $user->first_name ?? '' }}" />
        <x-form-input label="Last Name" name="last_name" value="{{ $user->last_name ?? '' }}" />
        <x-form-input label="Email" name="email" type="email" value="{{ $user->email ?? '' }}" />
        <x-form-input label="Password {{ isset($user) ? '(Leave blank to keep current)' : '' }}" 
                      name="password" type="password" />
        <x-form-input label="Confirm Password" name="password_confirmation" type="password" />

        <button type="submit" class="btn btn-success" id="submitBtn">{{ isset($user) ? 'Update' : 'Save' }}</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<!-- Toast -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1080">
    <div id="toast" class="toast align-items-center text-white bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function() {
    const toastEl = new bootstrap.Toast(document.getElementById('toast'));

    $('#userForm').on('submit', function(e) {
        e.preventDefault();
        let form = $(this);
        let url = form.attr('action');

        $('#submitBtn').prop('disabled', true);
        form.find('span.error-text').text('');

        $.ajax({
            url: url,
            type: 'POST',
            data: new FormData(this),
            contentType: false,
            processData: false,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(res) {
                $('#toast').removeClass('bg-danger').addClass('bg-success');
                $('#toastMessage').text(res.message);
                toastEl.show();
                setTimeout(() => { window.location.href = "{{ route('users.index') }}"; }, 1200);
            },
            error: function(err) {
                $('#submitBtn').prop('disabled', false);
                if(err.status === 422) {
                    const errors = err.responseJSON.errors;
                    $.each(errors, function(key, value){
                        form.find('span.'+key+'_error').text(value[0]);
                    });
                } else {
                    $('#toast').removeClass('bg-success').addClass('bg-danger');
                    $('#toastMessage').text('Something went wrong');
                    toastEl.show();
                }
            }
        });
    });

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
                $('#deleteToast').removeClass('bg-danger').addClass('bg-success');
                $('#deleteToastMessage').text(res.message || 'User deleted successfully');
                toastEl.show();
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
            url: '/users/' + userId + '/toggleStatus', // make sure this route exists
            type: 'POST',
            data: {_token:'{{ csrf_token() }}'},
            success: function(res){
                // Update button color & text immediately
                if(res.status == 1){
                    btn.removeClass('btn-secondary').addClass('btn-success').text('Active');
                } else {
                    btn.removeClass('btn-success').addClass('btn-secondary').text('Inactive');
                }

                // Show toast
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

    $('input').on('input', function() {
        $(this).next('span.error-text').text('');
    });
});
</script>
@endpush
