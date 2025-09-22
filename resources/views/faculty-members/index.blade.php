@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Faculty Members</h1>
                <a href="{{ route('faculty-members.create') }}" class="btn btn-primary">Create Faculty Member</a>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name (TH)</th>
                            <th>Name (EN)</th>
                            <th>Position (TH)</th>
                            <th>Position (EN)</th>
                            <th>Display Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($facultyMembers as $facultyMember)
                            <tr>
                                <td>{{ $facultyMember->name_th }}</td>
                                <td>{{ $facultyMember->name_en }}</td>
                                <td>{{ $facultyMember->position_th }}</td>
                                <td>{{ $facultyMember->position_en }}</td>
                                <td>{{ $facultyMember->display_order }}</td>
                                <td>
                                    <a href="{{ route('faculty-members.show', $facultyMember->faculty_id) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('faculty-members.edit', $facultyMember->faculty_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('faculty-members.destroy', $facultyMember->faculty_id) }}" method="POST" style="display: inline-block;">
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