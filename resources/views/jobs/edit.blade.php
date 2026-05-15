@extends('layout')

@section('content')

<h2>Edit Job</h2>

<form action="{{ route('jobs.update', $job->id) }}" method="POST">

    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $job->title }}" class="form-control mb-3">

    <input type="text" name="company" value="{{ $job->company }}" class="form-control mb-3">

    <input type="text" name="location" value="{{ $job->location }}" class="form-control mb-3">

    <input type="text" name="salary" value="{{ $job->salary }}" class="form-control mb-3">

    <textarea name="description" class="form-control mb-3">{{ $job->description }}</textarea>

    <button class="btn btn-primary">
        Update Job
    </button>

</form>

@endsection