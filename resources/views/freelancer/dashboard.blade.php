اهليييننن
<ul>
    <a onclick=
                "event.preventDefault();
               document.querySelector('#logout-form').submit()">
        <i class="bi bi-box-arrow-right"></i>تسجيل الخروج </a>
    </li>
    <form action="{{ route($guard . '.logout') }}" id="logout-form" method="POST">
        @csrf
    </form>
</ul>
