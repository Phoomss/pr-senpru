@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Media</h1>
                <a href="{{ route('media.create') }}" class="btn btn-primary">Upload Media</a>
                <table class="table">
                    <thead>
                        <tr>
                            <th>File</th>
                            <th>Type</th>
                            <th>Cover Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($media as $medium)
                            <tr>
                                <td>{{ $medium->file_path }}</td>
                                <td>{{ $medium->file_type }}</td>
                                <td>{{ $medium->is_cover ? 'Yes' : 'No' }}</td>
                                <td>
                                    <a href="{{ route('media.show', $medium->media_id) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('media.edit', $medium->media_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('media.destroy', $medium->media_id) }}" method="POST" style="display: inline-block;">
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