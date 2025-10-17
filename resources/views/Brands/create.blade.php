<h1>Thêm thương hiệu</h1>
<form method="POST" action="{{ route('brands.store')}}">
    @csrf
    <div>
        <label for="name">Tên thương hiệu: <label>
        <input type="text" name="name" id="name">
    </div>
    <button type="button"><a href="{{route('brands.index')}}">Thoát</a></button>
    <button type="submit">Thêm thương hiệu</button>
</form>