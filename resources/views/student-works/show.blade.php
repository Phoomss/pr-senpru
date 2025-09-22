@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>{{ $studentWork->title_th }}</h1>
                <p><strong>Title (EN):</strong> {{ $studentWork->title_en }}</p>
                <p><strong>Program:</strong> {{ $studentWork->program->program_name_th ?? 'N/A' }}</p>
                <p><strong>Description (TH):</strong> {{ $studentWork->description_th }}</p>
                <p><strong>Description (EN):</strong> {{ $studentWork->description_en }}</p>
                <p><strong>Student Names:</strong> {{ $studentWork->student_names }}</p>
                <p><strong>Year:</strong> {{ $studentWork->year }}</p>
                <a href="{{ route('student-works.edit', $studentWork->work_id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('student-works.destroy', $studentWork->work_id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
                <a href="{{ route('student-works.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>
@endsection