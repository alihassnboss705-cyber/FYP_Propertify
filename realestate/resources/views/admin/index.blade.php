@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">

    <div class="d-flex justify-content-between align-items-center flex-wrap grid-margin">
        <div>
            <h4 class="mb-3 mb-md-0">Welcome to Dashboard</h4>
        </div>
        <div class="d-flex align-items-center flex-wrap text-nowrap">
            <div class="input-group flatpickr wd-200 me-2 mb-2 mb-md-0" id="dashboardDate">
                <span class="input-group-text input-group-addon bg-transparent border-primary" data-toggle>
                    <i data-feather="calendar" class="text-primary"></i>
                </span>
                <input type="text" class="form-control bg-transparent border-primary" placeholder="Select date" data-input>
            </div>
        </div>
    </div>

    <div class="row">
    <!-- New Subscribers Card -->
    <div class="col-12 col-md-3 col-lg-3 stretch-card">
        <div class="card text-center">
            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                <h6 class="card-title mb-2">New Subscribers</h6>
                <h3 class="mb-0">{{ $newCustomers }}</h3>
            </div>
        </div>
    </div>

    <!-- Total Properties Card -->
    <div class="col-12 col-md-3 col-lg-3 stretch-card">
        <div class="card text-center">
            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                <h6 class="card-title mb-2">Total Properties</h6>
                <h3 class="mb-0">{{ $totalProperties }}</h3>
            </div>
        </div>
    </div>

    <!-- Active Properties Card -->
    <div class="col-12 col-md-3 col-lg-3 stretch-card">
        <div class="card text-center">
            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                <h6 class="card-title mb-2">Active Properties</h6>
                <h3 class="mb-0">{{ $activeProperties }}</h3>
            </div>
        </div>
    </div>

    <!-- Inactive Properties Card -->
    <div class="col-12 col-md-3 col-lg-3 stretch-card">
        <div class="card text-center">
            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                <h6 class="card-title mb-2">Inactive Properties</h6>
                <h3 class="mb-0">{{ $inactiveProperties }}</h3>
            </div>
        </div>
    </div>
</div>

 <!-- row -->
  <br>


    <div class="row">
        <div class="col-lg-5 col-xl-4 grid-margin grid-margin-xl-0 stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-baseline mb-2">
                        <h6 class="card-title mb-0">Inbox</h6>
                        <div class="dropdown mb-2"></div>
                    </div>
                    <div class="d-flex flex-column">
                    @foreach($usermsg as $msg)
    <a href="{{ route('admin.message.details', $msg->id) }}" class="d-flex align-items-center mb-3">
        <div class="me-3">
            <img src="{{ !empty($msg['user']['photo']) 
                        ? url('upload/' . ($msg['user']['role'] === 'agent' ? 'agent_images/' : 'user_images/') . $msg['user']['photo']) 
                        : url('upload/no_image.jpg') }}" 
                 class="rounded-circle wd-35" alt="{{ $msg['user']['role'] }}">
        </div>
        <div class="w-100">
            <div class="d-flex justify-content-between">
                <h6 class="text-body mb-2">{{ $msg['user']['name'] }}</h6>
                <p class="text-muted tx-12">{{ $msg->created_at->format('l M d') }}</p>
            </div>
            <p class="text-muted tx-13">{{ $msg->message }}</p>
        </div>
    </a>
@endforeach

                    </div>
                </div>
            </div>
        </div>      
        <div class="col-lg-7 col-xl-8 stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-baseline mb-2">
                        <h6 class="card-title mb-0">Projects</h6>
                        <div class="dropdown mb-2"></div>
                    </div>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Project Title</th>
                                    <th>Category</th>
                                    <th>Project Image</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($post as $key => $item)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $item->post_title }}</td>
                                        <td>{{ $item['cat']['category_name'] }}</td>
                                        <td><img src="{{ asset($item->post_image) }}" class="img-fluid" style="width:70px;height: 40px;"></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div> 
            </div>
        </div>
    </div> <!-- row -->

</div>

@endsection
