<div class="tab-content account dashboard-content pl-50">

    {{-- ✅ تبويب لوحة التحكم --}}
    <div class="tab-pane fade active show" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">Hello {{ Auth::user()->name }}</h3><br>
                <img id="showImage" src="{{ asset($userData->photo ?? 'upload/user_images/no_image.jpg') }}" alt="User" class="rounded-circle p-1 bg-primary" width="110">
            </div>
            <div class="card-body">
                <p>
                    From your account dashboard, you can easily check &amp; view your <a href="#">recent orders</a>,<br />
                    manage your <a href="#">shipping and billing addresses</a> and <a href="#">edit your password and account details.</a>
                </p>
            </div>
        </div>
    </div>

    {{-- ✅ تبويب الطلبات --}}
    <div class="tab-pane fade" id="orders" role="tabpanel" aria-labelledby="orders-tab">
        <div class="card">
            <div class="card-header"><h3>Your Orders</h3></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>Order</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        {{-- بيانات وهمية للتجربة --}}
                        <tr>
                            <td>#1357</td>
                            <td>March 15, 2025</td>
                            <td>Processing</td>
                            <td>$125.00 for 2 items</td>
                            <td><a href="#" class="btn-small">View</a></td>
                        </tr>
                        <tr>
                            <td>#2468</td>
                            <td>June 29, 2025</td>
                            <td>Completed</td>
                            <td>$364.00 for 5 items</td>
                            <td><a href="#" class="btn-small">View</a></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ تبويب تتبع الطلب --}}
    <div class="tab-pane fade" id="track-orders" role="tabpanel" aria-labelledby="track-orders-tab">
        <div class="card">
            <div class="card-header"><h3>Order Tracking</h3></div>
            <div class="card-body">
                <form action="#" method="post">
                    <div class="mb-3">
                        <label>Order ID</label>
                        <input name="order-id" type="text" class="form-control" placeholder="Found in your confirmation email">
                    </div>
                    <div class="mb-3">
                        <label>Billing Email</label>
                        <input name="billing-email" type="email" class="form-control" placeholder="Email used during checkout">
                    </div>
                    <button type="submit" class="btn btn-primary">Track</button>
                </form>
            </div>
        </div>
    </div>

    {{-- ✅ تبويب العناوين --}}
    <div class="tab-pane fade" id="address" role="tabpanel" aria-labelledby="address-tab">
        <div class="row">
            <div class="col-lg-6">
                <div class="card mb-3">
                    <div class="card-header"><h5>Billing Address</h5></div>
                    <div class="card-body">
                        <address>123 Main Street<br>City, State ZIP</address>
                        <p>New York</p>
                        <a href="#" class="btn-small">Edit</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header"><h5>Shipping Address</h5></div>
                    <div class="card-body">
                        <address>456 Another Road<br>Town, State ZIP</address>
                        <p>Florida</p>
                        <a href="#" class="btn-small">Edit</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ تبويب تفاصيل الحساب --}}
    <div class="tab-pane fade" id="account-detail" role="tabpanel" aria-labelledby="account-detail-tab">
        <div class="card">
            <div class="card-header"><h5>Account Details</h5></div>
            <div class="card-body">
                <form action="{{ route('user.update') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        {{-- اسم المستخدم --}}
                        <div class="form-group col-md-6">
                            <label>Username *</label>
                            <input name="username" type="text" class="form-control" value="{{ $userData->username }}" required>
                            @error('username') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        {{-- الاسم الكامل --}}
                        <div class="form-group col-md-6">
                            <label>Full Name *</label>
                            <input name="name" type="text" class="form-control" value="{{ $userData->name }}" required>
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        {{-- البريد الإلكتروني --}}
                        <div class="form-group col-md-12">
                            <label>Email *</label>
                            <input name="email" type="email" class="form-control" value="{{ $userData->email }}" required>
                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        {{-- رقم الهاتف --}}
                        <div class="form-group col-md-12">
                            <label>Phone *</label>
                            <input name="phone" type="text" class="form-control" value="{{ $userData->phone }}" required>
                            @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        {{-- العنوان --}}
                        <div class="form-group col-md-12">
                            <label>Address *</label>
                            <input name="address" type="text" class="form-control" value="{{ $userData->address }}" required>
                            @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        {{-- الصورة --}}
                        <div class="form-group col-md-12">
                            <label>User Photo</label>
                            <input name="photo" type="file" class="form-control" id="image">
                            @error('photo') <span class="text-danger">{{ $message }}</span> @enderror
                            <img id="showImage" src="{{ asset($userData->photo ?? 'upload/user_images/no_image.jpg') }}" alt="User" class="rounded-circle mt-3" width="100">
                        </div>

                        {{-- زر الحفظ --}}
                        <div class="form-group col-md-12">
                            <button type="submit" class="btn btn-fill-out submit font-weight-bold">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ✅ تبويب تغيير كلمة المرور --}}
    <div class="tab-pane fade" id="change-password" role="tabpanel" aria-labelledby="change-password-tab">
        <div class="card">
            <div class="card-header"><h5>Change Password</h5></div>
            <div class="card-body">
                <form action="{{ route('user.update.password') }}" method="post">
                    @csrf

                    {{-- إشعارات النجاح أو الخطأ --}}
                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @elseif (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    {{-- كلمة المرور القديمة --}}
                    <div class="mb-3">
                        <label>Old Password</label>
                        <input name="old_password" type="password" class="form-control @error('old_password') is-invalid @enderror">
                        @error('old_password') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- كلمة المرور الجديدة --}}
                    <div class="mb-3">
                        <label>New Password</label>
                        <input name="new_password" type="password" class="form-control @error('new_password') is-invalid @enderror">
                        @error('new_password') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    {{-- تأكيد كلمة المرور --}}
                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input name="new_password_confirmation" type="password" class="form-control">
                    </div>

                    {{-- زر الحفظ --}}
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary btn-sm px-4">Change Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
