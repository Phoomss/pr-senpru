@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Alumni</h1>
                <a href="{{ route('alumni.create') }}" class="btn btn-primary">Create Alumnus</a>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name (TH)</th>
                            <th>Name (EN)</th>
                            <th>Position (TH)</th>
                            <th>Position (EN)</th>
                            <th>Company (TH)</th>
                            <th>Company (EN)</th>
                            <th>Program</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alumni as $alumnus)
                            <tr>
                                <td>{{ $alumnus->name_th }}</td>
                                <td>{{ $alumnus->name_en }}</td>
                                <td>{{ $alumnus->position_th }}</td>
                                <td>{{ $alumnus->position_en }}</td>
                                <td>{{ $alumnus->company_th }}</td>
                                <td>{{ $alumnus->company_en }}</td>
                                <td>{{ $alumnus->program->program_name_th ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('alumni.show', $alumnus->alumnus_id) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('alumni.edit', $alumnus->alumnus_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('alumni.destroy', $alumnus->alumnus_id) }}" method="POST" style="display: inline-block;">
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