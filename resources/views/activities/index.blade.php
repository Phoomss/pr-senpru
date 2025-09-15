@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Activities</h1>
                <a href="{{ route('activities.create') }}" class="btn btn-primary">Create Activity</a>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activities as $activity)
                            <tr>
                                <td>{{ $activity->title_th }}</td>
                                <td>{{ $activity->activity_date }}</td>
                                <td>
                                    <a href="{{ route('activities.edit', $activity->activity_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('activities.destroy', $activity->activity_id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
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
