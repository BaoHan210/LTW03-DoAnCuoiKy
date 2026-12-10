<?php
namespace App\Http\Requests;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
trait CrudWebRedirect
{
    protected function failedValidation(Validator $validator)
    {
        $loai=$this->is('quan-tri/danh-muc*')?'danh-muc':'mon-an';
        $id=$this->route('id');
        $url='/quan-tri/'.$loai.($id===null?'/them':'/'.$id.'/sua');
        // Only retain scalar fields and validated-shape group values in old input.
        $input=array_filter($this->only(['ten','ma_mon','mo_ta','thu_tu','hoat_dong','danh_muc_id','gia','tinh_trang']),fn($v)=>is_scalar($v)||$v===null);
        if(is_array($this->input('nhom_tuy_chon'))) {
            $input['nhom_tuy_chon']=array_values(array_filter(array_map(fn($row)=>is_array($row)?array_filter($row,fn($v)=>is_scalar($v)):[], $this->input('nhom_tuy_chon')),fn($row)=>isset($row['id'])));
        }
        throw new HttpResponseException(redirect($url,303)->withErrors($validator)->withInput($input));
    }
}
