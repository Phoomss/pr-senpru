@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Edit Laboratory</h1>
                <form action="{{ route('laboratories.update', $laboratory->lab_id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="program_id">Program</label>
                        <select name="program_id" id="program_id" class="form-control" required>
                            <option value="">Select Program</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->program_id }}" {{ $program->program_id == $laboratory->program_id ? 'selected' : '' }}>{{ $program->program_name_th }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name_th">Name (TH)</label>
                        <input type="text" name="name_th" id="name_th" class="form-control" value="{{ $laboratory->name_th }}" required>
                    </div>
                    <div class="form-group">
                        <label for="name_en">Name (EN)</label>
                        <input type="text" name="name_en" id="name_en" class="form-control" value="{{ $laboratory->name_en }}">
                    </div>
                    <div class="form-group">
                        <label for="description_th">Description (TH)</label>
                        <textarea name="description_th" id="description_th" class="form-control">{{ $laboratory->description_th }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="description_en">Description (EN)</label>
                        <textarea name="description_en" id="description_en" class="form-control">{{ $laboratory->description_en }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('laboratories.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection