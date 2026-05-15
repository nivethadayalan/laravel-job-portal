@extends('layout')

@section('content')

<h2>Add Job</h2>

<form action="{{ route('jobs.store') }}" method="POST">

    @csrf

    <input type="text" name="title" class="form-control mb-3" placeholder="Job Title">

    <input type="text" name="company" class="form-control mb-3" placeholder="Company Name">

    <input type="text" name="location" class="form-control mb-3" placeholder="Location">

    <input type="text" name="salary" class="form-control mb-3" placeholder="Salary">

    <textarea name="description" class="form-control mb-3" placeholder="Description"></textarea>

    <button class="btn btn-success">
        Save Job
    </button>

</form>

@endsection