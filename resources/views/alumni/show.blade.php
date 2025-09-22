@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>{{ $alumnus->name_th }}</h1>
                <p><strong>Name (EN):</strong> {{ $alumnus->name_en }}</p>
                <p><strong>Position (TH):</strong> {{ $alumnus->position_th }}</p>
                <p><strong>Position (EN):</strong> {{ $alumnus->position_en }}</p>
                <p><strong>Company (TH):</strong> {{ $alumnus->company_th }}</p>
                <p><strong>Company (EN):</strong> {{ $alumnus->company_en }}</p>
                <p><strong>Program:</strong> {{ $alumnus->program->program_name_th ?? 'N/A' }}</p>
                <p><strong>Biography (TH):</strong> {{ $alumnus->biography_th }}</p>
                <p><strong>Biography (EN):</strong> {{ $alumnus->biography_en }}</p>
                <a href="{{ route('alumni.edit', $alumnus->alumnus_id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('alumni.destroy', $alumnus->alumnus_id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
                <a href="{{ route('alumni.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>
@endsection