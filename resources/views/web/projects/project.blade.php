@extends('master')
@section('content')
    @push('css')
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
    @endpush
    {{-- add project  --}}
    <div class="modal fade" id="addProject" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" style="" id="exampleModalLabel">اضافة مشروع جديد </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form_add" action="{{ route('web.addProject') }}" id="form_add"
                        enctype="multipart/form-data" method="POST">
                        @csrf
                        <div class="mb-2 form-group">
                            <label class="form-label">عنوان المشروع</label>
                            <input placeholder=" عنوان المشروع" name="title" class="form-control" type="text">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-2 form-group">
                            <label class="form-label"> ميزانية المشروع</label>
                            <input id="phone" placeholder="  ميزانية المشروع  " name="budget" class="form-control">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-2 form-group">
                            <label class="form-label"> مدة المشروع بالايام</label>
                            <input id="email" placeholder="   مدة المشروع بالايام" name="duration" class="form-control">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-2 form-group">
                            <label class="form-label">تاريخ الانتهاء</label>
                            <input id="deadline" type="date" name="deadline" class="form-control">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-2 form-group">
                            <label class="form-label"> وصف توضيحي للمشروع </label>
                            <textarea placeholder="   وصف توضيحي للمشروع " name="desc" class="form-control"></textarea>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="modal-footer d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> اغلاق</button>
                            <button type="submit" style="background-color: #7212df" class="btn text-white"> نشر</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    {{-- edit project  --}}
    @foreach ($projects as $project)
        <div class="modal fade" id="edit-modal{{ $project->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel"> تعديل مشروع جديد</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form class="form_edit" id="form_edit" enctype="multipart/form-data"
                            action="{{ route('web.UpdateProject', $project->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="id" id="id" class="form-control">

                            <div class="mb-2 form-group">
                                <label class="form-label"> عنوان المشروع </label>
                                <input id="edit_title" placeholder=" عنوان المشروع " name="title" value="{{ old('title', $project->title) }}" class="form-control"
                                    type="text">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="mb-2 form-group">
                                <label class="form-label"> ميزانية المشروع </label>
                                <input id="edit_budget" placeholder="  ميزانية المشروع" value="{{ old('budget', $project->budget) }}" name="budget" class="form-control"
                                    type="text">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="mb-2 form-group">
                                <label class="form-label"> مدة المشروع </label>
                                <input id="edit_duration" placeholder="  مدة المشروع " name="duration" value="{{ old('duration', $project->duration) }}"
                                    class="form-control" type="text">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="mb-2 form-group">
                                <label class="form-label">تاريخ الانتهاء</label>
                                <input id="deadline" name="deadline" value="{{ old('deadline', $project->deadline) }}" class="form-control">
                                <div class="invalid-feedback"></div>
                            </div>
                            <div class="mb-2 form-group">
                                <label class="form-label"> وصف توضيحي للمشروع </label>
                                <textarea id="edit_desc" placeholder="  وصف توضيحي للمشروع  " name="desc"  class="form-control">
                                {{ old('desc', $project->description) }}</textarea>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="modal-footer d-flex justify-content-end">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> اغلاق</button>
                                <button type="submit" style="background-color: #7212df" class="btn text-white">
                                    تعديل</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <div class="container mt-5">

        <div class="row">
            <div class="col-12 col-lg-12 col-xl-12 d-flex">
                @include('web.part.side')
                <div class="card radius-10 w-100 ms-5">
                    <div class="card-header bg-transparent">
                        <div class="row g-3 align-items-center">
                            <div class="col">
                                <h5 class="mb-0">المشاريع </h5>
                            </div>
                            <div class="col">
                                <div class="d-flex align-items-center justify-content-end gap-3 cursor-pointer">
                                    <a data-bs-toggle="modal" data-bs-target="#addProject"
                                        style="background-color: rgb(134, 56, 251) ; color:white" href="#"
                                        class="add-product-btn text-decoration-none p-2 rounded">
                                        <i class="fas fa-plus"></i> إضافة مشروع
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="">
                            <table id="datatable" class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>العنوان</th>
                                        <th style="width: 250px">وصف المشروع</th>
                                        <th>الميزانية</th>
                                        <th>المدة </th>
                                        <th>تاريخ الانتهاء</th>
                                        <th>الحالة </th>
                                        <th>العمليات</th>
                                    </tr>
                                </thead>

                                @forelse ($projects as $project)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $project->title }}</td>
                                        <td>{{ $project->description }}</td>
                                        <td>{{ $project->budget }}</td>
                                        <td>{{ $project->duration }}</td>
                                        <td>{{ $project->deadline }}</td>
                                        <td>{{ $project->status }}</td>
                                        <td>

                                            <div class="table-actions d-flex align-items-center gap-3 fs-6">
                                                <a href="javascript:;" class="text-primary" data-bs-toggle="tooltip"
                                                    data-bs-placement="bottom" title="Views"><i
                                                        class="bi bi-eye-fill"></i></a>
                                                <a href="javascript:;" data-bs-toggle="modal"
                                                    data-bs-target="#edit-modal{{ $project->id }}" class="text-warning"
                                                    data-bs-placement="bottom" title="Edit"><i
                                                        class="bi bi-pencil-fill"></i></a>

                                                <form action="{{ route('web.deleteProject', $project->id) }}" method="POST" style="display: inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-danger border-0 ">
                                    
                                                        <i class="  fa fa-trash-alt"></i></button>
                                                </form>
                                            </div>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td>لايوجد بيانات </td>
                                    </tr>
                                @endforelse
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
