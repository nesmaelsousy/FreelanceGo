<nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <i class="fas fa-rocket"></i> FreelanGo
            </div>
            <div class="navbar-content">
                <ul class="navbar-links">
                    <li><a href="index.html"><i class="fas fa-home"></i> الرئيسية</a></li>
                    <li><a href="{{ route('freelancer.projects') }}"
                            class="{{ request()->routeIs('freelancer.projects') ? 'active' : '' }}"><i
                                class="fas fa-project-diagram"></i> المشاريع</a></li>
                    <li><a href="{{ route($guard . '.dashboard') }}"
                            class="{{ request()->routeIs($guard . '.dashboard') ? 'active' : '' }}"><i
                                class="fas fa-user-circle"></i> حسابي</a></li>
                    <li><a href="messages.html"><i class="fas fa-comments"></i> الرسائل</a></li>
                </ul>
            </div>
            @if (auth()->guard('freelancer')->user())
                
                {{-- الملف الشخصي  --}}
                <div class="navbar-actions">
                    <a href="{{ route($guard . '.dashboard') }}" class="btn-apply"><i class="fas fa-user"></i> الملف
                        الشخصي</a>
                </div>
            @else
                <div class="navbar-actions">
                    <a href="{{ route($guard . '.login') }}" class="btn-apply"><i class="fas fa-sign-in-alt"></i> تسجيل
                        الدخول</a>
                </div>
            @endif

        </div>
    </nav>