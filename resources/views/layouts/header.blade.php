<!-- navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset($logo) }}" alt="{{ $club }}" width="100px" />
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-toggler" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- /.navbar-header -->
        <div class="collapse navbar-collapse" id="navbar-toggler">
            <ul class="navbar-nav text-right pr-3">
                <li class="nav-item {{ Route::currentRouteName() == 'home' ? 'active' : '' }}"><a href="{{ route('home') }}" class="nav-link">الصفحة الرئيسية</a></li>
                <li class="nav-item"><a href="#" class="nav-link">لوحة تحليل البيانات</a></li>
                <li class="nav-item {{ Route::currentRouteName() == 'students.index' ? 'active' : '' }}"><a href="{{ route('students.index') }}" class="nav-link">قواعد البيانات</a></li>
                <li class="nav-item"><a href="#" class="nav-link">اللجان</a></li>
            </ul>
            <ul class="navbar-nav mr-auto d-none d-lg-flex">
                <li class="nav-item ml-2"><a href="#" class="btn btn-outline-secondary">تسجيل الدخول</a></li>
                <li class="nav-item"><a href="#" class="btn btn-outline-primary">إنشاء حساب</a></li>
                <li class="nav-item dropdown mr-2">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        مأمون طبق
                    </a>
                    <div dir="rtl" class="dropdown-menu text-right" aria-labelledby="navbarDropdownMenuLink">
                        <a class="dropdown-item" href="{{ route('settings') }}">الإعدادات</a>
                        <a class="dropdown-item" href="#">تسجيل الخروج</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>