<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <header style="background:
        linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.8)),
        url('{{asset("storage/header.jpg")}}') center/cover no-repeat;height:45vh;"
        class="d-flex justify-content-center align-items-center">

        <div class="d-flex flex-column justify-content-center align-items-center">
            <h1 class="text-light fs-1 fw-bolder">Gourmet Haven</h1>
            <p class="text-white-50 pt-2">Savor the finest culinary creations</p>
        </div>

    </header>
    <div class="container-fluid bg-light py-5">
        <div class="px-5">
            <h2 class="text-center my-4">Our Menu</h2>
        <div style="border-bottom:3px solid #ffc107;width:9%;margin: -29px auto 20px auto;"></div>
        <div class="text-center mb-4">
            @foreach ($categories as $category)
                <a href="{{ route('category.filter', $category->id) }}"
                    class="btn btn-outline-dark m-1 rounded-5">{{ $category->name }}</a>
            @endforeach
            <a href="{{ route('home') }}" class="btn btn btn-outline-secondary m-1 rounded-5">Show All</a>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            @forelse ($meals as $meal)
                <div class="col-lg-3 ">
                    <div class="card h-100">
                        @if ($meal->image)
                        <img src="{{asset('storage/'.$meal->image)}}" class="card-img-top" alt="{{$meal->name}}">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between">
                                <h5 class="card-title">{{$meal->name}}</h5>
                                <p class="fw-bold text-warning">${{number_format($meal->price, 2)}}</p>
                            </div>
                            <p class="card-text text-muted flex-grow-1">{{Str::limit($meal->description, 100)}}</p>
                            <p class="text-muted badge text-bg-warning align-self-start">{{$meal->category->name}}</p>
                            <a href="#" class="btn btn-outline-secondary mt-3">Add To Card</a>
                        </div>
                    </div>
                </div>
            @empty
            <p class="text-center">No meals available for this category.</p>
            @endforelse
        </div>
        </div>
    </div>
    <footer class="bg-dark text-light text-center py-5">
        <h3 class="text-light mb-4">Gourmet Haven</h3>
        <p class="mb-0 mt-0">123 Culinary Street, Foodville</p>
        <p class="mt-0 pt-0">Open Tuesday - Sunday, 11am - 10pm</p>
        <div>
            <i class="fa-brands fa-facebook-f"></i>
            <i class="fa-brands fa-instagram mx-4 py-2"></i>
            <i class="fa-brands fa-twitter"></i>
        </div>
        <p class="pt-3 mb-0 pb-0">&copy; 2023 Gourmet Haven, All rights reserved.</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
