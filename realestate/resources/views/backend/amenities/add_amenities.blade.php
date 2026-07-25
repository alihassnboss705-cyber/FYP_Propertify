@extends('admin.admin_dashboard')
@section('admin')

<!-- Ensure the script tag is closed properly -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

<div class="page-content">
    <div class="row profile-body">
         
        <!-- middle wrapper start -->
        <div class="col-md-12 col-xl-12 middle-wrapper">
            <div class="row">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Add Property Amenities</h6>

                        <form id= "myForm" method="POST" action="{{ route('store.amenitie') }}" class="forms-sample">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="amenitis_name" class="form-label">Amenities Name</label>
                                <input type="text" name="amenitis_name" class="form-control @error('amenitis_name') is-invalid @enderror" id="amenitis_name" >
                                @error('amenitis_name')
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


<script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                amenitis_name: {
                    required : true,
                }, 
                
            },
            messages :{
                amenitis_name: {
                    required : 'Please Enter Amenities Name',
                }, 
                 

            },
            errorElement : 'span', 
            errorPlacement: function (error,element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight : function(element, errorClass, validClass){
                $(element).addClass('is-invalid');
            },
            unhighlight : function(element, errorClass, validClass){
                $(element).removeClass('is-invalid');
            },
        });
    });
    
</script>
@endsection
