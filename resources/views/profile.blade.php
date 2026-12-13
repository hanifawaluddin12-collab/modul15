@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>{{ $pageTitle }}</h4>
        <hr>
        <div class="d-flex align-items-center py-3 px-4 bg-light rounded-3 border">
            <i class="bi-person-circle fs-1 me-3"></i>
            <div>
                <h5 class="mb-1">{{ Auth::user()->name }}</h5>
                <p class="mb-0 text-muted">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>
@endsection

