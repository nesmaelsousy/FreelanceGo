@extends('master')

@section('content')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Tajawal', sans-serif;
        }

        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4cc9f0;
            --warning: #f72585;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --border-radius: 12px;
            --box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        body {
            background-color: #f6f9fc;
            color: var(--dark);
            direction: rtl;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: linear-gradient(135deg, #f0f4ff, #f9f0ff);
            background-attachment: fixed;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* ===== Navbar ===== */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 15px 5%;
            color: white;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .navbar-brand {
            font-size: 1.8rem;
            user-select: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand i {
            color: var(--success);
        }

        .navbar-content {
            display: flex;
            align-items: center;
            gap: 30px;
            flex: 1;
        }

        .navbar-links {
            list-style: none;
            display: flex;
            gap: 25px;
            flex: 1;
            justify-content: center;
        }

        .navbar-links li a {
            color: white;
            text-decoration: none;
            font-size: 1.1rem;
            padding: 8px 16px;
            border-radius: 30px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .navbar-links li a:hover,
        .navbar-links li a.active {
            background-color: rgba(255, 255, 255, 0.15);
        }

        .navbar-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn-apply {
            background: white;
            color: var(--primary);
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-apply:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        /* ===== Profile Layout ===== */
        .profile-layout {
            display: flex;
            padding: 30px 5%;
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        /* ===== Sidebar ===== */
        .profile-sidebar {
            width: 280px;
            flex-shrink: 0;
        }

        .sidebar-card {
            background-color: #fff;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border: 1px solid transparent;
            position: relative;
            overflow: hidden;
            margin-bottom: 25px;
        }

        .sidebar-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
            border-color: var(--primary);
        }

        .sidebar-card::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
            transition: var(--transition);
        }

        .sidebar-card:hover::after {
            width: 8px;
        }

        .sidebar-title {
            font-size: 1.3rem;
            color: var(--primary);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light-gray);
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 12px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            color: var(--dark);
            text-decoration: none;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: linear-gradient(to right, rgba(67, 97, 238, 0.1), rgba(114, 9, 183, 0.05));
            color: var(--primary);
            transform: translateX(-5px);
        }

        .sidebar-menu i {
            width: 20px;
            text-align: center;
        }

        /* ===== Profile Content ===== */
        .profile-content {
            flex: 1;
        }

        .profile-header {
            display: flex;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: var(--border-radius);
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            box-shadow: var(--box-shadow);
            position: relative;
            overflow: hidden;
            flex-wrap: wrap;
        }

        .profile-header::before {
            content: "";
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .profile-header::after {
            content: "";
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .profile-image-container {
            position: relative;
            margin-left: 30px;
            z-index: 2;
        }

        .profile-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }

        .verified-badge {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background: var(--success);
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid white;
            font-size: 14px;
        }

        .profile-info {
            flex: 1;
            position: relative;
            z-index: 2;
            min-width: 250px;
        }

        .profile-name {
            font-size: 1.8rem;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .verified-text {
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .profile-email {
            margin-bottom: 20px;
            opacity: 0.9;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* التعديل الجديد: إحصائيات وزر التعديل في صف واحد */
        .profile-stats-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            margin-top: 20px;
            position: relative;
            z-index: 2;
        }

        .profile-stats {
            display: flex;
            gap: 15px;
            justify-content: center;
            width: 100%;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: center;
            padding: 15px 20px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius);
            min-width: 120px;
            transition: var(--transition);
            cursor: pointer;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.25);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 5px;
            transition: var(--transition);
        }

        .stat-item:hover .stat-value {
            transform: scale(1.1);
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .completed {
            color: var(--success);
        }

        .in-progress {
            color: #ffcc00;
        }

        .cancelled {
            color: var(--warning);
        }

        /* زر التعديل الجديد */
        .btn-edit-container {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .btn-edit {
            background: rgba(255, 255, 255, 0.9);
            color: var(--primary);
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: var(--transition);
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-edit:hover {
            background: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        /* ===== Profile Details ===== */
        .profile-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .detail-card {
            background-color: #fff;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border: 1px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .detail-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
            border-color: var(--primary);
        }

        .detail-card::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
            transition: var(--transition);
        }

        .detail-card:hover::after {
            width: 8px;
        }

        .card-title {
            font-size: 1.3rem;
            color: var(--primary);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light-gray);
        }

        .detail-row {
            display: flex;
            margin-bottom: 15px;
        }

        .detail-label {
            width: 140px;
            font-weight: 600;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .detail-value {
            flex: 1;
            color: var(--gray);
        }

        /* ===== Projects Section ===== */
        .projects-section {
            margin-top: 30px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .section-header h2 {
            font-size: 1.8rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        .project-card {
            background-color: #fff;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            transition: var(--transition);
            border: 1px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
            border-color: var(--primary);
        }

        .project-card::after {
            content: "";
            position: absolute;
            top: 0;
            right: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
            transition: var(--transition);
        }

        .project-card:hover::after {
            width: 8px;
        }

        .project-title {
            font-size: 1.2rem;
            color: var(--primary);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .project-desc {
            color: var(--gray);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .project-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            background: var(--light-gray);
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 0.85rem;
        }

        .meta-item i {
            color: var(--primary);
        }

        .project-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: bold;
        }

        .status-completed {
            background: rgba(76, 201, 240, 0.15);
            color: var(--success);
        }

        .status-progress {
            background: rgba(255, 204, 0, 0.15);
            color: #ffcc00;
        }

        .status-cancelled {
            background: rgba(247, 37, 133, 0.15);
            color: var(--warning);
        }

        /* ===== Footer ===== */
        .footer {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            padding: 30px 5%;
            margin-top: 50px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 20px;
        }

        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-column h3::after {
            content: "";
            position: absolute;
            bottom: 0;
            right: 0;
            width: 40px;
            height: 3px;
            background-color: var(--success);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links li a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
        }

        .footer-links li a:hover {
            color: white;
            transform: translateX(-5px);
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--success);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }

        /* ===== Modal Styles ===== */
        .modal-header {
            border-bottom: 1px solid var(--light-gray);
            padding: 15px 20px;
        }

        .modal-title {
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            border-top: 1px solid var(--light-gray);
            padding: 15px 20px;
        }

        .btn-save {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: bold;
            transition: var(--transition);
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(67, 97, 238, 0.25);
        }

        .btn-close {
            background: var(--light-gray);
            color: var(--gray);
            border: none;
            padding: 10px 20px;
            border-radius: 30px;
            font-weight: bold;
            transition: var(--transition);
        }

        .btn-close:hover {
            background: #e2e6ea;
        }

        /* ===== Responsive Design ===== */
        @media (max-width: 992px) {
            .profile-layout {
                flex-direction: column;
            }

            .profile-sidebar {
                width: 100%;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .profile-image-container {
                margin-left: 0;
                margin-bottom: 20px;
            }

            .profile-stats {
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            .navbar-container {
                flex-direction: column;
                gap: 15px;
            }

            .navbar-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .profile-stats {
                flex-direction: column;
            }

            .detail-row {
                flex-direction: column;
                gap: 5px;
            }

            .detail-label {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .profile-header {
                padding: 20px;
            }

            .projects-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr;
            }

            .stat-item {
                min-width: 100px;
                padding: 12px 15px;
            }

            .stat-value {
                font-size: 1.6rem;
            }
        }
    </style>
    {{-- edit profile  --}}
    <div class="modal fade p-3 " id="edit" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content ">
                <div class="modal-header">
                    <h5 class="modal-title"> تعديل الملف الشخصي </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- {{ dd($guard) }} --}}
                    <form id="editProfileForm" action="{{ route($guard . '.profile.update', $user->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- صورة الشخصية --}}
                        <div class=" d-flex justify-content-around align-items-center ">
                            <div class="personalImage text-center">
                                <label for="avatar" class="cursor-pointer">
                                    <img name="avatar" class="img-avatar"
                                        src="{{ asset(optional($user->image)->url ?? 'admin_assets_rtl/images/avatars/avatar-removebg-preview.png') }}"
                                        alt="الصورة الشخصية " width="200" height="200">
                                </label>
                                <div class="mt-2">
                                    <small class="text-center">الصورة الشخصية (انقر على الصورة لتغييرها ) </small>
                                </div>
                                <div class="d-none">
                                    <x-form.file accept=".jpg,.png,.svg,.jpeg" name="avatar" id="avatar" />
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div>
                                    <x-form.input label="الاسم المستخدم " type="text" name="username"
                                        placeholder="اسم المستخدم " :oldVal="old('username', $user->username)" />
                                </div>
                                <div class="mt-3">
                                    <x-form.input label=" البريد الالكتروني  " type="email" name="email"
                                        :oldVal="old('email', $user->email)" disabled disabled="true" />
                                </div>


                            </div>
                        </div>

                        <hr>
                        <div class="row mx-auto">
                            <div class="row ms-1">
                                <div class="col-md-6 mb-3">
                                    <x-form.input label="الاسم بالكامل " type="text" name="fullname"
                                        placeholder="اسم المستقل" :oldVal="old('fullname', $user->fullname)" />
                                </div>

                            </div>
                            <div class="row ms-1">
                                <div class="col-md-6 mb-3">
                                    <x-form.input label="رقم الهاتف " type="text" name="phone"
                                        placeholder="رقم الهاتف " :oldVal="old('phone', $user->phone)" />
                                </div>
                                <div class="col-md-6 mb-3">
                                    <x-form.input label="  المدينة  " type="text" name="country"
                                        placeholder="المدينة / الدولة " :oldVal="old('country', $user->country)" />
                                </div>
                            </div>
                            <div class="row ms-1">
                                <div class="col-md-12 mb-3">
                                    <x-form.textarea label=" نبذة شخصية" rows="5" name="bio" placeholder=""
                                        :oldVal="old('bio', $user->bio)" />
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">اغلاق</button>
                            <button type="submit" class="btn text-white" style="background-color: #7212df;">اضافة
                            </button>
                        </div>
                    </form>


                </div>



            </div>
        </div>
    </div>

    <div class="profile-layout">
        @include('web.partside')

        <!-- محتوى البروفايل -->
        <div class="profile-content">
            <div class="profile-header">
                <div class="profile-image-container">

                    <img id="displayImage"
                       src="{{ $user->image ? asset('storage/' . $user->image->url) : asset('admin_assets_rtl/images/avatars/avatar-removebg-preview.png') }}"
                        alt="صورة العميل" class="profile-image">
                    <div class="verified-badge">
                        <i class="fas fa-check"></i>
                    </div>
                </div>
                <div class="profile-info">
                    <h2 class="profile-name" id="displayUsername">
                        {{ $user->username }}
                        <span class="verified-text">
                            <i class="fas fa-check-circle"></i> موثق
                        </span>
                    </h2>
                    <p class="profile-email"><i class="fas fa-envelope"></i> {{ $user->email }}</p>
                </div>

                <!-- التعديل الجديد: إحصائيات وزر التعديل في أسفل المكون -->
                <div class="profile-stats-container">
                    <div class="profile-stats">
                        <div class="stat-item">
                            <div class="stat-value completed">{{ $user->completed_projects }}</div>
                            <div class="stat-label">مكتملة</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value in-progress">5</div>
                            <div class="stat-label">قيد التنفيذ</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value cancelled">3</div>
                            <div class="stat-label">ملغية</div>
                        </div>
                    </div>

                    <div class="btn-edit-container">
                        <button class="btn-edit" data-bs-toggle="modal" data-bs-target="#edit">
                            <i class="fas fa-edit"></i> تعديل الملف الشخصي
                        </button>
                    </div>
                </div>
            </div>

            <div class="profile-details">
                <div class="detail-card">
                    <h3 class="card-title"><i class="fas fa-user-circle"></i> المعلومات الشخصية</h3>

                    <div class="detail-row">
                        <div class="detail-label"><i class="fas fa-user"></i> الاسم الكامل:</div>
                        <div class="detail-value" id="displayFullname">{{ $user->fullname }}</div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label"><i class="fas fa-calendar"></i> تاريخ الانضمام:</div>
                        <div class="detail-value">{{ $user->created_at->diffForHumans() }}</div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label"><i class="fas fa-map-marker-alt"></i> البلد:</div>
                        <div class="detail-value" id="displayCountry">{{ $user->country }}</div>
                    </div>

                    <div class="detail-row">
                        <div class="detail-label"><i class="fas fa-phone"></i> رقم الهاتف:</div>
                        <div class="detail-value" id="displayPhone">{{ $user->phone }}</div>
                    </div>
                </div>


                <div class="detail-card">
                    <h3 class="card-title"><i class="fas fa-file-alt"></i> الوصف الشخصي</h3>
                    <p class="project-desc" id="displayBio">{{ $user->bio }}</p>
                </div>


            </div>


        </div>

    </div>
@endsection
@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
          $(document).ready(function() {
            $('#avatar').on('change', function() {
                let file = this.files[0];

                let reader = new FileReader();
                reader.onload = function(e) {
                    $('.img-avatar').attr('src', e.target.result);
                };
                reader.readAsDataURL(file);

            });
        });
    </script>
    {{-- <script>
$(document).ready(function() {
    // عرض صورة المعاينة عند اختيار صورة جديدة
    $('#avatar').on('change', function(e) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('.img-avatar').attr('src', e.target.result);
        }
        reader.readAsDataURL(this.files[0]);
    });

    $('#editProfileForm').submit(function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        var submitBtn = $(this).find('button[type="submit"]');
        var originalText = submitBtn.html();
        
        // تعطيل الزر وعرض مؤشر التحميل
        submitBtn.prop('disabled', true).html(`
            <span class="spinner-border spinner-border-sm me-2" role="status"></span>
            جاري الحفظ...
        `);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                // إخفاء المودال
                $('#edit').modal('hide');
                
                // تحديث البيانات في الصفحة
                if(response.user) {
                    updateProfileDisplay(response.user);
                }
                
                // عرض رسالة نجاح
                Swal.fire({
                    icon: 'success',
                    title: 'تم!',
                    text: 'تم تحديث الملف الشخصي بنجاح',
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function(xhr) {
                // إعادة تفعيل الزر
                submitBtn.prop('disabled', false).html(originalText);
                
                // عرض الأخطاء
                handleFormErrors(xhr);
            },
            complete: function() {
                // إعادة تفعيل الزر
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });
    
    function updateProfileDisplay(user) {
        $('#displayUsername').html(`
            ${user.username}
            <span class="verified-text">
                <i class="fas fa-check-circle"></i> موثق
            </span>
        `);
        $('#displayFullname').text(user.fullname || 'غير مذكور');
        $('#displayPhone').text(user.phone || 'غير مذكور');
        $('#displayCountry').text(user.country || 'غير مذكور');
        $('#displayBio').text(user.bio || 'لا يوجد وصف');
        
        if(user.avatar_url) {
            $('#displayImage').attr('src', user.avatar_url);
        }
    }
    
    function handleFormErrors(xhr) {
        // إزالة الأخطاء السابقة
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        
        if(xhr.responseJSON && xhr.responseJSON.errors) {
            var errors = xhr.responseJSON.errors;
            
            $.each(errors, function(key, value) {
                var input = $('[name="' + key + '"]');
                var formGroup = input.closest('.mb-3');
                
                input.addClass('is-invalid');
                formGroup.append('<div class="invalid-feedback">' + value[0] + '</div>');
            });
            
            // الانتقال إلى أول خطأ
            $('.is-invalid').first().focus();
            
            // عرض رسالة الخطأ العامة
            Swal.fire({
                icon: 'error',
                title: 'خطأ في المدخلات',
                text: 'يرجى مراجعة البيانات المدخلة',
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'خطأ',
                text: 'حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى.',
            });
        }
    }
    
    // إعادة تعيين النموذج عند إغلاق المودال
    $('#edit').on('hidden.bs.modal', function() {
        $('#editProfileForm')[0].reset();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        $('.text-danger').remove();
        
        // إعادة الصورة الأصلية في المعاينة
        var originalSrc = "{{ asset(optional($user->image)->url ?? 'admin_assets_rtl/images/avatars/avatar-removebg-preview.png') }}";
        $('.img-avatar').attr('src', originalSrc);
    });
});
</script> --}}
@endsection
