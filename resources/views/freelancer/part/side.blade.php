  <!-- الشريط الجانبي -->
  <div class="profile-sidebar">
      <div class="sidebar-card">
          <h3 class="sidebar-title"><i class="fas fa-bars"></i> القائمة الرئيسية</h3>
          <ul class="sidebar-menu">
              <li><a href="{{ route('freelancer.dashboard') }}"
                      class="{{ request()->routeIs('freelancer.dashboard') ? 'active' : '' }}">
                      <i class="fas fa-user-circle"></i>
                      الملف الشخصي</a></li>

              <li><a href="#"><i class="fas fa-project-diagram"></i> معرض اعمالي </a></li>
              <li><a href="#"><i class="fas fa-comments"></i> المحادثات</a></li>
              <li><a href="#"><i class="fas fa-heart"></i> المشاريع المفضلة</a></li>
              <li><a href="#"><i class="fas fa-bell"></i> الإشعارات</a></li>
              <li><a href="#"><i class="fas fa-cog"></i> الإعدادات</a></li>
              <li><a onclick="event.preventDefault();
                    document.querySelector('#FormLogout').submit(); "
                      href="{{ route('freelancer.logout') }}"><i class="fas fa-sign-out-alt"></i> تسجيل
                      الخروج</a></li>
              <form action="{{ route('freelancer.logout') }}" id="FormLogout" method="POST">
                  @csrf
              </form>
          </ul>
      </div>


  </div>
