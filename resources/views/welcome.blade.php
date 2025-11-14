@extends('layouts.app')

@section('title', 'إدارة '. $club)

@section('main')
    <!-- content -->
    <div class="bg-white" id="hero" style="background: linear-gradient(rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1)), url({{ asset($cover) }}); background-size: cover;">
        <div class="px-4 my-5 text-center">
            <h1 class="display-5 fw-bold mt-4">منصة إدارة {{ $club }}</h1>
            <div class="col-lg-6 mx-auto py-1">
                <p class="lead mb-4">منصة متكاملة لإدارة الأنشطة، الفعاليات، بيانات الأعضاء، وتحليل بيانات النادي.</p>
                <div class="d-flex justify-content-center py-3">
                    <a href="#" class="btn btn-primary btn-lg ml-2">إنشاء حساب</a>
                    <a href="#" class="btn btn-outline-secondary btn-lg">تسجيل الدخول</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5 text-center">
        <div class="row">
            <div class="col-lg-4 py-3">
                <h3>لوحة تحليل البيانات</h3>
                <p>تحليل تفضيلات الطلاب والفعاليات لاتخاذ القرارات</p>
            </div><!-- /.col-lg-4 -->
            <div class="col-lg-4 py-3">
                <h3>قواعد البيانات</h3>
                <p>إدارة بيانات الأعضاء وتفاصيلهم الشخصية لمتابعة الإحصائيات</p>
            </div><!-- /.col-lg-4 -->
            <div class="col-lg-4 py-3">
                <h3>اللجان</h3>
                <p> اللجان المتوفرة وأدوارها وعدد أعضائها المنظمة بدقة</p>
            </div><!-- /.col-lg-4 -->
        </div>
    </div>

    <section class="py-5 bg-white">
        <div class="container">
            <div class="row py-2">
                <div class="col-lg-6 text-right" id="vision-text">
                    <h1>رؤية المنصة</h1>
                    <p>نسعى لتحويل المنصة إلى مركز رقمي متكامل، مع تطوير أدوات تحليل بيانات متقدمة لاحتياجات الأعضاء ودمج الذكاء الاصطناعي لتخصيص التوصيات. سنعمل على تحسين التفاعل بين الأعضاء، أتمتة إدارة الفعاليات، وتوسيع إمكانيات إدارة اللجان لخلق بيئة مرنة تدعم تطور الأعضاء وتحقيق أهدافهم.</p>
                </div>
                <div class="col-lg-6 text-center">
                    <img width="380px" src="{{ asset('img/vision.webp') }}" alt="رؤية المنصة" />
                </div>
            </div>
        </div>
    </section>

@endsection