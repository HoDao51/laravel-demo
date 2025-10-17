<!-- filepath: c:\laragon\www\laravel-admin\resources\views\Products\edit.blade.php -->
<style>
    body {
        background-color: #ececec;
    }
    h1 {
        text-align: center;
        color: #333;
    }
    form {
        max-width: 1000px;
        margin: auto;
        background-color: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .form-grid {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 20px 20px;
    }
    .form-group {
        display: flex;
        flex-direction: column;
    }
    label {
        margin-bottom: 5px;
        font-weight: bold;
        color: #333;
    }
    input[type="text"],
    input[type="password"],
    select,
    textarea {
        padding: 10px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 5px;
        width: 100%;
        box-sizing: border-box;
    }
    #Description {
        resize: vertical;
        min-height: 100px;
        grid-column: span 2;
    }
    .form-buttons {
        display: flex;
        gap: 15px;
    }
    button {
        background-color: #ffc107;
        color: white;
        padding: 10px 20px;
        border: none;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
    }
    button:hover {
        background-color: #e0a800;
    }
    a button {
        background-color: #1d1919;
    }
    a button:hover {
        background-color: #000;
    }
</style>
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Sửa sản phẩm</h1>
    <form method="post" action="{{ route('categories.update', $categories->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-grid">
            <div class="form-group">
                <label for="id">ID:</label>
                <input type="text" name="id" id="id" readonly value="{{ $categories->id }}">
            </div>
            <div class="form-group">
                <label for="image">Tên danh mục :</label>
                <input type="text" name="name" id="name" value="{{ $categories->name }}">
                
            </div>
            <div class="form-group">
                <label for="Name">Mô tả:</label>
                <input type="text" name="description" id="description" value="{{ $categories->description }}">
            </div>
            
        </div>
        <div class="form-buttons" style="margin-top: 20px;">
            <a href="{{route('categories.index')}}"><button type="button" style="border-radius: 5px;">Thoát</button></a>
            <button type="submit" style="border-radius: 5px;">Cập nhật</button>
        </div>
    </form>
</div>
@endsection