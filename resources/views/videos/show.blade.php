@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>{{ $video->title_th }}</h1>
                <p><strong>Title (EN):</strong> {{ $video->title_en }}</p>
                <p><strong>Program:</strong> {{ $video->program->program_name_th ?? 'N/A' }}</p>
                <p><strong>URL:</strong> <a href="{{ $video->url }}" target="_blank">{{ $video->url }}</a></p>
                <p><strong>Description (TH):</strong> {{ $video->description_th }}</p>
                <p><strong>Description (EN):</strong> {{ $video->description_en }}</p>
                <p><strong>Primary Video:</strong> {{ $video->is_primary ? 'Yes' : 'No' }}</p>
                <a href="{{ route('videos.edit', $video->video_id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('videos.destroy', $video->video_id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
                <a href="{{ route('videos.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>
@endsection