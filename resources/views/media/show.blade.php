@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Media</h1>
                <p><strong>File Path:</strong> {{ $media->file_path }}</p>
                <p><strong>File Type:</strong> {{ $media->file_type }}</p>
                <p><strong>Cover Image:</strong> {{ $media->is_cover ? 'Yes' : 'No' }}</p>
                <p><strong>Mediaable Type:</strong> {{ $media->mediaable_type }}</p>
                <p><strong>Mediaable ID:</strong> {{ $media->mediaable_id }}</p>
                <a href="{{ route('media.edit', $media->media_id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('media.destroy', $media->media_id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
                <a href="{{ route('media.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>
@endsection