@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Edit Student Work</h1>
                <form action="{{ route('student-works.update', $studentWork->work_id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="program_id">Program</label>
                        <select name="program_id" id="program_id" class="form-control" required>
                            <option value="">Select Program</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->program_id }}" {{ $program->program_id == $studentWork->program_id ? 'selected' : '' }}>{{ $program->program_name_th }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="title_th">Title (TH)</label>
                        <input type="text" name="title_th" id="title_th" class="form-control" value="{{ $studentWork->title_th }}" required>
                    </div>
                    <div class="form-group">
                        <label for="title_en">Title (EN)</label>
                        <input type="text" name="title_en" id="title_en" class="form-control" value="{{ $studentWork->title_en }}">
                    </div>
                    <div class="form-group">
                        <label for="description_th">Description (TH)</label>
                        <textarea name="description_th" id="description_th" class="form-control">{{ $studentWork->description_th }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="description_en">Description (EN)</label>
                        <textarea name="description_en" id="description_en" class="form-control">{{ $studentWork->description_en }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="student_names">Student Names</label>
                        <input type="text" name="student_names" id="student_names" class="form-control" value="{{ $studentWork->student_names }}">
                    </div>
                    <div class="form-group">
                        <label for="year">Year</label>
                        <input type="number" name="year" id="year" class="form-control" min="1900" max="2100" value="{{ $studentWork->year }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('student-works.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection