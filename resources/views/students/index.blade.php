@extends('layouts.app')

@section('title', 'قائمة أعضاء النادي')

@section('main')
    <main class="py-5 bg-white">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header card-title">
                            <div class="d-flex align-items-center">
                                <h2 class="mb-0">جميـع الأعضاء</h2>
                                <div class="mr-auto">
                                    <a href="{{ route('students.create') }}" class="btn btn-success d-flex align-items-center">إضافـة عضو <i class="fa fa-plus-circle mr-2"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            @include('students._filter')
                            @if (session('message'))
                                <div class="alert alert-success text-center">
                                    {{ session('message') }}
                                </div>
                            @endif

                            <div class="table-scroll overflow-auto">
                                <table class="table table-striped table-hover text-right">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">الاسم الثلاثي</th>
                                            <th scope="col">الرقم الجامعي</th>
                                            <th scope="col">التخصص</th>
                                            <th scope="col">اللجنة</th>
                                            <th scope="col">الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($students as $index=>$student)
                                            @include('students._student', ['student'=>$student, 'index'=>$index])
                                        @empty
                                            @include('students._empty')
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{ $students->withQueryString()->links() }}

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