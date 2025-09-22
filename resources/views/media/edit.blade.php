@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Edit Media</h1>
                <form action="{{ route('media.update', $media->media_id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="mediaable_id">Mediaable ID</label>
                        <input type="number" name="mediaable_id" id="mediaable_id" class="form-control" value="{{ $media->mediaable_id }}" required>
                    </div>
                    <div class="form-group">
                        <label for="mediaable_type">Mediaable Type</label>
                        <select name="mediaable_type" id="mediaable_type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="App\Models\Activity" {{ $media->mediaable_type == 'App\Models\Activity' ? 'selected' : '' }}>Activity</option>
                            <option value="App\Models\FacultyMember" {{ $media->mediaable_type == 'App\Models\FacultyMember' ? 'selected' : '' }}>Faculty Member</option>
                            <option value="App\Models\Laboratory" {{ $media->mediaable_type == 'App\Models\Laboratory' ? 'selected' : '' }}>Laboratory</option>
                            <option value="App\Models\StudentWork" {{ $media->mediaable_type == 'App\Models\StudentWork' ? 'selected' : '' }}>Student Work</option>
                            <option value="App\Models\Alumnus" {{ $media->mediaable_type == 'App\Models\Alumnus' ? 'selected' : '' }}>Alumnus</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="is_cover">Cover Image</label>
                        <input type="checkbox" name="is_cover" id="is_cover" value="1" {{ $media->is_cover ? 'checked' : '' }}>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('media.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection