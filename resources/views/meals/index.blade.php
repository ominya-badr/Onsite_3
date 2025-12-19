@extends('layouts.admin-layout')
@section('title', 'Meals')
@section('content')
    <h2>Meals</h2>
    <a href="{{ route('meals.create') }}" class="btn btn-primary mb-3">Add Meal</a>
    @if (session('success'))
    <div class="alert alert-success">
        {{session('success')}}
    </div>

    @endif
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Price</th>
                <th scope="col">Category</th>
                <th scope="col">Image</th>
                <th scope="col">actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($meals as $meal)
                <tr>
                    <td>{{ $meal->name }}</td>
                    <td>{{ $meal->price }}</td>
                    <td>{{ $meal->category->name }}</td>
                    <td>
                        @if ($meal->image)
                            <img src="{{ asset('storage/' . $meal->image) }}" width="80">
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('meals.edit', $meal->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ route('meals.show', $meal->id) }}" class="btn btn-info btn-sm">Show</a>
                        <form action="{{ route('meals.destroy', $meal->id) }}" method="POST" style="display: inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
