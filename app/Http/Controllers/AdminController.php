<?php
namespace App\Http\Controllers;
use App\Models\{Item,Category,User,Application};
use App\Http\Requests\{StoreItemRequest,UpdateItemRequest};
use Illuminate\Support\Facades\{DB,Storage};
use Illuminate\Validation\ValidationException;
class AdminController extends Controller {
 public function dashboard(){return view('admin.dashboard');}
 public function index(){ $items=Item::with('category')->withCount('activeApplications')->latest()->paginate(15);return view('admin.index',compact('items')); }
 public function create(){return view('admin.form',['item'=>new Item(['status'=>'draft','capacity'=>20]),'categories'=>Category::all()]);}
 public function store(StoreItemRequest $request){$data=$request->safe()->except('image');$data['created_by']=$request->user()->id;if($request->hasFile('image'))$data['image_path']=$request->file('image')->store('items','public');try{Item::create($data);}catch(\Throwable $e){if(!empty($data['image_path']))Storage::disk('public')->delete($data['image_path']);throw $e;}return redirect()->route('admin.items.index')->with('success','Заняття створено.');}
 public function show(Item $item){$item->load('category')->loadCount('activeApplications');return view('admin.show',compact('item'));}
 public function edit(Item $item){return view('admin.form',['item'=>$item,'categories'=>Category::all()]);}
 public function update(UpdateItemRequest $request,Item $item){$data=$request->safe()->except('image');$newPath=$request->hasFile('image')?$request->file('image')->store('items','public'):null;$oldPath=null;try{DB::transaction(function()use($item,$data,$newPath,&$oldPath){$locked=Item::query()->lockForUpdate()->findOrFail($item->id);if($data['capacity']<$locked->activeApplications()->count())throw ValidationException::withMessages(['capacity'=>'Місткість менша за кількість активних заявок.']);if($newPath){$oldPath=$locked->image_path;$data['image_path']=$newPath;}$locked->update($data);},3);}catch(\Throwable $e){if($newPath)Storage::disk('public')->delete($newPath);throw $e;}if($oldPath)Storage::disk('public')->delete($oldPath);return redirect()->route('admin.items.index')->with('success','Зміни збережено.');}
 public function destroy(Item $item){$path=null;$archived=DB::transaction(function()use($item,&$path){$locked=Item::query()->lockForUpdate()->findOrFail($item->id);if($locked->applications()->exists()){$locked->update(['status'=>'archived']);return true;}$path=$locked->image_path;$locked->delete();return false;},3);if($path)Storage::disk('public')->delete($path);return back()->with('success',$archived?'Є заявки — заняття архівовано.':'Заняття видалено.');}
 public function applications(Item $item){$applications=$item->applications()->with('user')->latest()->paginate(15);return view('admin.applications',compact('item','applications'));}
 public function users(){ $users=User::withCount('applications')->latest()->paginate(15);return view('admin.users',compact('users')); }
 public function statistics(){ $stats=['Усі заняття'=>Item::count(),'Опубліковані'=>Item::published()->count(),'Користувачі'=>User::where('role','user')->count(),'Активні заявки'=>Application::where('status','active')->count()];$top=Item::withCount('activeApplications')->orderByDesc('active_applications_count')->limit(5)->get();return view('admin.statistics',compact('stats','top')); }
}
