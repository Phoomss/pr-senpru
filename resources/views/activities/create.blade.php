@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-calendar-plus me-2"></i>เพิ่มกิจกรรมใหม่</h2>
            <a href="{{ route('activities.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>กลับไปรายการกิจกรรม
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>ข้อมูลกิจกรรม</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('activities.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="program_id" class="form-label">หลักสูตร <span class="text-danger">*</span></label>
                        <select name="program_id" id="program_id" class="form-select" required>
                            <option value="">เลือกหลักสูตร</option>
                            @foreach ($programs as $program)
                            <option value="{{ $program->program_id }}">{{ $program->program_name_th }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="title_th" class="form-label">ชื่อกิจกรรม (ไทย) <span class="text-danger">*</span></label>
                        <input type="text" name="title_th" id="title_th" class="form-control" required placeholder="เช่น การประกวดโครงงาน">
                    </div>

                    <div class="mb-3">
                        <label for="descript_th" class="form-label">รายละเอียดกิจกรรม (ไทย)</label>
                        <textarea name="descript_th" id="descript_th" class="form-control" rows="4" placeholder="รายละเอียดกิจกรรม"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="activity_date" class="form-label">วันที่จัดกิจกรรม</label>
                        <input type="date" name="activity_date" id="activity_date" class="form-control">
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i>บันทึกกิจกรรม
                        </button>
                        <a href="{{ route('activities.index') }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times me-2"></i>ยกเลิก
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
