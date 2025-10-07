@extends('layout')
@section('content')
    <h1>Create New Division</h1>
    <form action="{{ url('divisions') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Division Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection
