@extends('layouts.quan-tri')
@section('title','Xác nhận xóa | CampusBite')
@section('content')
<section class="container"><h1>Xác nhận xóa</h1><p>Bạn có chắc muốn xóa {{ $item['ten'] }}?</p>
<form method="post" action="{{ route('ht04.crud.delete',['loai'=>$loai,'id'=>$item['id']]) }}">@include('partials.csrf-field') @method('DELETE')<button class="button button-primary">Xác nhận xóa</button> <a class="button button-secondary" href="{{ route('ht04.crud.list',['loai'=>$loai]) }}">Quay lại</a></form></section>
@endsection
