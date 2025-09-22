@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Videos</h1>
                <a href="{{ route('videos.create') }}" class="btn btn-primary">Create Video</a>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title (TH)</th>
                            <th>Title (EN)</th>
                            <th>URL</th>
                            <th>Primary</th>
                            <th>Program</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($videos as $video)
                            <tr>
                                <td>{{ $video->title_th }}</td>
                                <td>{{ $video->title_en }}</td>
                                <td>{{ $video->url }}</td>
                                <td>{{ $video->is_primary ? 'Yes' : 'No' }}</td>
                                <td>{{ $video->program->program_name_th ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('videos.show', $video->video_id) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('videos.edit', $video->video_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('videos.destroy', $video->video_id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection