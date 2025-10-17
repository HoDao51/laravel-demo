<h1>Danh sách thương hiệu</h1>
@if(Session::has('success'))
    <div class="alert alert-success">
        {{ Session::get('success') }}
    </div>
@endif
<a href="{{ route('brands.create')}}"><button>Thêm thương hiệu</button></a>
<table>
    <tr>
        <th>Id</th>
        <th>Tên thương hiệu</th>
        <th>Hành động</th>
    </tr>
    @foreach ($data as $item)
    <tr>
        <td> {{ $item->id }} </td>
        <td>{{$item->name}}</td>
        <td>
            <a href="{{route('brands.edit', $item->id)}}">
                <button type="button">Sửa</button>
            </a>
            <form action="{{ route('brands.destroy', $item->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>