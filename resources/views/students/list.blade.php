@extends('layouts.app')
@section('content')
    <div class="container">
        <h1>Students list</h1>
        <div class="d-flex justify-content-between align-items-center">
            <ul class="d-flex gap-2 list-unstyled">
                <li><a href="{{ route('students.index') }}" class="btn btn-primary">Categories</a></li>
                <li><a href="{{ route('customers.index') }}" class="btn btn-primary">Customers</a></li>
                <li><a href="{{ route('movies.index') }}" class="btn btn-primary">Movies</a></li>
                <li><a href="{{ route('students.index') }}" class="btn btn-primary">Students</a></li>
            </ul>
            <a href="{{ route('students.create') }}" class="btn btn-info">Create+</a>
        </div>

        {{-- {{dd($students)}} --}}
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $index => $students)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $students->name }}</td>
                        <td>{{ $students->email }}</td>
                        <td>{{ $students->phone }}</td>
                        <td>
                            <a href="" data-bs-toggle="modal" data-bs-target="#showStudent{{ $students->id }}">
                                View
                            </a>
                            |
                            <a href="{{ route('students.edit', $students->id) }}">
                                edit
                            </a>
                            {{-- Model  --}}
                            @include('students.show')
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection