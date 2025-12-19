@extends('layouts.admin-layout')
@section('title', 'Create Categories')
@section('content')
<h2>Add Category</h2>
<form action="{{route('categories.store')}}" method="POST">
    @csrf
    <div class="mb-3">
        @error('name')
        <div class="alert alert-danger m-3">{{$message}}</div>

        @enderror
        <label for="" class="form-label">Name</label>
        <input
            type="text"
            name="name"
            class="form-control @error('title') is-invalid @enderror"
            id=""
            aria-describedby="helpId"
        />
    </div>
    <button class="btn btn-success" type="submit">Save</button>
</form>
@endsection
