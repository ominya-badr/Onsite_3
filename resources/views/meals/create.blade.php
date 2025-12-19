@extends('layouts.admin-layout')
@section('title', 'Create Meal')
@section('content')
<h2>Add Meal</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{route('meals.store')}}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="" class="form-label">Name</label>
        <input type="text" name="name" class="form-control"/>
    </div>
    <div class="mb-3">
        <label for="" class="form-label">Description</label>
        <textarea class="form-control" name="description" id="" rows="3"></textarea>
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Price</label>
        <input type="number" name="price" class="form-control"/>
    </div>
    <div class="mb-3">
        <label>Category</label>
        <select name="category_id" id="">
            <option>select category</option>
            @foreach ($categories as $category)
                <option value="{{$category->id}}">{{$category->name}}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Image</label>
        <input type="file" class="form-control" name="image" aria-describedby="fileHelpId"/>
    </div>

    <button class="btn btn-success" type="submit">Save</button>
</form>
@endsection
