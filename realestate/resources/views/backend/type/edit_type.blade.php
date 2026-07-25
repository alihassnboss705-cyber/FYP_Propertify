@extends('admin.admin_dashboard')
@section('admin')

<!-- Ensure the script tag is closed properly -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

<div class="page-content">
    <div class="row profile-body">
         
        <!-- middle wrapper start -->
        <div class="col-md-8 col-xl-8 middle-wrapper">
            <div class="row">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Edit Property Type</h6>

                        <form method="POST" action="{{ route('update.type') }}" class="forms-sample">
                            @csrf

                            <input type="hidden" name="id" value="{{ $types->id}}">

                            <div class="mb-3">
                                <label for="type_name" class="form-label">Type Name</label>
                                <input type="text" name="type_name" class="form-control @error('type_name') is-invalid @enderror" id="type_name" value="{{ $types->type_name}}">
                                @error('type_name')
            <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="type_icon" class="form-label">Type Icon</label>
                                <input type="text" name="type_icon" class="form-control @error('type_icon') is-invalid @enderror" id="type_icon" value="{{ $types->type_icon}}">
                                @error('type_icon')
            <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            

                             
                            <button type="submit" class="btn btn-primary me-2">Save changes</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- middle wrapper end -->
        <!-- right wrapper start -->
        <!-- right wrapper end -->
    </div>
</div>

<script type="text/javascript">
$(document).ready(function(){
    $('#image').change(function(e){
        var reader = new FileReader();
        reader.onload = function(e){
            $('#showImage').attr('src', e.target.result);
        }
        reader.readAsDataURL(e.target.files[0]);
    });
});
</script>

@endsection
