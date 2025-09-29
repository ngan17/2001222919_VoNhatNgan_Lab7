@extends('layouts.app')
@section('title', 'Tạo bài viết')
@section('content')
    <h2>Tạo bài viết</h2>
    <x-alert type="warning" title="Lưu ý">Dữ liệu hiện chỉ mô phỏng (chưa lưu
        DB).</x-alert>
    <form action="{{ route('articles.store') }}" method="post">
        @csrf
        <x-input name="title" label="Tiêu đề" />
        <label style="display:block;margin:8px 0 4px">Nội dung</label>
        <textarea name="body" rows="6" style="width:100%;padding:8px;border:1px
    solid #e5e7eb;border-radius:6px">{{ old('body') }}</textarea>
        @error('body')
            <div style="color:#991B1B;margin-top:4px">{{ $message }}</div>
        @enderror
        <x-button variant="primary" type="submit">Lưu</x-button>
    </form>
@endsection

@push('styles')
<style>
    .btn {
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
    }
    .btn-primary {
        background: #007bff;
        color: #fff;
        border: none;
    }
    .btn-primary:hover {
        background: #0056b3;
    }
    .btn-danger {
        background: #dc3545;
        color: #fff;
        border: none;
    }
    .btn-danger:hover {
        background: #a71d2a;
    }
</style>
@endpush
