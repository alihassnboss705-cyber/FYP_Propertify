@extends('admin.admin_dashboard')
@section('admin')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>

<div class="page-content">
    <div class="row profile-body">
        <div class="col-md-12 col-xl-12 middle-wrapper">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Add Post</h6>
                    <form method="POST" action="{{ route('store.post') }}" class="forms-sample" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Post Title</label>
                                    <input type="text" name="post_title" class="form-control @error('post_title') is-invalid @enderror" placeholder="Enter post title">
                                    @error('post_title')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group mb-3">
                                    <label class="form-label">Blog Category</label>
                                    <select name="blogcat_id" class="form-select">
                                        <option selected disabled>Select Category</option>
                                        @foreach($blogcat as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                                        @endforeach
                                    </select>
                                    @error('blogcat_id')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Short Description</label>
                            <textarea name="short_descp" class="form-control @error('short_descp') is-invalid @enderror" rows="3" placeholder="Write a short description"></textarea>
                            @error('short_descp')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Long Description</label>
                            <textarea name="long_descp" class="form-control @error('long_descp') is-invalid @enderror" rows="10" placeholder="Write the full post"></textarea>
                            @error('long_descp')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Post Tags</label>
                            <input name="post_tags" class="form-control @error('post_tags') is-invalid @enderror" id="tags" value="Realestate," placeholder="Enter tags">
                            @error('post_tags')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Post Photo</label>
                            <input class="form-control @error('post_image') is-invalid @enderror" name="post_image" type="file" id="image">
                            @error('post_image')
                            <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <img id="showImage" class="wd-80 rounded-circle" src="{{ url('upload/no_image.jpg') }}" alt="profile">
                        </div>

                        <button type="submit" class="btn btn-primary me-2">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#image').change(function (e) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#showImage').attr('src', e.target.result);
            }
            reader.readAsDataURL(e.target.files[0]);
        });
    });
</script>

@endsection
