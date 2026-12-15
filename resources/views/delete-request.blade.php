@extends('layout.main')
@section('content')    
<section class="privacy-banner">
    <div class="container">
        <div class="privacy-breadcrumb">
            <a href="/">Home</a>
            <span>/</span>
            <span>Account Deletion Request</span>
        </div>

        <h1>Account Deletion Request</h1>
        <p>Submit a request to permanently delete your account and associated data.</p>
    </div>
</section>


<section class="account-delete-section">
    <div class="container">
        <div class="delete-card">
            <div class="delete-header">
                <h2>Request Account Deletion</h2>
                <p>
                    Enter your registered email address and password to
                    submit your account deletion request.
                </p>
            </div>

            <!-- Success Message --> 
            @if(session()->has('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            <!-- Error Message --> 
            @if(session()->has('error'))
                <div class="alert alert-danger"  role="alert">
                    {{ session('error') }}
                </div>
            @endif
            <form action="{{ route('delete-request-submit') }}" method="POST">
                @csrf

                <div class="form-group mb-3">
                    <label for="email">Email Address</label>
                    <input type="text" name="email" id="email" class="form-control" value="{{ old('email') }}" placeholder="Enter your registered email" >
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group mb-4">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" >
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="delete-btn">
                    Submit Deletion Request
                </button>
            </form>

            <div class="delete-note">
                <i class="bi bi-info-circle"></i>
                Your account will be permanently deleted after 7 days . Account deletion is permanent and may result in the loss
                of your account information and associated data . <a href="{{ route('remove-delete-request') }}" style="color:#907d75;text-decoration:underline;">Remove from scheduled deletion</a> .
            </div>
        </div>
    </div>
</section>

 
@endsection 
<style>
    
.account-delete-section {
    padding: 60px 15px;
    background: #f8f9fc;
}

.delete-card {
    max-width: 800px;
    margin: 0 auto;
    padding: 35px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 25px rgba(0, 0, 0, 0.06);
}

.delete-header {
    text-align: center;
    margin-bottom: 30px;
}

.delete-header h2 {
    font-size: 26px;
    font-weight: 700;
    color: #222;
    margin-bottom: 12px;
}

.delete-header p {
    font-size: 14px;
    color: #777;
    line-height: 1.7;
}

.delete-card label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
}

.delete-card .form-control {
    height: 48px;
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 10px 14px;
    font-size: 14px;
}

.delete-card .form-control:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
}

.delete-btn {
    width: 100%;
    padding: 13px 20px;
    background: #dc3545;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.delete-btn:hover {
    background: #bb2d3b;
}

.delete-note {
    margin-top: 22px;
    padding: 13px;
    background: #fff5f5;
    color: #842029;
    border-radius: 6px;
    font-size: 12px;
    line-height: 1.6;
}

.delete-note i {
    margin-right: 5px;
}

@media (max-width: 576px) {
    .delete-card {
        padding: 25px 18px;
    }

    .delete-header h2 {
        font-size: 22px;
    }
}

</style>