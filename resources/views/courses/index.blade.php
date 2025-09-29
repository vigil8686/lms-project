@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>All Courses</h2>
        <a href="{{ route('courses.create') }}" class="btn btn-primary">Create Course</a>
        <table class="table table-bordered mt-3">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th width="200px">Actions</th>
            </tr>
            @foreach ($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->title }}</td>
                    <td>{{ $course->description }}</td>
                    <td>
                        <a class="btn btn-info" href="{{ route('courses.show', $course->id) }}">Show</a>
                        <a class="btn btn-warning" href="{{ route('courses.edit', $course->id) }}">Edit</a>
                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
