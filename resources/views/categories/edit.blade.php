@extends('layouts.admin-layout')
@section('title', 'Update Categories')
@section('content')
<h2>Edit Category</h2>
<form action="{{route('categories.update',$category)}}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        @error('name')
        <div class="alert alert-danger m-3">{{$message}}</div>

        @enderror
        <label for="" class="form-label">Name</label>
        <input
            type="text"
            name="name"
            class="form-control @error('title') is-invalid @enderror"
            value="{{old('name', $category->name ?? '')}}"
            aria-describedby="helpId"
        />
    </div>
    <button class="btn btn-success" type="submit">Update</button>
</form>
@endsection
