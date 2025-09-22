@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1>Create Faculty Member</h1>
                <form action="{{ route('faculty-members.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="program_id">Program</label>
                        <select name="program_id" id="program_id" class="form-control" required>
                            <option value="">Select Program</option>
                            @foreach ($programs as $program)
                                <option value="{{ $program->program_id }}">{{ $program->program_name_th }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="name_th">Name (TH)</label>
                        <input type="text" name="name_th" id="name_th" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="name_en">Name (EN)</label>
                        <input type="text" name="name_en" id="name_en" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="position_th">Position (TH)</label>
                        <input type="text" name="position_th" id="position_th" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="position_en">Position (EN)</label>
                        <input type="text" name="position_en" id="position_en" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="biography_th">Biography (TH)</label>
                        <textarea name="biography_th" id="biography_th" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="biography_en">Biography (EN)</label>
                        <textarea name="biography_en" id="biography_en" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="display_order">Display Order</label>
                        <input type="number" name="display_order" id="display_order" class="form-control" min="0" value="0">
                    </div>
                    <button type="submit" class="btn btn-primary">Create</button>
                    <a href="{{ route('faculty-members.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection