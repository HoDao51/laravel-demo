<h1>Sửa thương hiệu</h1>
    <form method="POST" action="{{route('brands.update', $brand->id)}}">
        @csrf
        @method('PUT')
        <div>
            <label for="id">Id: <label>
                <input type="text" name="id" value="{{$brand->id}}" readonly>
        </div>
            <label for="name">Tên thương hiệu: <label>
                <input type="text" name="name" value="{{$brand->name}}">
        </div><br>
        <button type="button"><a href="{{route('brands.index')}}">Thoát</a></button>
        <button type="submit">Cập nhật</button>
    </form> 