@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <!-- Hero Section -->
    <section class="hero-section text-white text-center py-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-3">{{ $program->program_name_th ?? 'ยังไม่ได้ตั้งค่าหลักสูตร' }}</h1>
                    <h2 class="h3 mb-4">{{ $program->program_name_en ?? '' }}</h2>
                    <p class="lead mb-4">
                        หลักสูตรวิศวกรรมซอฟต์แวร์ สาขาวิชาวิศวกรรมซอฟต์แวร์<br>
                        มหาวิทยาลัยราชภัฏสุราษฎร์ธานี
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <button class="btn btn-light btn-lg">
                            <i class="fas fa-book me-2"></i>คู่มือหลักสูตร
                        </button>
                        @auth
                        <a href="{{ route('program.edit') }}" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-edit me-2"></i>แก้ไขหลักสูตร
                        </a>
                        @endauth
                    </div>
                    @if(isset($updatedAt))
                    <div class="mt-4 text-light opacity-75">
                        <i class="fas fa-clock me-2"></i>อัปเดตล่าสุด: {{ $updatedAt->format('d F Y H:i') }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Program Overview -->
    <section class="content-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">ภาพรวมหลักสูตร</h2>
                    <p class="text-muted">ข้อมูลพื้นฐานเกี่ยวกับหลักสูตรวิศวกรรมซอฟต์แวร์</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="info-card h-100">
                        <h3 class="info-title"><i class="fas fa-graduation-cap me-2"></i>ข้อมูลหลักสูตร</h3>
                        <div class="info-item">
                            <span class="info-label">ชื่อปริญญา (ไทย):</span>
                            <span class="info-value">{{ $program->degree_th ?? '-' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">ชื่อปริญญา (อังกฤษ):</span>
                            <span class="info-value">{{ $program->degree_en ?? '-' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">จำนวนหน่วยกิตที่ต้องเรียน:</span>
                            <span class="info-value">{{ $program->credits_required ?? '-' }} หน่วยกิต</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="info-card h-100">
                        <h3 class="info-title"><i class="fas fa-book-open me-2"></i>รายละเอียดการศึกษา</h3>
                        <div class="info-item">
                            <span class="info-label">ภาษาที่ใช้ในการสอน:</span>
                            <span class="info-value">{{ $program->language_th ?? '-' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">ค่าลงทะเบียนต่อปี:</span>
                            <span class="info-value">{{ $program->tuition_fee ? number_format($program->tuition_fee, 2) . ' บาท' : '-' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">หลักสูตรปี:</span>
                            <span class="info-value">{{ $program->curriculum_year ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Career Opportunities -->
    @if($careerOpportunities->count() > 0)
    <section class="content-section bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">อาชีพที่สามารถทำได้หลังสำเร็จการศึกษา</h2>
                    <p class="text-muted">โอกาสในการประกอบอาชีพหลังจากสำเร็จการศึกษา</p>
                </div>
            </div>
            <div class="row g-4">
                @foreach ($careerOpportunities as $opportunity)
                <div class="col-lg-4 col-md-6">
                    <div class="info-card h-100">
                        <h3 class="info-title"><i class="fas fa-briefcase me-2"></i>{{ $opportunity->title_th }}</h3>
                        <p class="info-value">{{ $opportunity->description_th }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Faculty Members -->
    @if($facultyMembers->count() > 0)
    <section class="content-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">อาจารย์ประจำหลักสูตร</h2>
                    <p class="text-muted">บุคลากรผู้มีความเชี่ยวชาญในสาขาวิชา</p>
                </div>
            </div>
            <div class="row g-4">
                @foreach ($facultyMembers->sortBy('display_order') as $faculty)
                <div class="col-lg-4 col-md-6">
                    <div class="faculty-card info-card h-100 text-center">
                        <div class="faculty-img bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                        <div class="faculty-name h5">{{ $faculty->name_th }}</div>
                        <div class="faculty-position text-muted mb-2">{{ $faculty->position_th }}</div>
                        @if($faculty->email)
                        <div class="info-value"><i class="fas fa-envelope me-2"></i>{{ $faculty->email }}</div>
                        @endif
                        @if($faculty->phone)
                        <div class="info-value"><i class="fas fa-phone me-2"></i>{{ $faculty->phone }}</div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Laboratories -->
    @if($laboratories->count() > 0)
    <section class="content-section bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">ห้องปฏิบัติการ</h2>
                    <p class="text-muted">สิ่งอำนวยความสะดวกสำหรับการเรียนการสอน</p>
                </div>
            </div>
            <div class="row g-4">
                @foreach ($laboratories as $lab)
                <div class="col-lg-6">
                    <div class="info-card h-100">
                        <h3 class="info-title"><i class="fas fa-flask me-2"></i>{{ $lab->name_th }}</h3>
                        <p class="info-value">{{ $lab->description_th }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Activities -->
    @if($activities->count() > 0)
    <section class="content-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">กิจกรรมเด่นของนักศึกษา</h2>
                    <p class="text-muted">กิจกรรมที่นักศึกษาเข้าร่วมและจัดขึ้น</p>
                </div>
            </div>
            <div class="row g-4">
                @foreach ($activities as $activity)
                <div class="col-lg-4 col-md-6">
                    <div class="info-card h-100">
                        <h3 class="info-title"><i class="fas fa-calendar-alt me-2"></i>{{ $activity->title_th }}</h3>
                        <p class="info-value">{{ $activity->descript_th }}</p>
                        @if($activity->activity_date)
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-clock me-2"></i>วันที่:</span>
                            <span class="info-value">{{ \Carbon\Carbon::parse($activity->activity_date)->format('d F Y') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Student Works -->
    @if($studentWorks->count() > 0)
    <section class="content-section bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">ผลงานนักศึกษา</h2>
                    <p class="text-muted">ผลงานที่นักศึกษาสร้างขึ้นในระหว่างการศึกษา</p>
                </div>
            </div>
            <div class="row g-4">
                @foreach ($studentWorks as $work)
                <div class="col-lg-6">
                    <div class="info-card h-100">
                        <h3 class="info-title"><i class="fas fa-laptop-code me-2"></i>{{ $work->title_th }}</h3>
                        <p class="info-value">{{ $work->description_th }}</p>
                        @if($work->student_names)
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-users me-2"></i>นักศึกษา:</span>
                            <span class="info-value">{{ $work->student_names }}</span>
                        </div>
                        @endif
                        @if($work->year)
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-calendar me-2"></i>ปี:</span>
                            <span class="info-value">{{ $work->year }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Alumni -->
    @if($alumni->count() > 0)
    <section class="content-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">ศิษย์เก่า</h2>
                    <p class="text-muted">ความสำเร็จของศิษย์เก่าหลังจากสำเร็จการศึกษา</p>
                </div>
            </div>
            <div class="row g-4">
                @foreach ($alumni as $alumnus)
                <div class="col-lg-4 col-md-6">
                    <div class="info-card h-100">
                        <h3 class="info-title"><i class="fas fa-user-graduate me-2"></i>{{ $alumnus->name_th }}</h3>
                        @if($alumnus->position_th)
                        <p class="info-value"><i class="fas fa-briefcase me-2"></i>{{ $alumnus->position_th }}</p>
                        @endif
                        @if($alumnus->company_th)
                        <div class="info-item">
                            <span class="info-label"><i class="fas fa-building me-2"></i>บริษัท:</span>
                            <span class="info-value">{{ $alumnus->company_th }}</span>
                        </div>
                        @endif
                        @if($alumnus->biography_th)
                        <p class="info-value mt-3">{{ $alumnus->biography_th }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Video Section -->
    @if($primaryVideo)
    <section class="content-section bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">วิดีโอแนะนำหลักสูตร</h2>
                    <p class="text-muted">ชมวิดีโอแนะนำหลักสูตรวิศวกรรมซอฟต์แวร์</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="video-container mb-4">
                        <iframe src="{{ $primaryVideo->url }}" allowfullscreen class="w-100 rounded"></iframe>
                    </div>
                    <div class="text-center">
                        <h3>{{ $primaryVideo->title_th }}</h3>
                        <p>{{ $primaryVideo->description_th }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif
</div>

<style>
    .hero-section {
        background: linear-gradient(135deg, #6c5ce7 0%, #5f3dc4 100%);
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="30" r="1.5" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="30" cy="60" r="1.5" fill="rgba(255,255,255,0.1)"/><circle cx="70" cy="70" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="80" r="1" fill="rgba(255,255,255,0.1)"/></svg>');
        background-size: cover;
    }

    .content-section {
        padding: 60px 0;
    }

    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1rem;
        position: relative;
        display: inline-block;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #ffd32a 0%, #6c5ce7 100%);
        border-radius: 2px;
    }

    .info-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        height: 100%;
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .info-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 1.5rem;
    }

    .info-item {
        margin-bottom: 1rem;
        font-size: 1rem;
        line-height: 1.6;
    }

    .info-label {
        font-weight: 600;
        color: #2c3e50;
    }

    .info-value {
        color: #6c757d;
    }

    .faculty-card {
        text-align: center;
        margin-bottom: 30px;
    }

    .faculty-img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        margin: 0 auto 15px;
    }

    .faculty-name {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 5px;
    }

    .faculty-position {
        color: #6c757d;
        font-size: 0.9rem;
    }

    .video-container {
        position: relative;
        padding-bottom: 56.25%;
        height: 0;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }

    @media (max-width: 768px) {
        .hero-section {
            padding: 40px 0;
        }

        .section-title {
            font-size: 1.75rem;
        }

        .info-card {
            padding: 20px;
        }
    }
</style>
@endsection