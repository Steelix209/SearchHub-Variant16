<?php
namespace App\Http\Requests;
use Illuminate\Support\Carbon;
class UpdateItemRequest extends StoreItemRequest {
 public function rules(): array{$rules=parent::rules();$item=$this->route('item');$rules['starts_at']=['required','date',function($attribute,$value,$fail)use($item){try{$date=Carbon::parse($value);if($date->lte(now())&&!$date->equalTo($item->starts_at))$fail('Змінена дата початку повинна бути майбутньою.');}catch(\Throwable $e){$fail('Некоректна дата.');}}];return $rules;}
}
