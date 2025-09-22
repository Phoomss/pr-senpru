@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Laboratories</h1>
                <a href="{{ route('laboratories.create') }}" class="btn btn-primary">Create Laboratory</a>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name (TH)</th>
                            <th>Name (EN)</th>
                            <th>Program</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($laboratories as $laboratory)
                            <tr>
                                <td>{{ $laboratory->name_th }}</td>
                                <td>{{ $laboratory->name_en }}</td>
                                <td>{{ $laboratory->program->program_name_th ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('laboratories.show', $laboratory->lab_id) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('laboratories.edit', $laboratory->lab_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('laboratories.destroy', $laboratory->lab_id) }}" method="POST" style="display: inline-block;">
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