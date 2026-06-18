@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-6">
                <form action="{{ route('students.update', $student->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Name:</label>
                        <input name ="name" value="{{ $student->name }}" type="text" class="form-control"
                            id="name">
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Email:</label>
                        <input name ="name" value="{{ $student->email }}" type="text" class="form-control"
                            id="name">
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Phone:</label>
                        <input name ="name" value="{{ $student->phone }}" type="text" class="form-control"
                            id="name">
                    </div>
                    <div class="mb-3">
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
            <div class="col-md-3"></div>
        </div>
    </div>
@endsection
