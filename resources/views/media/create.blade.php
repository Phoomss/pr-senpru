@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Upload Media</h1>
                <form action="{{ route('media.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="mediaable_id">Mediaable ID</label>
                        <input type="number" name="mediaable_id" id="mediaable_id" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="mediaable_type">Mediaable Type</label>
                        <select name="mediaable_type" id="mediaable_type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="App\Models\Activity">Activity</option>
                            <option value="App\Models\FacultyMember">Faculty Member</option>
                            <option value="App\Models\Laboratory">Laboratory</option>
                            <option value="App\Models\StudentWork">Student Work</option>
                            <option value="App\Models\Alumnus">Alumnus</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="file">File</label>
                        <input type="file" name="file" id="file" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="is_cover">Cover Image</label>
                        <input type="checkbox" name="is_cover" id="is_cover" value="1">
                    </div>
                    <button type="submit" class="btn btn-primary">Upload</button>
                    <a href="{{ route('media.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection