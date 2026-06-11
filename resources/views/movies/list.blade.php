<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Movies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <h1>Movie list</h1>
        <ul class="d-flex gap-2 list-unstyled" >
            <li><a href="{{route('categories.index')}}" class="btn btn-primary">Categories</a></li>
            <li><a href="{{route('customers.index')}}" class="btn btn-primary">Customers</a></li>
            <li><a href="{{route('movies.index')}}" class="btn btn-primary">Movies</a></li>
        </ul>
        {{-- {{dd($movies)}} --}}
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Des</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($movies as $index => $movie)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $movie->title }}</td>
                        <td>{{ $movie->des }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>