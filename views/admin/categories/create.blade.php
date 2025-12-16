@extends('layouts.admin')

@section('title', 'Thêm Danh Mục Mới')

@section('content')
<div class="product-detail-container" style="max-width: 600px; margin: 0 auto;">
    <h1 class="admin-header-title" style="text-align: center; margin-bottom: 30px; color: #343a40;">Thêm Danh Mục Mới</h1>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Tên Danh Mục:</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <p style="color: red; font-size: 0.9rem;">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="slug">Slug (URL - Để trống sẽ tự tạo):</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug') }}">
            @error('slug')
                <p style="color: red; font-size: 0.9rem;">{{ $message }}</p>
            @enderror
        </div>
        
        <div style="text-align: right; margin-top: 30px;">
            <a href="{{ route('categories.index') }}" class="btn" style="background-color: #555; padding: 12px 25px;">Hủy</a>
            <button type="submit" class="btn" style="background-color: #28a745; padding: 12px 25px;">
                Lưu Danh Mục
            </button>
        </div>
    </form>
</div>
@endsection