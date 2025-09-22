<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $title ?? 'PR-SENPRU' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #6c5ce7;
            --secondary-color: #5f3dc4;
            --accent-color: #ffd32a;
            --light-color: #f8f9fa;
            --dark-color: #2c3e50;
            --text-color: #0f172a;
            --gray-color: #6c757d;
        }
        
        body {
            font-family: 'Sarabun', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fb;
            color: var(--text-color);
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            color: white !important;
        }
        
        .nav-link {
            color: rgba(255,255,255,0.85) !important;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .nav-link:hover {
            color: white !important;
            background: rgba(255,255,255,0.1);
            border-radius: 4px;
        }
        
        .container-main {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(15,23,42,0.06);
        }
        
        .btn {
            border-radius: 8px;
            padding: 8px 16px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: var(--primary-color);
            border: none;
        }
        
        .btn-primary:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: var(--gray-color);
            border: none;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #e6eef8;
            text-align: left;
        }
        
        th {
            background: #f1f5f9;
            font-weight: 600;
        }
        
        form.inline {
            display: inline;
        }
        
        .form-row {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            font-size: 14px;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-color);
        }
        
        input[type=text], input[type=email], input[type=number], input[type=password], input[type=url], textarea, select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d1e3f3;
            border-radius: 8px;
            box-sizing: border-box;
            background: #fbfdff;
            font-family: 'Sarabun', sans-serif;
            transition: all 0.3s ease;
        }
        
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 4px 12px rgba(108, 92, 231, 0.15);
        }
        
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .responsive-table {
            width: 100%;
            overflow-x: auto;
        }
        
        .admin-nav {
            margin-bottom: 25px;
            padding: 20px;
            background: #f1f5f9;
            border-radius: 10px;
        }
        
        .admin-nav h3 {
            margin-top: 0;
            margin-bottom: 15px;
            color: var(--dark-color);
            font-weight: 600;
        }
        
        .admin-nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        
        .admin-nav li {
            margin: 0;
        }
        
        .admin-nav a {
            display: inline-block;
            padding: 10px 16px;
            background: white;
            border-radius: 8px;
            text-decoration: none;
            color: var(--dark-color);
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .admin-nav a:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(108, 92, 231, 0.2);
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #d1fae5;
        }
        
        .footer {
            background: var(--dark-color);
            color: white;
            padding: 40px 0 20px;
            margin-top: 50px;
        }
        
        .footer h4 {
            color: white;
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer h4::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--accent-color);
            border-radius: 2px;
        }
        
        .footer p {
            color: #cbd5e1;
            line-height: 1.8;
        }
        
        .footer ul {
            list-style: none;
            padding: 0;
        }
        
        .footer ul li {
            margin-bottom: 12px;
        }
        
        .footer ul li a {
            color: #cbd5e1;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer ul li a:hover {
            color: var(--accent-color);
            padding-left: 5px;
        }
        
        .footer .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .footer .social-links a:hover {
            background: var(--accent-color);
            color: var(--dark-color);
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            margin-top: 30px;
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
        }
        
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 50px;
            font-size: 20px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(108, 92, 231, 0.3);
            display: none;
            z-index: 9999;
            transition: all 0.3s ease;
        }
        
        .back-to-top:hover {
            background: var(--secondary-color);
            transform: translateY(-3px);
        }
        
        /* responsive rules */
        @media (max-width: 768px) {
            .container-main {
                margin: 15px;
                padding: 15px;
            }
            
            .admin-nav ul {
                flex-direction: column;
            }
            
            .admin-nav a {
                width: 100%;
                text-align: center;
            }
            
            .footer .row > div {
                margin-bottom: 30px;
            }
            
            .back-to-top {
                bottom: 20px;
                right: 20px;
                width: 40px;
                height: 40px;
                line-height: 40px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-graduation-cap me-2"></i>PR-SENPRU
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="/">หน้าแรก</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                จัดการข้อมูล
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('program.edit') }}">ข้อมูลหลักสูตร</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('activities.index') }}">กิจกรรม</a></li>
                                <li><a class="dropdown-item" href="{{ route('career-opportunities.index') }}">อาชีพหลังเรียน</a></li>
                                <li><a class="dropdown-item" href="{{ route('faculty-members.index') }}">อาจารย์</a></li>
                                <li><a class="dropdown-item" href="{{ route('laboratories.index') }}">ห้องปฏิบัติการ</a></li>
                                <li><a class="dropdown-item" href="{{ route('student-works.index') }}">ผลงานนักศึกษา</a></li>
                                <li><a class="dropdown-item" href="{{ route('alumni.index') }}">ศิษย์เก่า</a></li>
                                <li><a class="dropdown-item" href="{{ route('videos.index') }}">วิดีโอ</a></li>
                                <li><a class="dropdown-item" href="{{ route('media.index') }}">สื่อ</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button class="btn btn-outline-light ms-2" type="submit">
                                    <i class="fas fa-sign-out-alt me-1"></i>ออกจากระบบ
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>เข้าสู่ระบบ
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-main">
        <main>
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <h4>เกี่ยวกับเรา</h4>
                    <p>
                        ระบบประชาสัมพันธ์หลักสูตรวิศวกรรมซอฟต์แวร์ สาขาวิชาวิศวกรรมซอฟต์แวร์
                        มหาวิทยาลัยราชภัฏสุราษฎร์ธานี
                    </p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h4>เมนูหลัก</h4>
                    <ul>
                        <li><a href="/">หน้าแรก</a></li>
                        <li><a href="#">ข้อมูลหลักสูตร</a></li>
                        <li><a href="#">อาจารย์</a></li>
                        <li><a href="#">กิจกรรม</a></li>
                        <li><a href="#">ผลงาน</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4>ลิงก์สำคัญ</h4>
                    <ul>
                        <li><a href="#">เว็บไซต์มหาวิทยาลัย</a></li>
                        <li><a href="#">สำนักงานอธิการบดี</a></li>
                        <li><a href="#">กองพัฒนานักศึกษา</a></li>
                        <li><a href="#">งานวิชาการ</a></li>
                        <li><a href="#">ติดต่อเรา</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4>ติดต่อเรา</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            มหาวิทยาลัยราชภัฏสุราษฎร์ธานี
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i>
                            077-234-5678
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i>
                            info@senpru.ac.th
                        </li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 ระบบประชาสัมพันธ์หลักสูตรวิศวกรรมซอฟต์แวร์. สงวนลิขสิทธิ์.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top">
        <i class="fas fa-arrow-up"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Back to top button
        window.addEventListener('scroll', function() {
            const backToTop = document.querySelector('.back-to-top');
            if (window.pageYOffset > 300) {
                backToTop.style.display = 'block';
            } else {
                backToTop.style.display = 'none';
            }
        });
        
        // Smooth scroll for back to top
        document.querySelector('.back-to-top').addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
</body>
</html>