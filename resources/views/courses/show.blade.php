@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Course Details</h2>
        <p><strong>Title:</strong> {{ $course->title }}</p>
        <p><strong>Description:</strong> {{ $course->description }}</p>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back</a>
    </div>
@endsection
