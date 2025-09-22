@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>{{ $facultyMember->name_th }}</h1>
                <p><strong>Name (EN):</strong> {{ $facultyMember->name_en }}</p>
                <p><strong>Position (TH):</strong> {{ $facultyMember->position_th }}</p>
                <p><strong>Position (EN):</strong> {{ $facultyMember->position_en }}</p>
                <p><strong>Email:</strong> {{ $facultyMember->email }}</p>
                <p><strong>Phone:</strong> {{ $facultyMember->phone }}</p>
                <p><strong>Biography (TH):</strong> {{ $facultyMember->biography_th }}</p>
                <p><strong>Biography (EN):</strong> {{ $facultyMember->biography_en }}</p>
                <p><strong>Display Order:</strong> {{ $facultyMember->display_order }}</p>
                <a href="{{ route('faculty-members.edit', $facultyMember->faculty_id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('faculty-members.destroy', $facultyMember->faculty_id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
                <a href="{{ route('faculty-members.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>
@endsection