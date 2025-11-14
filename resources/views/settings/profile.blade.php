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
                            <a href="{{ route('settings') }}" class="list-group-item list-group-item-action active">الحساب</span></a>
                            <a href="{{ route('password') }}" class="list-group-item list-group-item-action">كلمة المرور</span></a>
                            <a href="#" class="list-group-item list-group-item-action">الاستيراد & التصدير</span></a>
                        </div>
                    </div>
                </div><!-- /.col-md-3 -->

                <div class="col-md-9">
                    <div class="card text-right">
                        <div class="card-header card-title">
                            <div>تعديل تفاصيل الحساب</div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="name">الاسم</label>
                                        <input type="text" name="name" id="name" class="form-control is-invalid">
                                        <div class="invalid-feedback">
                                            من فضلك، قم بإدخال الاسم الثلاثي.
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="email">البريد الالكتروني</label>
                                        <input type="email" name="email" id="email" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="phone">رقم الجوال</label>
                                        <input type="text" name="phone" id="phone" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="company">المستوى الدراسي</label>
                                        <input type="text" name="company" id="company" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="address">المهارات</label>
                                        <textarea name="address" id="address" rows="2" class="form-control"></textarea>
                                    </div>
                                </div>
                                <div class="offset-md-1 col-md-3">
                                    <div class="form-group">
                                        <label for="bio">صورة الملف الشخصي</label>
                                        <div class="fileinput fileinput-new" data-provides="fileinput">
                                            <div class="fileinput-new img-thumbnail" style="width: 150px; height: 150px;">
                                                <img src="{{ asset('img/150x150.png') }}" alt="...">
                                            </div>
                                            <div class="fileinput-preview fileinput-exists img-thumbnail" style="max-width: 150px; max-height: 150px;"></div>
                                            <div class="mt-2">
                                                <span class="btn btn-outline-secondary btn-file">
                                                    <span class="fileinput-new">اختر صورة</span>
                                                    <span class="fileinput-exists">تغيير</span>
                                                    <input type="file" name="profile_picture">
                                                </span>
                                                <a href="#" class="btn btn-outline-secondary fileinput-exists" data-dismiss="fileinput">إزالة</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-md-offset-3 col-md-6">
                                            <button type="submit" class="btn btn-success">تحديث الحساب</button>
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

@section('scripts')
    <script src="{{ asset('assets/js/jasny-bootstrap.min.js') }}"></script>
    <script>
        $("#add-new-group").hide();
        $('#add-group-btn').click(function () {
            $("#add-new-group").slideToggle(function () {
                $('#new_group').focus();
            });
            return false;
        });
    </script>
@endsection