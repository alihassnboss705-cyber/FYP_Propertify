@extends('admin.admin_dashboard')
@section('admin')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

<div class="page-content">
    <div class="row profile-body">
        <div class="col-md-8 col-xl-8 middle-wrapper">
            <div class="row">
                <div class="card">
                    <div class="card-body">
                    <h6 class="card-title">Add Admin</h6>
<form id="myForm" method="POST" action="{{ route('store.admin') }}" class="forms-sample">
    @csrf
    <div class="form-group mb-3">
        <label for="username" class="form-label">Admin User Name</label>
        <input type="text" name="username" class="form-control" id="username">
        @error('username')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group mb-3">
        <label for="name" class="form-label">Admin Name</label>
        <input type="text" name="name" class="form-control" id="name">
        @error('name')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group mb-3">
        <label for="email" class="form-label">Admin Email</label>
        <input type="email" name="email" class="form-control" id="email">
        @error('email')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group mb-3">
        <label for="phone" class="form-label">Admin Phone</label>
        <input type="text" name="phone" class="form-control" id="phone">
        @error('phone')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group mb-3">
        <label for="address" class="form-label">Admin Address</label>
        <input type="text" name="address" class="form-control" id="address">
        @error('address')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group mb-3">
        <label for="password" class="form-label">Admin Password</label>
        <input type="password" name="password" class="form-control" id="password" placeholder="Must be at least 10 characters and contain multiple words">
        @error('password')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group mb-3">
        <label for="roles" class="form-label">Role Name</label>
        <select name="roles" class="form-select" id="roles">
            <option selected="" disabled="">Select Role</option>
            @foreach($roles as $role)
                <option value="{{ $role->id }}">{{ $role->name }}</option>
            @endforeach
        </select>
        @error('roles')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary me-2">
        Save Changes
        <span id="spinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
    </button>
</form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
