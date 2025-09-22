@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Edit Career Opportunity</h1>
                <form action="{{ route('career-opportunities.update', $careerOpportunity->opportunity_id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="program_id">Program</label>
                        <select name="program_id" id="program_id" class="form-control" required>
                            <option value="">Select Program</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->program_id }}" {{ $program->program_id == $careerOpportunity->program_id ? 'selected' : '' }}>{{ $program->program_name_th }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="title_th">Title (TH)</label>
                        <input type="text" name="title_th" id="title_th" class="form-control" value="{{ $careerOpportunity->title_th }}" required>
                    </div>
                    <div class="form-group">
                        <label for="title_en">Title (EN)</label>
                        <input type="text" name="title_en" id="title_en" class="form-control" value="{{ $careerOpportunity->title_en }}">
                    </div>
                    <div class="form-group">
                        <label for="description_th">Description (TH)</label>
                        <textarea name="description_th" id="description_th" class="form-control">{{ $careerOpportunity->description_th }}</textarea>
                    </div>
                    <div class="form-group">
                        <label for="description_en">Description (EN)</label>
                        <textarea name="description_en" id="description_en" class="form-control">{{ $careerOpportunity->description_en }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('career-opportunities.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection