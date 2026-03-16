@extends('layouts.master')

@section('css')
<!--Internal  Font Awesome -->
<link href="{{ URL::asset('assets/plugins/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
<!--Internal  treeview -->
<link href="{{ URL::asset('assets/plugins/treeview/treeview-rtl.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('title')
تعديل الصلاحيات - مورا سوفت للادارة القانونية
@stop

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">الصلاحيات</h4>
            <span class="text-muted mt-1 tx-13 mr-2 mb-0">/ تعديل الصلاحيات</span>
        </div>
    </div>
</div>
@endsection

@section('content')

{{-- عرض الأخطاء --}}
@if ($errors->any())
<div class="alert alert-danger">
    <button aria-label="Close" class="close" data-dismiss="alert" type="button">
        <span aria-hidden="true">&times;</span>
    </button>
    <strong>خطأ</strong>
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('roles.update', $role->id) }}" method="POST">
    @csrf
    @method('PATCH')

    <div class="row">
        <div class="col-md-12">
            <div class="card mg-b-20">
                <div class="card-body">

                    {{-- اسم الصلاحية --}}
                    <div class="form-group">
                        <label>اسم الصلاحية :</label>
                        <input type="text"
                            name="name"
                            value="{{ old('name', $role->name) }}"
                            class="form-control"
                            placeholder="Name">
                    </div>

                    {{-- قائمة الصلاحيات --}}
                    <div class="row mt-3">
                        <div class="col-lg-4">
                            <ul id="treeview1">
                                <li>
                                    <a href="#">الصلاحيات</a>
                                    <ul>
                                        <li>
                                            @foreach($permission as $value)
                                            <label class="d-block">
                                                <input type="checkbox"
                                                    name="permission[]"
                                                    value="{{ $value->id }}"
                                                    {{ in_array($value->id, $rolePermissions) ? 'checked' : '' }}>
                                                {{ $value->name }}
                                            </label>
                                            @endforeach
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- زر التحديث --}}
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-main-primary">
                            تحديث
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

</form>

@endsection

@section('js')
<script src="{{ URL::asset('assets/plugins/treeview/treeview.js') }}"></script>
@endsection