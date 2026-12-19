<?php
namespace App\Http\Controllers;
use App\Models\{Item,Application};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class ApplicationController extends Controller {
 public function index(Request $request){$applications=$request->user()->applications()->with('item')->latest()->paginate(10);return view('account',compact('applications'));}
 public function store(Request $request,Item $item){
  DB::transaction(function()use($request,$item){
   $locked=Item::query()->lockForUpdate()->findOrFail($item->id);
   $existing=$locked->applications()->where('user_id',$request->user()->id)->first();
   if($locked->status!=='published'||$locked->starts_at->lte(now()))throw ValidationException::withMessages(['application'=>'Запис на це заняття недоступний.']);
   if($existing?->status==='active')throw ValidationException::withMessages(['application'=>'Ви вже записані.']);
   if($locked->activeApplications()->count()>=$locked->capacity)throw ValidationException::withMessages(['application'=>'Вільних місць немає.']);
   $locked->applications()->updateOrCreate(['user_id'=>$request->user()->id],['status'=>'active']);
  },3);return back()->with('success','Заявку подано.');
 }
 public function destroy(Request $request,Application $application){
  abort_unless($application->user_id===$request->user()->id,403);
  DB::transaction(function()use($application){Item::query()->lockForUpdate()->findOrFail($application->item_id);$application->update(['status'=>'cancelled']);},3);
  return back()->with('success','Заявку скасовано.');
 }
}
