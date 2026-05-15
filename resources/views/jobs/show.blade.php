@extends('layout')

@section('content')

<div class="card">
    <div class="card-body">

        <h2>{{ $job->title }}</h2>

        <p><strong>Company:</strong> {{ $job->company }}</p>

        <p><strong>Location:</strong> {{ $job->location }}</p>

        <p><strong>Salary:</strong> {{ $job->salary }}</p>

        <p>{{ $job->description }}</p>

    </div>
</div>

@endsection