@extends('layouts.admin-layout')
@section('title', 'Update Meal')
@section('content')
    <h2>Edit Meal</h2>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('meals.update', $meal->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="" class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ $meal->name }}" aria-describedby="helpId" />
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Description</label>
            <textarea class="form-control" name="description" id="" rows="3">{{ $meal->description }}</textarea>
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Price</label>
            <input type="number" name="price" value="{{ $meal->price }}" class="form-control" />
        </div>
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" id="">
                <option>select category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{$category->id == $meal->category_id? 'selected' : ''}}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
<label>Image</label>
<input type="file" name="image" class="form-control">
@if(isset($meal) && $meal->image)

<img src="{{ asset('storage/' . $meal->image) }}" width="100"
class="mt-2">
@endif
</div>

        <button class="btn btn-success" type="submit">Update</button>
    </form>
@endsection
