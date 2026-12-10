<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuanTri\ThucDonWebController as C;
use App\Http\Middleware\QuanTriTrangMiddleware;
Route::prefix('quan-tri')->middleware(QuanTriTrangMiddleware::class)->group(function(){
    Route::get('/{loai}.html',[C::class,'danhSach'])->where('loai','danh-muc|mon-an')->name('ht04.crud.list');
    Route::get('/{loai}/them',[C::class,'bieuMau'])->where('loai','danh-muc|mon-an')->name('ht04.crud.create');
    Route::get('/{loai}/{id}/sua',[C::class,'bieuMau'])->where('loai','danh-muc|mon-an')->whereNumber('id')->name('ht04.crud.edit');
    Route::get('/{loai}/{id}/xac-nhan-xoa',[C::class,'xacNhan'])->where('loai','danh-muc|mon-an')->whereNumber('id')->name('ht04.crud.confirm');
    Route::delete('/{loai}/{id}',[C::class,'xoa'])->where('loai','danh-muc|mon-an')->whereNumber('id')->middleware('throttle:30,1')->name('ht04.crud.delete');
    Route::post('/danh-muc',[C::class,'luuDanhMuc'])->middleware('throttle:30,1')->name('ht04.crud.dm.create');
    Route::put('/danh-muc/{id}',[C::class,'luuDanhMuc'])->whereNumber('id')->middleware('throttle:30,1')->name('ht04.crud.dm.update');
    Route::post('/mon-an',[C::class,'luuMon'])->middleware('throttle:30,1')->name('ht04.crud.mon.create');
    Route::put('/mon-an/{id}',[C::class,'luuMon'])->whereNumber('id')->middleware('throttle:30,1')->name('ht04.crud.mon.update');
    Route::post('/mon-an/{id}/hinh-anh',[C::class,'upload'])->whereNumber('id')->middleware('throttle:10,1')->name('ht04.crud.upload');
});
