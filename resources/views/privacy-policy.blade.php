@extends('layout.main')
@section('content')
<section class="privacy-banner">
    <div class="container">
        <div class="privacy-breadcrumb">
            <a href="/">Home</a>
            <span>/</span>
            <span>Privacy Policy</span>
        </div>

        <h1>Privacy Policy</h1>
        <p>Your privacy matters to us. Learn how we collect and protect your information.</p>
    </div>
</section>

<section class="privacy-content">
    <div class="container">

        
        <!-- Section 2 -->
        <div class="privacy-section"> 
            <div>
                 {!! $privacy_policy->content !!}
            </div>
        </div>

    </div>
</section>
 
@endsection