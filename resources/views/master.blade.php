<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>المشاريع المتاحة - FreelanGo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.rtl.min.css">
     <link href="{{ asset('web/css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('web/css/pages.css') }}" rel="stylesheet">
    <link href="{{ asset('web/css/responsive.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('admin_assets_rtl/css/bootstrap.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

</head> 
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <i class="fas fa-rocket"></i> FreelanGo
            </div>
            
            {{-- <div class="navbar-content">
                <ul class="navbar-links">
                    <li><a href="index.html"><i class="fas fa-home"></i> الرئيسية</a></li>
                    <li><a href="{{ route('freelancer.projects') }}"
                         class="{{ request()->routeIs('freelancer.projects') ? 'active' : '' }}"><i class="fas fa-project-diagram"></i> المشاريع</a></li>
                    <li><a href="{{ route($guard.'.dashboard') }}"
                        class="{{ request()->routeIs($guard.'.dashboard') ? 'active' : '' }}"><i class="fas fa-user-circle"></i> حسابي</a></li>
                    <li><a href="messages.html"><i class="fas fa-comments"></i> الرسائل</a></li>
                </ul>
            </div> --}}
            {{-- @if(auth()->guard('freelancer')->user()) --}}
                 {{-- الملف الشخصي  --}}
            {{-- <div class="navbar-actions">
                <a href="{{ route($guard . '.dashboard') }}" class="btn-apply"><i class="fas fa-user"></i> الملف
                    الشخصي</a>
            </div> --}}
            {{-- @else
                <div class="navbar-actions">
                <a href="{{ route($guard.'.login') }}" class="btn-apply"><i class="fas fa-sign-in-alt"></i> تسجيل الدخول</a>
            </div>
            @endif --}}
            
        </div>
    </nav>
    
{{--  content the project  --}}
@yield('content')
<footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>عن FreelanGo</h3>
                    <p>منصة عربية تربط بين أصحاب المشاريع والمحترفين المستقلين لتنفيذ الأعمال بكفاءة وابتكارية.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3>روابط سريعة</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-left"></i> الرئيسية</a></li>
                        <li><a href="#"><i class="fas fa-chevron-left"></i> المشاريع</a></li>
                        <li><a href="#"><i class="fas fa-chevron-left"></i> المستقلون</a></li>
                        <li><a href="#"><i class="fas fa-chevron-left"></i> المدونة</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>الدعم والمساعدة</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-chevron-left"></i> مركز المساعدة</a></li>
                        <li><a href="#"><i class="fas fa-chevron-left"></i> الأسئلة الشائعة</a></li>
                        <li><a href="#"><i class="fas fa-chevron-left"></i> سياسة الاستخدام</a></li>
                        <li><a href="#"><i class="fas fa-chevron-left"></i> تواصل معنا</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                © 2023 FreelanGo. جميع الحقوق محفوظة.
            </div>
        </div>
    </footer>
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/bootstrap.js') }}"></script>
    {{-- <script src="{{ asset('web/js/app.js') }}"></script> --}}
    @yield('js')
</body>
</html>

