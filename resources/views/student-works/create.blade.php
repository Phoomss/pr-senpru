@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Create Student Work</h1>
                <form action="{{ route('student-works.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="program_id">Program</label>
                        <select name="program_id" id="program_id" class="form-control" required>
                            <option value="">Select Program</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->program_id }}">{{ $program->program_name_th }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="title_th">Title (TH)</label>
                        <input type="text" name="title_th" id="title_th" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="title_en">Title (EN)</label>
                        <input type="text" name="title_en" id="title_en" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="description_th">Description (TH)</label>
                        <textarea name="description_th" id="description_th" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="description_en">Description (EN)</label>
                        <textarea name="description_en" id="description_en" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="student_names">Student Names</label>
                        <input type="text" name="student_names" id="student_names" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="year">Year</label>
                        <input type="number" name="year" id="year" class="form-control" min="1900" max="2100">
                    </div>
                    <button type="submit" class="btn btn-primary">Create</button>
                    <a href="{{ route('student-works.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection