@extends('layouts.admin')

@section('title', 'Quản Lý Danh Mục')

@section('content')
<div class="product-detail-container" style="display: block;">
    <div class="admin-header">
        <h1>Danh Sách Danh Mục Sản Phẩm</h1>
        <div class="admin-controls">
            <a href="{{ route('categories.create') }}" class="btn admin-controls-btn">
                [+] Thêm Danh Mục Mới
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($categories->isEmpty())
        <div class="success-message" style="text-align: center;">
            <p style="color: #555;">Chưa có danh mục nào được tạo.</p>
        </div>
    @else
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên Danh Mục</th>
                    <th>Slug (URL)</th>
                    <th>Ngày Tạo</th>
                    <th style="width: 150px; text-align: center;">Hành Động</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                <tr>
                    <td data-label="ID">{{ $category->id }}</td>
                    <td data-label="Tên Danh Mục">{{ $category->name }}</td>
                    <td data-label="Slug">{{ $category->slug }}</td>
                    <td data-label="Ngày Tạo">{{ $category->created_at->format('d/m/Y') }}</td>
                    <td data-label="Hành Động" class="actions-col">
                        <a href="{{ route('categories.edit', $category->id) }}" class="btn" style="background-color: #007bff;">
                            Sửa
                        </a>
                        <form method="POST" action="{{ route('categories.destroy', $category->id) }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn delete-btn" onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');">
                                Xóa
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection