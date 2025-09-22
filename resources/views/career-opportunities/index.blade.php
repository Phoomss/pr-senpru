@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Career Opportunities</h1>
                <a href="{{ route('career-opportunities.create') }}" class="btn btn-primary">Create Career Opportunity</a>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title (TH)</th>
                            <th>Title (EN)</th>
                            <th>Program</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($careerOpportunities as $careerOpportunity)
                            <tr>
                                <td>{{ $careerOpportunity->title_th }}</td>
                                <td>{{ $careerOpportunity->title_en }}</td>
                                <td>{{ $careerOpportunity->program->program_name_th ?? 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('career-opportunities.show', $careerOpportunity->opportunity_id) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('career-opportunities.edit', $careerOpportunity->opportunity_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('career-opportunities.destroy', $careerOpportunity->opportunity_id) }}" method="POST" style="display: inline-block;">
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