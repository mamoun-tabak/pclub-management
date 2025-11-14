@extends('layouts.app')

@section('title', 'طلب غير صالح - إدارة نادي البرمجة')

@section('main')
<main class="errors d-flex align-items-center justify-content-center">
    <h1>400</h1>
    <h2>طلب غير صالح</h2>
    <a href="{{ route('home') }}" class="py-4"><button class="btn btn-outline-primary">الصفحة الرئيسية</button></a>
</main>
@endsection

@section('styles')
    <link href="{{ asset('assets/css/sub.css') }}" rel="stylesheet">
@endsection