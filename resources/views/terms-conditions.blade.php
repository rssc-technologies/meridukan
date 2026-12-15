@extends('layout.main')
@section('content')    
<section class="privacy-banner">
    <div class="container">
        <div class="privacy-breadcrumb">
            <a href="/">Home</a>
            <span>/</span>
            <span>Terms & Conditions</span>
        </div>

        <h1>Terms & Conditions</h1>
        <p>Understand the terms and conditions that govern the use of our website and services.</p>
    </div>
</section>

<section class="privacy-content">
    <div class="container">

        
        <!-- Section 2 -->
        <div class="privacy-section"> 
            <div>
                 {!! $terms_conditions->content !!}
            </div>
        </div>

    </div>
</section>

@endsection 