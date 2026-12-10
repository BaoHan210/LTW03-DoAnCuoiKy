@if(is_string(session('thong_bao')))
    <div class="container" role="status"><p>{{ session('thong_bao') }}</p></div>
@endif
@if($errors->any())
    <div class="container" role="alert">
        <p>Vui lòng kiểm tra thông tin:</p>
        <ul>
            @foreach($errors->all() as $loi)
                <li>{{ $loi }}</li>
            @endforeach
        </ul>
    </div>
@endif
