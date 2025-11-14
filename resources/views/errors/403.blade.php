@extends('layouts.app')

@section('title', 'ممنوع - إدارة نادي البرمجة')

@section('main')
<main class="errors d-flex align-items-center justify-content-center">
    <h1>403</h1>
    <h2>ممنوع</h2>
    <a href="{{ route('home') }}" class="py-4"><button class="btn btn-outline-primary">الصفحة الرئيسية</button></a>
</main>
@endsection

@section('styles')
    <link href="{{ asset('assets/css/sub.css') }}" rel="stylesheet">
@endsection