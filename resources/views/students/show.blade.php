@extends('layouts.app')

@php
    $title = "معلومات الطالب ". $student->id;
@endphp
@section('title', $title)

@section('main')
    <main class="py-5 text-right">
        <div class="container">
            <div class="row justify-content-md-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header card-title">
                            <div>معلومات الطالب</div>
                        </div>           
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group row">
                                        <label for="name" class="col-md-3 col-form-label">الاسم الثلاثي</label>
                                        <div class="col-md-9">
                                            <p class="form-control-plaintext text-muted">{{ $student->name }}</p>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="university_id" class="col-md-3 col-form-label">الرقم الجامعي</label>
                                        <div class="col-md-9">
                                            <p class="form-control-plaintext text-muted">{{ $student->university_id }}</p>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="email" class="col-md-3 col-form-label">البريد الالكتروني</label>
                                        <div class="col-md-9">
                                            <p dir="ltr" class="form-control-plaintext text-muted">{{ $student->email }}</p>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="college" class="col-md-3 col-form-label">التخصص</label>
                                        <div class="col-md-9">
                                            <p class="form-control-plaintext text-muted">{{ $student->college }}</p>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="level" class="col-md-3 col-form-label">المستوى الدراسي</label>
                                        <div class="col-md-9">
                                            <p class="form-control-plaintext text-muted">{{ $student->level }}</p>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="phone" class="col-md-3 col-form-label">رقم الجوال</label>
                                        <div class="col-md-9">
                                            <p dir="ltr" class="form-control-plaintext text-muted">{{ $student->phone }}</p>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="committee" class="col-md-3 col-form-label">اللجنة</label>
                                        <div class="col-md-9">
                                            <p class="form-control-plaintext text-muted">{{ $student->committee->name }}</p>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="committee" class="col-md-3 col-form-label">تاريخ الإنشاء</label>
                                        <div class="col-md-9">
                                            <p class="form-control-plaintext text-muted">{{ $student->created_at->format('Y-m-d') }}  <span class="mr-1 ml-1">|</span>  {{ $student->created_at->format('H:i') }}</p>
                                        </div>
                                    </div>

                                    <hr>

                                    <div class="form-group row mb-0">
                                        <div class="col-md-9 offset-md-3">
                                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary ml-1">تعديل</a>
                                            <form method="POST" action="{{ route('students.destroy', $student->id) }}" onsubmit="confirm('هل أنت متأكد ؟')" style="display: inline">
                                                @csrf
                                                @method('delete')
                                                <button type="submit" class="btn btn-outline-danger ml-1" title="حذف">حذف</button>
                                            </form>
                                            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary ml-1">رجوع</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('styles')
    <link href="{{ asset('assets/css/sub.css') }}" rel="stylesheet">
@endsection