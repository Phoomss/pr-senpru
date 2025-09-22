@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-edit me-2"></i>แก้ไขข้อมูลหลักสูตร</h2>
            <a href="{{ url('/') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>กลับไปหน้าหลัก
            </a>
        </div>

        @if($errors->any())
        <div class="alert alert-danger">
            <h5 class="alert-heading"><i class="fas fa-exclamation-circle me-2"></i>มีข้อผิดพลาด:</h5>
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>ข้อมูลหลักสูตร</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('program.update') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="program_name_th" class="form-label">ชื่อหลักสูตร (ไทย) <span class="text-danger">*</span></label>
                                <input id="program_name_th" name="program_name_th" type="text" class="form-control" value="{{ old('program_name_th', $program->program_name_th) }}" required placeholder="เช่น วิศวกรรมซอฟต์แวร์">
                            </div>

                            <div class="mb-3">
                                <label for="degree_th" class="form-label">ชื่อปริญญา (ไทย)</label>
                                <input id="degree_th" name="degree_th" type="text" class="form-control" value="{{ old('degree_th', $program->degree_th) }}" placeholder="เช่น วิศวกรรมศาสตรบัณฑิต">
                            </div>

                            <div class="mb-3">
                                <label for="credits_required" class="form-label">จำนวนหน่วยกิตที่ต้องเรียน</label>
                                <input id="credits_required" name="credits_required" type="number" min="0" class="form-control" value="{{ old('credits_required', $program->credits_required) }}" placeholder="เช่น 132">
                            </div>

                            <div class="mb-3">
                                <label for="language_th" class="form-label">ภาษาที่ใช้ในการสอน</label>
                                <input id="language_th" name="language_th" type="text" class="form-control" value="{{ old('language_th', $program->language_th) }}" placeholder="เช่น ไทย และ อังกฤษ">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="program_name_en" class="form-label">ชื่อหลักสูตร (อังกฤษ)</label>
                                <input id="program_name_en" name="program_name_en" type="text" class="form-control" value="{{ old('program_name_en', $program->program_name_en) }}" placeholder="เช่น Software Engineering">
                            </div>

                            <div class="mb-3">
                                <label for="degree_en" class="form-label">ชื่อปริญญา (อังกฤษ)</label>
                                <input id="degree_en" name="degree_en" type="text" class="form-control" value="{{ old('degree_en', $program->degree_en) }}" placeholder="เช่น Bachelor of Engineering">
                            </div>

                            <div class="mb-3">
                                <label for="tuition_fee" class="form-label">ค่าลงทะเบียนต่อปี</label>
                                <textarea id="tuition_fee" name="tuition_fee" class="form-control" placeholder="รายละเอียดค่าเล่าเรียน">{{ old('tuition_fee', $program->tuition_fee) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="curriculum_year" class="form-label">ปีหลักสูตร</label>
                                <input id="curriculum_year" name="curriculum_year" type="text" class="form-control" value="{{ old('curriculum_year', $program->curriculum_year) }}" placeholder="เช่น 2565">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i>บันทึกการเปลี่ยนแปลง
                        </button>
                        <a href="{{ url('/') }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times me-2"></i>ยกเลิก
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

