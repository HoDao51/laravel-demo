<style>
    body {
        background-color: #e4e4e4 !important;
    }
    h2 {
        text-align: center;
        font-size: 35px;
        color: #333333;
    }
    .container {
        max-width: 1000px;
        margin: auto;
        padding: 5px 30px;
        
    }
    button {
        background-color: #ffc107;
        color: #121212;
        padding: 10px 20px;
        border: none;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
        margin: 0 0;
    }
    button:hover {
        background-color: #e0a800;
    }
    table {
        width: 100%;
        border: 1px solid #ccc;
        border-collapse: collapse;
        background-color: #333333;
    }
    th, td {
        padding: 12px;
        text-align: center;
        font-size: 16px;
        border: 1px solid #ccc;
    }
    th {
        background-color: #1d1919;
        color: #ffc107;
        font-weight: bold;
    }
    td {
        background-color: #f9f9f9;
        color: #000;
    }
    td form {
        display: inline;
    }
    td a {
        
        color: #121212 !important;
        text-decoration: none;
        font-size: 18px;
        border: 1px solid #ccc;
        padding: 5px 10px;
        border-radius: 5px;
        background-color: #e0a800 !important;
        
    }
    td a:hover {
        background-color: #bb8c00 !important;
        color: #121212 !important;
    }
    .edit-btn {
    margin-right: 24px;
}
    .action-btn {
    display: inline-block;
    font-size: 20px;
    padding: 10px 20px;
    font-size: 16px;
    border-radius: 5px;
    border: 1px solid #ccc;
    background-color: #f1f1f1;
    color: #ffc107;
    text-decoration: none;
    margin: 0 3px;
    min-width: 70px;
    text-align: center;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
}
.action-btn:hover {
    background-color: #e0a800;
    color: #121212;
}
.delete {
    background-color: #dc3545;
    color: #fff;
    border: 1px solid #dc3545;
}
.delete:hover {
    background-color: #b41e2d;
    color: #fff;
}
</style>
@extends('layouts.app')

@section('content')
<div class="container">
    @if(Session::has('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
        </div>
    @endif
    <h2>Danh sách danh mục sản phẩm</h2>
    <form method="GET" action="" style="display: flex; gap: 10px; margin-bottom: 20px;">
        <input type="text" name="keyword" placeholder="Từ khóa..." style="flex:1; padding: 10px; border: 1px solid #ffc107; border-radius: 5px;">
        <button type="submit" style="border-radius: 5px;">Tìm kiếm...</button>
    </form>

    <a href="{{ route('categories.create') }}">
        <button type="button" style="margin-bottom: 20px; border-radius: 5px;">Thêm danh mục</button>
    </a>
    <table>
            <tr style="text-align: center">
                <th>ID</th>
                <th>Tên danh mục</th>
                <th>Mô tả</th>
                <th>Chỉnh sửa/ Xóa</th>
            </tr>
            @foreach ($data as $item)
            <tr>
                <td scope="row">{{($item->id)}}</td>
                <td>{{($item->name)}}</td>
                <td>{{($item->description)}}</td>
                
                <td colspan="2">
                    <a href="{{ route('categories.edit', $item->id)}}" class="action-btn edit-btn">Sửa</a>
                    <form action="{{ route('categories.destroy', $item->id) }}" method="POST">
                        <button type="submit" class="action-btn delete">Xóa</button>
                        @csrf
                        @method('DELETE')
                    </form>
                </td>
            </tr>
            @endforeach
    </table>

    <!-- Phân trang cố định -->
    <div style="text-align: center; margin-top: 20px;">
        <a href="" style="display: inline-block; margin: 0 5px; padding: 5px 15px; border-radius: 5px; border: 1px solid #ffc107; background: #ffc107; color: #121212; font-weight: bold; text-decoration: none">1</a>
        <a href="" style="display: inline-block; margin: 0 5px; padding: 5px 15px; border-radius: 5px; border: 1px solid #ffc107; background: #f9f9f9; color: #ffc107; text-decoration: none">2</a>
    </div>
</div>
@endsection