@extends('layouts.app')
@section('title', 'Chi tiết loại trang sức')
@section('crumb', 'Loại trang sức / Chi tiết')

@section('content')
<div class="page__header">
    <div>
        <h1 class="page__title">Chi tiết loại trang sức</h1>
    </div>
    <a href="{{ route('categories.index') }}" class="btn btn-ghost">← Quay lại</a>
</div>
<div class="chain-divider"></div>

<div class="card">
    <div class="field">
        <label>Tên loại</label>
        <p style="margin:0; font-size:15px;">{{ $category->name }}</p>
    </div>
</div>
@endsection
