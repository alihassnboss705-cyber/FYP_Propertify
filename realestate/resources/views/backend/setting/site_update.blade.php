@extends('admin.admin_dashboard')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

<div class="page-content">
    <div class="row profile-body">
        <!-- left wrapper start -->
        <!-- left wrapper end -->
        <!-- middle wrapper start -->
        <div class="col-md-8 col-xl-8 middle-wrapper">
            <div class="row">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Update Site Setting</h6>

                        <form id="myForm" method="POST" action="{{ route('update.site.setting') }}" class="forms-sample" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $sitesetting->id }}">

                            <div class="form-group mb-3">
                                <label for="support_phone" class="form-label">Support Phone</label>
                                <input type="text" name="support_phone" class="form-control @error('support_phone') is-invalid @enderror" value="{{ $sitesetting->support_phone }}" >
                                @error('support_phone')
                                    <div class="post_title">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="company_address" class="form-label">Company Address</label>
                                <input type="text" name="company_address" class="form-control @error('company_address') is-invalid @enderror" value="{{ $sitesetting->company_address }}" >
                                @error('company_address')
                                    <div class="post_title">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ $sitesetting->email }}" >
                                @error('email')
                                    <div class="post_title">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="facebook" class="form-label">Facebook</label>
                                <input type="text" name="facebook" class="form-control @error('facebook') is-invalid @enderror" value="{{ $sitesetting->facebook }}" >
                                @error('facebook')
                                    <div class="post_title">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="twitter" class="form-label">Twitter</label>
                                <input type="text" name="twitter" class="form-control @error('twitter') is-invalid @enderror" value="{{ $sitesetting->twitter }}" >
                                @error('twitter')
                                    <div class="post_title">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="copyright" class="form-label">Copyright</label>
                                <input type="text" name="copyright" class="form-control @error('copyright') is-invalid @enderror" value="{{ $sitesetting->copyright }}" >
                                @error('copyright')
                                    <div class="post_title">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="logo" class="form-label">Logo</label>
                                <input class="form-control @error('logo') is-invalid @enderror" name="logo" type="file" id="logoImage">
                                @error('logo')
                                    <div class="post_title">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="showImage" class="form-label">Current Logo</label>
                                <img id="showLogo" class="wd-80 rounded-circle" src="{{ asset($sitesetting->logo) }}" alt="Logo">
                            </div>
                            <div class="mb-3">
                                <label for="banner" class="form-label">Banner image</label>
                                <input class="form-control @error('banner') is-invalid @enderror" name="banner" type="file" id="bannerImage">

                                @error('banner')
                                    <div class="post_title">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="showImage" class="form-label">Current Banner</label>
                                <img id="showBanner" class="wd-80 rounded-circle" src="{{ asset($sitesetting->banner) }}" alt="Banner">
                            </div>


                            <button type="submit" class="btn btn-primary me-2">Save Changes</button>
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
    $(document).ready(function() {
    $('#logoImage').change(function(e) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#showLogo').attr('src', e.target.result);
        }
        reader.readAsDataURL(e.target.files[0]);
    });
    $('#bannerImage').change(function(e) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#showBanner').attr('src', e.target.result);
        }
        reader.readAsDataURL(e.target.files[0]);
    });
});

</script>

@endsection
