<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <div class="container">
    <h1>Category list</h1>
    <div class="d-flex justify-content-between align-items-center">
        <ul class="d-flex gap-2 list-unstyled" >
            <li><a href="{{route('categories.index')}}" class="btn btn-primary">Categories</a></li>
            <li><a href="{{route('customers.index')}}" class="btn btn-primary">Customers</a></li>
            <li><a href="{{route('movies.index')}}" class="btn btn-primary">Movies</a></li>
        </ul>
        <a href="{{route('categories.create')}}" class="btn btn-info">Create+</a>
    </div>
    
    {{-- {{dd($categories)}} --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Des</th>
                <th>
                    Action 
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $index => $category)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->dec }}</td>
                    <td>
                        <a href=""  data-bs-toggle="modal" data-bs-target="#showCategory{{$category->id}}">
                            View
                        </a>
                        {{-- Model  --}}
                        @include('categories.show')
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</body>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

</html>