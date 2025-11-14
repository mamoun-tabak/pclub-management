@extends('layouts.app')

@php
    $title = "تعديل معلومات الطالب ". $student->id;
@endphp
@section('title', $title)

@section('main')
    <main class="py-5 text-right">
        <div class="container">
            <div class="row justify-content-md-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header card-title">
                            <div>تعديل معلومات الطالب</div>
                        </div>           
                        <div class="card-body">
                            <form method="POST" action="{{ route('students.update', $student->id) }}">
                                @csrf
                                @method('PUT')
                                @include('students._form')
                            </form>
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