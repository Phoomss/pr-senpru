@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Edit Alumnus</h1>
                <form action="{{ route('alumni.update', $alumnus->alumnus_id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="program_id">Program</label>
                        <select name="program_id" id="program_id" class="form-control" required>
                            <option value="">Select Program</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->program_id }}" {{ $program->program_id == $alumnus->program_id ? 'selected' : '' }}>{{ $program->program_name_th }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name_th">Name (TH)</label>
                        <input type="text" name="name_th" id="name_th" class="form-control" value="{{ $alumnus->name_th }}" required>
                    </div>
                    <div class="form-group">
                        <label for="name_en">Name (EN)</label>
                        <input type="text" name="name_en" id="name_en" class="form-control" value="{{ $alumnus->name_en }}">
                    </div>
                    <div class="form-group">
                        <label for="position_th">Position (TH)</label>
                        <input type="text" name="position_th" id="position_th" class="form-control" value="{{ $alumnus->position_th }}">
                    </div>
                    <div class="form-group">
                        <label for="position_en">Position (EN)</label>
                        <input type="text" name="position_en" id="position_en" class="form-control" value="{{ $alumnus->position_en }}">
                    </div>
                    <div class="form-group">
                        <label for="company_th">Company (TH)</label>
                        <input type="text" name="company_th" id="company_th" class="form-control" value="{{ $alumnus->company_th }}">
                    </div>
                    <div class="form-group">
                        <label for="company_en">Company (EN)</label>
                        <input type="text" name="company_en" id="company_en" class="form-control" value="{{ $alumnus->company_en }}">
                    </div>
                    <div class="form-group">
                        <label for="biography_th">Biography (TH)</label>
                        <textarea name="biography_th" id="biography_th" class="form-control">{{ $alumnus->biography_th }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="biography_en">Biography (EN)</label>
                        <textarea name="biography_en" id="biography_en" class="form-control">{{ $alumnus->biography_en }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('alumni.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection