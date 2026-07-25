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

			<h6 class="card-title">Reply Comment   </h6>

			<form method="POST" action="{{ route('reply.message') }}" class="forms-sample">
    @csrf

    <input type="hidden" name="id" value="{{ $comment->id }}">
    <input type="hidden" name="user_id" value="{{ $comment->user_id }}">
    <input type="hidden" name="post_id" value="{{ $comment->post_id }}">

    <!-- Display the user name -->
    <div class="mb-3">
        <label for="userName" class="form-label">User Name:</label>
        <code> {{ $comment['user']['name'] }} </code>
    </div>

    <!-- Display the post title -->
    <div class="mb-3">
        <label for="postTitle" class="form-label">Post Title:</label>
        <code> {{ $comment['post']['post_title'] }} </code>
    </div>

    <!-- Display the original subject -->
    <div class="mb-3">
        <label for="originalSubject" class="form-label">Subject:</label>
        <code>{{ $comment->subject }}</code>
    </div>

    <!-- Display the original message -->
    <div class="mb-3">
        <label for="originalMessage" class="form-label">Message:</label>
        <code> {{ $comment->message }} </code>
    </div>

    <!-- New Subject Input -->
    <div class="mb-3">
        <label for="subject" class="form-label">Subject</label>
        <input type="text" name="subject" class="form-control" id="subject" placeholder="Enter the subject of your reply" required>
        @error('subject')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <!-- New Message Input (textarea for longer content) -->
    <div class="mb-3">
        <label for="message" class="form-label">Message</label>
        <textarea name="message" class="form-control" id="message" rows="4" placeholder="Enter your reply here" required></textarea>
        @error('message')
        <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <!-- Submit button -->
    <button type="submit" class="btn btn-primary me-2">Reply Comment</button>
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



@endsection