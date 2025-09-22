@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>{{ $laboratory->name_th }}</h1>
                <p><strong>Name (EN):</strong> {{ $laboratory->name_en }}</p>
                <p><strong>Program:</strong> {{ $laboratory->program->program_name_th ?? 'N/A' }}</p>
                <p><strong>Description (TH):</strong> {{ $laboratory->description_th }}</p>
                <p><strong>Description (EN):</strong> {{ $laboratory->description_en }}</p>
                <a href="{{ route('laboratories.edit', $laboratory->lab_id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('laboratories.destroy', $laboratory->lab_id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
                <a href="{{ route('laboratories.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>
@endsection