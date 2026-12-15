@extends('layout.main')
@section('content')    
<section class="privacy-banner">
    <div class="container">
        <div class="privacy-breadcrumb">
            <a href="/">Home</a>
            <span>/</span>
            <span>Merchant Policy</span>
        </div>

        <h1>Merchant Policy</h1>
        <p>Learn about our merchant guidelines, responsibilities, policies, and partnership terms for selling on MeriDukan.</p>
    </div>
</section>

<section class="privacy-content">
    <div class="container">

        
        <!-- Section 2 -->
        <div class="privacy-section"> 
            <div>
                 {!! $merchant_policy->content !!}
            </div>
        </div>

    </div>
</section>
 
@endsection 