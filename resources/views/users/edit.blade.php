@extends('layouts.master')
@section('css')
<!-- Internal Nice-select css  -->
<link href="{{URL::asset('assets/plugins/jquery-nice-select/css/nice-select.css')}}" rel="stylesheet" />
@section('title')
تعديل مستخدم - مورا سوفت للادارة القانونية
@stop
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">المستخدمين</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ تعديل مستخدم</span>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12 col-md-12">

        @if ($errors->any())
        <div class="alert alert-danger">
            <button aria-label="Close" class="close" data-dismiss="alert" type="button">
                <span aria-hidden="true">&times;</span>
            </button>
            <strong>خطأ!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="pull-right mb-3">
                    <a class="btn btn-primary btn-sm" href="{{ route('users.index') }}">رجوع</a>
                </div>

                <form method="POST" action="{{ route('users.update', $user->id) }}">
                    @csrf
                    @method('PATCH')

                    <div class="row mg-b-20">
                        <div class="col-md-6">
                            <label>اسم المستخدم <span class="tx-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>

                        <div class="col-md-6">
                            <label>البريد الالكتروني <span class="tx-danger">*</span></label>
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                        </div>
                    </div>

                    <div class="row mg-b-20">
                        <div class="col-md-6">
                            <label>كلمة المرور (اختياري)</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label>تأكيد كلمة المرور</label>
                            <input type="password" name="confirm-password" class="form-control">
                        </div>
                    </div>

                    <div class="row mg-b-20">
                        <div class="col-md-6">
                            <label>حالة المستخدم</label>
                            <select name="Status" class="form-control">
                                <option value="مفعل" {{ $user->Status == 'مفعل' ? 'selected' : '' }}>مفعل</option>
                                <option value="غير مفعل" {{ $user->Status == 'غير مفعل' ? 'selected' : '' }}>غير مفعل</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mg-b-20">
                        <div class="col-md-12">
                            <label>نوع المستخدم</label>
                            <select name="roles[]" class="form-control" multiple>
                                @foreach($roles as $role)
                                <option value="{{ $role }}" {{ in_array($role, $userRole) ? 'selected' : '' }}>
                                    {{ $role }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mg-t-30">
                        <button type="submit" class="btn btn-main-primary pd-x-20">تحديث</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<!-- Internal Nice-select js -->
<script src="{{URL::asset('assets/plugins/jquery-nice-select/js/jquery.nice-select.js')}}"></script>
<script src="{{URL::asset('assets/plugins/jquery-nice-select/js/nice-select.js')}}"></script>

<!-- Internal Parsley js -->
<script src="{{URL::asset('assets/plugins/parsleyjs/parsley.min.js')}}"></script>
<script src="{{URL::asset('assets/js/form-validation.js')}}"></script>
@endsection