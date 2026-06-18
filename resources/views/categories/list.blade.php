@extends('layouts.app')
@section('content')
    <div class="container">
        <h1>Category list</h1>
        <div class="d-flex justify-content-between align-items-center">
            <ul class="d-flex gap-2 list-unstyled">
                <li><a href="{{ route('categories.index') }}" class="btn btn-primary">Categories</a></li>
                <li><a href="{{ route('customers.index') }}" class="btn btn-primary">Customers</a></li>
                <li><a href="{{ route('movies.index') }}" class="btn btn-primary">Movies</a></li>
                <li><a href="{{ route('students.index') }}" class="btn btn-primary">Students</a></li>
            </ul>
            <a href="{{ route('categories.create') }}" class="btn btn-info">Create+</a>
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
                            <a href="" data-bs-toggle="modal" data-bs-target="#showCategory{{ $category->id }}">
                                View
                            </a>
                            |
                            <a href="{{ route('categories.edit', $category->id) }}">
                                edit
                            </a>
                            {{-- Model  --}}
                            @include('categories.show')
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection