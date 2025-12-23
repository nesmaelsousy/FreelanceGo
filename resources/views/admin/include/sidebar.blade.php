    <!--start sidebar -->
    <aside class="sidebar-wrapper" data-simplebar="true">
        <div class="sidebar-header">
            <div>
                <img src="{{ asset('assets/images/logo-icon.png') }}" class="logo-icon" alt="logo icon">
            </div>
            <div>
                <h4 class="logo-text">FreelanGO</h4>
            </div>
            <div class="toggle-icon ms-auto"> <i class="bi bi-list"></i>
            </div>
        </div>
        <!--navigation-->
        <ul class="metismenu" id="menu">
            <li class="menu-label">المستخدمين</li>
            <li>
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon ms-2"><i class="bi bi-people-fill"></i>
                    </div>
                    <div class="menu-title">ادارة مستخدمين المنصة </div>
                </a>
                <ul>
                    <li> <a href="{{ route('admin.user.index') }}"><i class="bi bi-circle"></i>العملاء</a>
                    </li>
                    <li> <a href="{{ route('admin.freelancer.index') }}"><i class="bi bi-circle"></i>المستقلون </a>
                    </li>
                </ul>
            </li>
            <li class="menu-label"> المسؤولون </li>
            <li>
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon ms-2"><i class="bi bi-people-fill"></i>
                    </div>
                    <div class="menu-title"> ادارة مسؤولون المنصة </div>
                </a>
                <ul>
                    <li> <a href="#"><i class="bi bi-circle">
                            </i>المسؤولون </a>
                    </li>
                    <li> <a href="#">
                            <i class="bi bi-circle"></i>المستقلون </a>
                    </li>

                </ul>
            </li>
            <li class="menu-label">الاعدادات </li>
            <li>
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon ms-2"><i class="bi bi-people-fill"></i>
                    </div>
                    <div class="menu-title"> ادارة الصاحيات والادوار </div>
                </a>
                <ul>
                    <li> <a href="{{ route('admin.role.index') }}"><i class="bi bi-circle">
                            </i>الادوار </a>
                    </li>
                    <li> <a href="{{ route('admin.permission.index') }}">
                            <i class="bi bi-circle"></i>الصلاحيات </a>
                    </li>
                    <li> <a href="app-file-manager.html"><i class="bi bi-circle"></i>File Manager</a>
                    </li>
                    <li> <a href="app-to-do.html"><i class="bi bi-circle"></i>Todo List</a>
                    </li>
                    <li> <a href="app-invoice.html"><i class="bi bi-circle"></i>Invoice</a>
                    </li>
                    <li> <a href="app-fullcalender.html"><i class="bi bi-circle"></i>Calendar</a>
                    </li>
                </ul>
            </li>
            <li class="menu-label">المستخدمين </li>
            <li>
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon ms-2"><i class="bi bi-people-fill"></i>
                    </div>
                    <div class="menu-title">ادارة التسجيل </div>
                </a>
                <ul>
                    <li> <a href="widgets-static-widgets.html"><i class="bi bi-circle"></i> ادارة الصلاحيات </a>
                    </li>
                    <li class=" bg-danger">
                        <a
                            onclick="event.preventDefault();
                               document.querySelector('#logout-form').submit()">
                            <i class="bi bi-box-arrow-right"></i>تسجيل الخروج </a>
                    </li>
                    <form action="{{ route('admin.logout') }}" id="logout-form" method="POST">
                        @csrf
                    </form>
                </ul>
            </li>

            <li>

        </ul>
        <!--end navigation-->
    </aside>
    <!--end sidebar -->
