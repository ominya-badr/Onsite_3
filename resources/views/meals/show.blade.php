@extends('layouts.admin-layout')
@section('title', 'Show Meal')
@section('content')
    <div class="card ms-5" style="width: 18rem;">
        <img src="{{ asset('storage/' . $meal->image) }}" class="card-img-top" alt="...">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <h5 class="card-title">{{ $meal->name }}</h5>
                <p class="fw-bold text-warning">${{ number_format($meal->price, 2) }}</p>
            </div>
            <p class="card-text text-muted flex-grow-1">{{ Str::limit($meal->description, 100) }}</p>
            <p class="text-muted badge text-bg-warning align-self-start">{{ $meal->category->name }}</p>
            <div>
                <a href="{{route('meals.edit', $meal->id)}}" class="btn btn-outline-warning mt-3">Edit</a>
                <a href="{{route('meals.index')}}" class="btn btn-outline-secondary mt-3">Back</a>
            </div>
        </div>
    </div>
@endsection




