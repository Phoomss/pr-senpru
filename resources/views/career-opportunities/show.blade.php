@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>{{ $careerOpportunity->title_th }}</h1>
                <p><strong>Title (EN):</strong> {{ $careerOpportunity->title_en }}</p>
                <p><strong>Program:</strong> {{ $careerOpportunity->program->program_name_th ?? 'N/A' }}</p>
                <p><strong>Description (TH):</strong> {{ $careerOpportunity->description_th }}</p>
                <p><strong>Description (EN):</strong> {{ $careerOpportunity->description_en }}</p>
                <a href="{{ route('career-opportunities.edit', $careerOpportunity->opportunity_id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('career-opportunities.destroy', $careerOpportunity->opportunity_id) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
                <a href="{{ route('career-opportunities.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>
@endsection