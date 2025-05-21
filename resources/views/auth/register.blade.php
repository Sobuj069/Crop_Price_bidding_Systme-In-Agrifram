@extends('layouts.app')
@section('auth-bg', 'auth-background')

@section('content')
 <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
   < <style>
       
     
        .btn-primary, .card-header {
            background-color: #3A5B22 !important;
            border-color: #3A5B22 !important;
        }
        .btn-outline-primary {
            color: #3A5B22;
            border-color: #3A5B22;
        }
        .btn-outline-primary:hover {
            background-color: #3A5B22;
            color: white;
        }
        .form-control:focus {
            border-color: #3A5B22;
            box-shadow: 0 0 0 0.25rem rgba(58, 91, 34, 0.25);
        }
        .form-check-input:checked {
            background-color: #3A5B22;
            border-color: #3A5B22;
        }
    </style> 

    <div class="container-fluid min-vh-100 d-flex align-items-center">
        <div class="row w-100 justify-content-center">
            <!-- Image Column (hidden on mobile) -->
            <div class="p-5 col-lg-6 d-none d-lg-flex align-items-center justify-content-center" data-aos="fade-right">
                <div class="text-center text-white">
                    <img src="{{ asset('images/pngtree-farmer-selling-agricultural-products-3d-character-illustration-png-image_13373421.png') }}" alt="Registration Illustration" class="mb-4 img-fluid" style="max-height: 60vh;">
                    <h2 class="mb-3">Join Our Agricultural Network</h2>
                    <p class="lead">Connect directly with farmers and buyers in our sustainable marketplace</p>
                    <div class="gap-3 mt-4 d-flex justify-content-center">
                        <div class="text-center">
                            <i class="mb-2 fas fa-seedling fa-2x"></i>
                            <p>Quality Products</p>
                        </div>
                        <div class="text-center">
                            <i class="mb-2 fas fa-handshake fa-2x"></i>
                            <p>Direct Trade</p>
                        </div>
                        <div class="text-center">
                            <i class="mb-2 fas fa-leaf fa-2x"></i>
                            <p>Sustainable Farming</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Column -->
            <div class="mx-auto col-lg-5 col-md-8 col-sm-10" data-aos="fade-left">
                <div class="overflow-hidden border-0 rounded-lg shadow-lg card">
                    <div class="py-3 card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h3 class="my-0 text-white"><i class="fas fa-user-plus me-2"></i>{{ __('Create Account') }}</h3>
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">{{ __('Login') }}</a>
                        </div>
                    </div>
                    <div class="p-4 card-body">
                        <form method="POST" action="{{ route('register') }}" class="needs-validation" novalidate>
                            @csrf

                            <!-- Row 1: Name and Email -->
                            <div class="mb-3 row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                            name="name" value="{{ old('name') }}" required autofocus placeholder=" ">
                                        <label for="name" class="form-label">{{ __('Full Name') }}</label>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                            name="email" value="{{ old('email') }}" required placeholder=" ">
                                        <label for="email" class="form-label">{{ __('Email Address') }}</label>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Row 2: Phone and NID -->
                            <div class="mb-3 row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="phone" type="tel" class="form-control @error('phone') is-invalid @enderror"
                                            name="phone" value="{{ old('phone') }}" placeholder=" ">
                                        <label for="phone" class="form-label">{{ __('Phone Number') }}</label>
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="nid_number" type="text" class="form-control @error('nid_number') is-invalid @enderror"
                                            name="nid_number" value="{{ old('nid_number') }}" placeholder=" ">
                                        <label for="nid_number" class="form-label">{{ __('NID Number') }}</label>
                                        @error('nid_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Row 3: Address -->
                            <div class="mb-3">
                                <label for="address" class="form-label small text-muted">{{ __('Address') }}</label>
                                <textarea id="address" class="form-control @error('address') is-invalid @enderror"
                                    name="address" rows="2">{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Row 4: Role Selection -->
                            <div class="mb-3">
                                <label class="form-label small text-muted">{{ __('Register as') }}</label>
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <input type="radio" class="btn-check" name="role" id="role-buyer" value="buyer" {{ old('role') == 'buyer' ? 'checked' : '' }}>
                                        <label class="py-2 btn btn-outline-primary w-100" for="role-buyer">
                                            <i class="fas fa-shopping-basket me-2"></i>Buyer
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="radio" class="btn-check" name="role" id="role-farmer" value="farmer" {{ old('role') == 'farmer' ? 'checked' : '' }}>
                                        <label class="py-2 btn btn-outline-primary w-100" for="role-farmer">
                                            <i class="fas fa-tractor me-2"></i>Farmer
                                        </label>
                                    </div>
                                </div>
                                @error('role')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Row 5: Passwords -->
                            <div class="mb-4 row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                                            name="password" required placeholder=" ">
                                        <label for="password" class="form-label">{{ __('Password') }}</label>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input id="password-confirm" type="password" class="form-control"
                                            name="password_confirmation" required placeholder=" ">
                                        <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Terms Checkbox -->
                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="terms" required>
                                <label class="form-check-label small" for="terms">
                                    I agree to the <a href="#" class="text-decoration-none" style="color: #3A5B22;">Terms of Service</a> and <a href="#" class="text-decoration-none" style="color: #3A5B22;">Privacy Policy</a>
                                </label>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid">
                                <button type="submit" class="py-2 btn btn-primary">
                                    <i class="fas fa-user-plus me-2"></i>{{ __('Register Now') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Mobile Image (shown only on mobile) -->
                <div class="mt-4 text-center d-block d-lg-none" data-aos="fade-up">
                    <img src="{{ asset('images/auth/farm-mobile.png') }}" alt="Registration" class="rounded img-fluid" style="max-height: 200px;">
                    <h5 class="mt-3" style="color: #3A5B22;">Join Our Agricultural Community</h5>
                </div>
            </div>
        </div>
    </div>

    <!-- AOS Animation Script -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
        
        // Form validation
        (function () {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
        })()
    </script>
@endsection