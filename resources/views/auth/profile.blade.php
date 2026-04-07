@extends(session('user')['is_admin'] ? 'layouts.app' : 'layouts.master')
@section('title', 'Profile Settings')
@section('content')
    <div class="container mb-100">
        <div class="container-fluid py-4 px-4" style="background-color: #f8f9fc;">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800 fw-bold">Profile</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0">
                        <li class="breadcrumb-item"><a
                                href="{{ session('user')['is_admin'] ? route('dashboard') : route('welcome') }}"
                                class="text-orange">{{ session('user')['is_admin'] ? 'Dashboard' : 'Welcome' }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Profile</li>
                    </ol>
                </nav>
            </div>

            <div class="row">
                <div class="col-xl-4 col-lg-5">
                    <div class="card shadow mb-4 border-0 rounded-lg">
                        <div class="card-header py-3 bg-white border-0">
                            <h6 class="m-0 font-weight-bold text-orange">Profile Picture</h6>
                        </div>
                        <div class="card-body text-center">
                            <div class="position-relative d-inline-block mb-3">
                                @if (empty(session('image')))
                                    <img src="{{ asset('assets/img/avaters/avatar1.png') }}"
                                        class="rounded-circle img-profile-custom border shadow-sm" id="profileDisplay"
                                        alt="User Profile">
                                @else
                                    <img src="{{ session('image')['full_path'] }}"
                                        class="rounded-circle img-profile-custom border shadow-sm" id="profileDisplay"
                                        alt="User Profile">
                                @endif

                                <label for="fileInput" class="btn-camera shadow-sm">
                                    <i class="fas fa-camera"></i>
                                    <input type="file" id="fileInput" hidden accept="image/*">
                                </label>
                            </div>
                            <p class="text-muted small mb-4">JPG or PNG no larger than 5 MB</p>
                            <button type="button" class="btn btn-orange rounded-pill px-4 fw-bold w-100 py-2 shadow-sm">
                                Update Photo
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-xl-8 col-lg-7">
                    <div class="card shadow mb-4 border-0 rounded-lg">
                        <div class="card-header py-3 bg-white border-0 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-dark"><span class="text-orange">Edit </span> Account
                                Details
                            </h6>
                            <small class="text-muted">Keep your information up to date.</small>
                        </div>
                        <div class="card-body px-lg-5 py-4">
                            <form action="{{ route('customers.update', session('user')['id']) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="row gx-3 mb-4">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <label class="small mb-1 fw-bold text-muted">Email address</label>
                                        <div class="input-group input-group-joined border-0 shadow-none">
                                            <span class="input-group-text bg-white border-1 border-end-0"><i
                                                    class="fas fa-envelope text-muted small"></i></span>
                                            <input class="form-control ps-0 border-1 border-start-0" type="email"
                                                value="{{ session('user')['email'] }}" readonly>
                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold text-muted">Phone</label>
                                        <div class="input-group input-group-joined border-0 shadow-none">
                                            <span class="input-group-text bg-light border-0"><i
                                                    class="fas fa-user text-muted small"></i></span>
                                            <input class="form-control ps-0 bg-light border-0" type="text" name="phone"
                                                value="{{ old('phone', session('user')['phone']) }}">
                                            @error('phone')
                                                {{ $message }}
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row gx-3 mb-4 border-bottom pb-4">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <label class="small mb-1 fw-bold text-muted">First Name</label>
                                        <input class="form-control" type="text" name="first_name"
                                            value="{{ old('first_name', session('user')['first_name']) }}"
                                            placeholder="Enter first name">
                                        @error('first_name')
                                            {{ $message }}
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small mb-1 fw-bold text-muted">Last Name</label>
                                        <input class="form-control" type="text" name="last_name"
                                            placeholder="Enter last name"
                                            value="{{ old('last_name', session('user')['last_name']) }}">
                                        @error('last_name')
                                            {{ $message }}
                                        @enderror
                                    </div>
                                </div>

                                @if (session('user')['provider'] != 'google')
                                    <h6 class="fw-bold mb-3 text-orange small text-uppercase tracking-wider">
                                        <i class="fas fa-shield-alt me-2"></i>Security Settings
                                    </h6>
                                    <div class="row gx-3 mb-4">
                                        <div class="col-md-4 mb-3 mb-md-0">
                                            <input class="form-control form-control-solid bg-light border-0" type="password"
                                                placeholder="Current Password" name="current_password">
                                            @error('current_password')
                                                {{ $message }}
                                            @enderror
                                        </div>
                                        <div class="col-md-4 mb-3 mb-md-0">
                                            <input class="form-control form-control-solid bg-light border-0" type="password"
                                                placeholder="New Password" name="password">
                                            @error('password')
                                                {{ $message }}
                                            @enderror
                                        </div>
                                        <div class="col-md-4">
                                            <input class="form-control form-control-solid bg-light border-0" type="password"
                                                placeholder="Confirm New" name="password_confirmation">
                                            @error('password_confirmation')
                                                {{ $message }}
                                            @enderror
                                        </div>
                                    </div>
                                @endif

                                <div class="text-end mt-5 pt-3 border-top">
                                    <button class="btn btn-dark-fruit btn-lg px-5 py-2 fw-bold shadow" type="submit">
                                        <i class="fas fa-check-circle me-2"></i>Save All Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @if (session('user')['id'] != 1)
                <div class="col-xl-8 offset-xl-4 col-lg-7 offset-lg-5 mt-4">
                    <div class="card shadow mb-4 border-0 rounded-lg border-start-danger">
                        <div class="card-header py-3 bg-white border-0">
                            <h6 class="m-0 font-weight-bold text-danger"><i
                                    class="fas fa-exclamation-triangle me-2"></i>Danger
                                Zone</h6>
                        </div>
                        <div class="card-body px-lg-5">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1">Delete Account</h6>
                                    <p class="text-muted small mb-0">Once you delete your account, there is no going back.
                                        Please be certain.</p>
                                </div>
                                <form action="{{ route('customers.destroy', session('user')['id']) }}" method="POST"
                                    onsubmit="return confirm('Are you absolutely sure? This action cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="btn btn-outline-danger rounded-pill px-4 fw-bold shadow-sm">
                                        Delete Account
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
    <style>
        /* تنسيق منطقة الخطر */
        .border-start-danger {
            border-left: 5px solid #e74a3b !important;
        }

        .btn-outline-danger {
            color: #e74a3b;
            border-color: #e74a3b;
            transition: all 0.3s ease;
        }

        .btn-outline-danger:hover {
            background-color: #e74a3b;
            color: white;
            transform: scale(1.05);
            box-shadow: 0 0.5rem 1rem rgba(231, 74, 59, 0.2);
        }

        .text-danger {
            color: #e74a3b !important;
        }

        /* الألوان الأساسية */
        :root {
            --fruit-orange: #F28123;
            --fruit-dark: #051922;
            --text-gray: #4e73df;
        }

        .text-orange {
            color: var(--fruit-orange) !important;
        }

        .bg-orange {
            background-color: var(--fruit-orange) !important;
        }

        /* تنسيق الصورة الشخصية */
        .img-profile-custom {
            width: 140px;
            height: 140px;
            object-fit: cover;
            padding: 5px;
            background-color: #fff;
            border: 2px solid #eaecf4 !important;
        }

        .btn-camera {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: var(--fruit-dark);
            color: #fff;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid #fff;
            transition: 0.3s ease;
        }

        .btn-camera:hover {
            background: var(--fruit-orange);
            transform: scale(1.1);
        }

        /* الحقول */
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 0.9rem;
            color: #6e707e;
        }

        .form-control:focus {
            border-color: var(--fruit-orange);
            box-shadow: 0 0 0 0.25rem rgba(242, 129, 35, 0.1);
        }

        /* الأزرار */
        .btn-orange {
            background-color: var(--fruit-orange);
            border: none;
            color: white;
            transition: 0.3s;
        }

        .btn-orange:hover {
            background-color: var(--fruit-dark);
            transform: translateY(-2px);
            color: white;
        }

        .btn-dark-fruit {
            background-color: var(--fruit-dark);
            color: white;
            border-radius: 12px;
            transition: 0.3s;
        }

        .btn-dark-fruit:hover {
            background-color: var(--fruit-orange);
            color: #fff;
            transform: translateY(-2px);
        }

        /* البطاقات */
        .card {
            border: none;
            box-shadow: 0 .15rem 1.75rem 0 rgba(58, 59, 69, .1) !important;
        }

        /* تحسينات المدخلات */
        .input-group-text {
            border-radius: 8px 0 0 8px;
        }

        /* تأثير التحويم على البطاقات */
        .card {
            border: none;
            box-shadow: 0 .15rem 1.75rem 0 rgba(58, 59, 69, .1) !important;
            /* إضافة انتقال ناعم */
            transition: all 0.3s ease-in-out;
            cursor: default;
        }

        .card:hover {
            /* رفع البطاقة قليلاً للأعلى */
            transform: translateY(-10px);
            /* تعميق الظل لإعطاء شعور بالارتفاع */
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.15) !important;
        }

        /* إضافة لمسة برتقالية خفيفة عند الوقوف على البطاقة (اختياري) */
        .card:hover .card-header h6 {
            color: var(--fruit-dark) !important;
            transition: 0.3s;
        }

        /* تحسين زر الكاميرا ليتفاعل مع البطاقة */
        .card:hover .btn-camera {
            transform: scale(1.2);
            background: var(--fruit-orange);
        }
    </style>
@endsection
