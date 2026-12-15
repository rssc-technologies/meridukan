@extends('layout.main')
@section('content')    
<section class="privacy-banner">
    <div class="container">
        <div class="privacy-breadcrumb">
            <a href="/">Home</a>
            <span>/</span>
            <span>Cookie Policy</span>
        </div>

        <h1>Cookie Policy</h1>
        <p>Learn how MeriDukan uses cookies to improve your browsing experience, remember preferences, and enhance our services</p>
    </div>
</section>

<section class="privacy-content">
    <div class="container">

        
        <!-- Section 2 -->
        <div class="privacy-section"> 
            <div>
                 {!! $cookie_policy->content !!}
            </div>
        </div>

    </div>
</section>
 
@endsection 