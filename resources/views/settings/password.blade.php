@extends('layouts.app')

@section('title', 'إعدادات الحساب')

@section('main')
    <!-- content -->
    <main class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="card text-right">
                        <div class="card-header">
                            الإعدادات
                        </div>
                        <div class="list-group list-group-flush">
                            <a href="{{ route('settings') }}" class="list-group-item list-group-item-action">الحساب</span></a>
                            <a href="{{ route('password') }}" class="list-group-item list-group-item-action active">كلمة المرور</span></a>
                            <a href="#" class="list-group-item list-group-item-action">الاستيراد & التصدير</span></a>
                        </div>
                    </div>
                </div><!-- /.col-md-3 -->

                <div class="col-md-9">
                    <div class="card text-right">
                        <div class="card-header card-title">
                            <div>تغيير كلمة المرور</div>
                        </div>
                        <div class="card-body text-right">
                            <div class="form-group row">
                                <label for="current-password" class="col-lg-3 col-md-4 col-form-label">كلمة المرور القديمة</label>
                                <div class="col-lg-9 col-md-8">
                                    <input type="password" class="form-control" name="current_password"
                                        id="current-password">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="password" class="col-lg-3 col-md-4 col-form-label">كلمة المرور الجديدة</label>
                                <div class="col-lg-9 col-md-8">
                                    <input type="password" class="form-control" name="password" id="password">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="password-confirmation" class="col-lg-3 col-md-4 col-form-label">تأكيد كلمة المرور</label>
                                <div class="col-lg-9 col-md-8">
                                    <input type="password" class="form-control" name="password_confirmation"
                                        id="password-confirmation">
                                </div>
                            </div>
                            <div class="form-group row border-top pt-3 mb-0">
                                <div class="col-lg-3 col-md-4"></div>
                                <div class="col-lg-9 col-md-8">
                                    <button type="submit" class="btn btn-success">تحديث كلمة المرور</button>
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