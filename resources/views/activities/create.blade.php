@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Create Activity</h1>
                <form action="{{ route('activities.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="program_id">Program</label>
                        <select name="program_id" id="program_id" class="form-control">
                            @foreach ($programs as $program)
                                <option value="{{ $program->program_id }}">{{ $program->program_name_th }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="title_th">Title (Thai)</label>
                        <input type="text" name="title_th" id="title_th" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="descript_th">Description (Thai)</label>
                        <textarea name="descript_th" id="descript_th" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="activity_date">Activity Date</label>
                        <input type="date" name="activity_date" id="activity_date" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Create</button>
                </form>
            </div>
        </div>
    </div>
@endsection
