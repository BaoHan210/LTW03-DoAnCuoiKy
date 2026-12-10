<?php
namespace App\Http\Requests;
class LuuMonWebRequest extends LuuMonRequest
{
    use CrudWebRedirect;
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();
        $rows=$this->input('nhom_tuy_chon',[]);
        if(!is_array($rows)) return;
        $selected=[];
        foreach($rows as $row){
            if(!is_array($row)){ $selected[]=$row; continue; }
            if(($row['chon']??null)==='1' || ($row['chon']??null)===1){unset($row['chon']);$selected[]=$row;}
        }
        $this->merge(['nhom_tuy_chon'=>$selected]);
    }
}
