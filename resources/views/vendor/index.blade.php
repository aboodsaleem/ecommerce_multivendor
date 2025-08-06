@extends('vendor.vendor_Dashboard')
@section('vendor')

@php
    $status = Auth::user()->status;
@endphp

@if($status != 'active')
    {{-- Alert message for inactive account --}}
<div class="container mt-5" style="max-width: 500px;">
  <div class="card border-success shadow-sm rounded-3">
    <div class="card-body d-flex align-items-center">
      <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" stroke="green" stroke-width="2" viewBox="0 0 24 24" class="me-3">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
      </svg>
      <div>
        <h4 class="text-success fw-bold mb-2">Your Vendor Account is notActive</h4>
        <p class="mb-0 text-secondary">Please wait while the admin reviews and approves your account.</p>
      </div>
    </div>
  </div>
</div>

@else
    {{-- Full dashboard content for active vendor --}}
    <div class="page-content p-6 bg-gray-100 min-h-screen">

        {{-- Account status message --}}
<div class="container mt-5" style="max-width: 500px;">
  <div class="card border-success shadow-sm rounded-3">
    <div class="card-body d-flex align-items-center">
      <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" stroke="green" stroke-width="2" viewBox="0 0 24 24" class="me-3">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
      </svg>
      <div>
        <h4 class="text-success fw-bold mb-2">Your Vendor Account is Active</h4>
        <p class="mb-0 text-secondary">You can now manage products, view orders, and access full dashboard features.</p>
      </div>
    </div>
  </div>
</div>


        {{-- Dashboard stats --}}
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4 mt-8 g-4">
            <div class="col">
                <div class="card radius-10 bg-gradient-deepblue">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 text-white">9526</h5>
                            <div class="ms-auto">
                                <i class='bx bx-cart fs-3 text-white'></i>
                            </div>
                        </div>
                        <div class="progress my-3 bg-light-transparent" style="height:3px;">
                            <div class="progress-bar bg-white" role="progressbar" style="width: 55%"></div>
                        </div>
                        <div class="d-flex align-items-center text-white">
                            <p class="mb-0">Total Orders</p>
                            <p class="mb-0 ms-auto">+4.2% <i class='bx bx-up-arrow-alt'></i></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card radius-10 bg-gradient-orange">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 text-white">$8323</h5>
                            <div class="ms-auto">
                                <i class='bx bx-dollar fs-3 text-white'></i>
                            </div>
                        </div>
                        <div class="progress my-3 bg-light-transparent" style="height:3px;">
                            <div class="progress-bar bg-white" role="progressbar" style="width: 55%"></div>
                        </div>
                        <div class="d-flex align-items-center text-white">
                            <p class="mb-0">Total Revenue</p>
                            <p class="mb-0 ms-auto">+1.2% <i class='bx bx-up-arrow-alt'></i></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card radius-10 bg-gradient-ohhappiness">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 text-white">6200</h5>
                            <div class="ms-auto">
                                <i class='bx bx-group fs-3 text-white'></i>
                            </div>
                        </div>
                        <div class="progress my-3 bg-light-transparent" style="height:3px;">
                            <div class="progress-bar bg-white" role="progressbar" style="width: 55%"></div>
                        </div>
                        <div class="d-flex align-items-center text-white">
                            <p class="mb-0">Visitors</p>
                            <p class="mb-0 ms-auto">+5.2% <i class='bx bx-up-arrow-alt'></i></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card radius-10 bg-gradient-ibiza">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <h5 class="mb-0 text-white">5630</h5>
                            <div class="ms-auto">
                                <i class='bx bx-envelope fs-3 text-white'></i>
                            </div>
                        </div>
                        <div class="progress my-3 bg-light-transparent" style="height:3px;">
                            <div class="progress-bar bg-white" role="progressbar" style="width: 55%"></div>
                        </div>
                        <div class="d-flex align-items-center text-white">
                            <p class="mb-0">Messages</p>
                            <p class="mb-0 ms-auto">+2.2% <i class='bx bx-up-arrow-alt'></i></p>
                        </div>
                    </div>
                </div>
            </div>
        </div><!--end row-->

        {{-- Orders summary table --}}
        <div class="card radius-10 mt-8">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div>
                        <h5 class="mb-0">Orders Summary</h5>
                    </div>
                    <div class="font-22 ms-auto"><i class="bx bx-dots-horizontal-rounded"></i></div>
                </div>
                <hr>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order ID</th>
                                <th>Product</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#897656</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="recent-product-img">
                                            <img src="{{ asset('adminbackend/assets/images/icons/chair.png') }}" alt="">
                                        </div>
                                        <div class="ms-2">
                                            <h6 class="mb-1 font-14">Light Blue Chair</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Brooklyn Zeo</td>
                                <td>12 Jul 2020</td>
                                <td>$64.00</td>
                                <td>
                                    <div class="badge rounded-pill bg-light-info text-info w-100">In Progress</div>
                                </td>
                                <td>
                                    <div class="d-flex order-actions">
                                        <a href="javascript:;" class=""><i class="bx bx-cog"></i></a>
                                        <a href="javascript:;" class="ms-4"><i class="bx bx-down-arrow-alt"></i></a>
                                    </div>
                                </td>
                            </tr>
                            {{-- Add more rows as needed --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endif

@endsection
