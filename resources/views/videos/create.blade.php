@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Create Video</h1>
                <form action="{{ route('videos.store') }}" method="POST">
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
                        <label for="url">URL</label>
                        <input type="url" name="url" id="url" class="form-control" required>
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
                        <label for="is_primary">Primary Video</label>
                        <input type="checkbox" name="is_primary" id="is_primary" value="1">
                    </div>
                    <button type="submit" class="btn btn-primary">Create</button>
                    <a href="{{ route('videos.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection