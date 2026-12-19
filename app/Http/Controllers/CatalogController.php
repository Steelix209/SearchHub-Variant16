<?php
namespace App\Http\Controllers;
use App\Models\{Item,Category};
use Illuminate\Http\Request;
class CatalogController extends Controller {
 private function upcomingItems(){ return Item::published()->where('starts_at','>',now())->with('category')->withCount('activeApplications')->orderBy('starts_at')->limit(3)->get(); }
 public function home(){ return view('horizon',['items'=>$this->upcomingItems()]); }
 public function classic(){ return view('home',['items'=>$this->upcomingItems()]); }
 public function index(Request $request){
  $filters=$request->validate(['q'=>'nullable|string|max:150','category'=>'nullable|integer|exists:categories,id','from'=>'nullable|date_format:Y-m-d','to'=>'nullable|date_format:Y-m-d'.($request->filled('from')?'|after_or_equal:from':'')]);
  $query=Item::published()->with('category')->withCount('activeApplications');
  if(!empty($filters['q']))$query->where('title','like','%'.$filters['q'].'%');
  if(!empty($filters['category']))$query->where('category_id',$filters['category']);
  if(!empty($filters['from']))$query->whereDate('starts_at','>=',$filters['from']);
  if(!empty($filters['to']))$query->whereDate('starts_at','<=',$filters['to']);
  $items=$query->orderBy('starts_at')->paginate(9)->withQueryString();$categories=Category::orderBy('name')->get();return view('items.index',compact('items','categories'));
 }
 public function show(Item $item){abort_unless($item->status==='published',404);$item->load('category')->loadCount('activeApplications');$application=auth()->check()?$item->activeApplications()->where('user_id',auth()->id())->first():null;return view('items.show',compact('item','application'));}
}
