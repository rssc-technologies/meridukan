@extends('admin.layouts.master')

@section('title', $title . ' - Admin')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card radius-10">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bx {{ $icon }} fs-1"></i>
                        <div>
                            <h5 class="mb-1">{{ $title }}</h5>
                            <p class="mb-0 text-secondary">This section is ready for module-specific CRUD integration.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
