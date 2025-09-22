@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Student Works</h1>
                <a href="{{ route('student-works.create') }}" class="btn btn-primary">Create Student Work</a>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title (TH)</th>
                            <th>Title (EN)</th>
                            <th>Student Names</th>
                            <th>Year</th>
                            <th>Program</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($studentWorks as $studentWork)
                            <tr>
                                <td>{{ $studentWork->title_th }}</td>
                                <td>{{ $studentWork->title_en }}</td>
                                <td>{{ $studentWork->student_names }}</td>
                                <td>{{ $studentWork->year }}</td>
                                <td>{{ $studentWork->program->program_name_th ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('student-works.show', $studentWork->work_id) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('student-works.edit', $studentWork->work_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('student-works.destroy', $studentWork->work_id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection