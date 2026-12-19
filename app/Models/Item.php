<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Item extends Model {
 protected $fillable=['category_id','created_by','title','description','starts_at','ends_at','capacity','image_path','status'];
 protected function casts(): array{return ['starts_at'=>'datetime','ends_at'=>'datetime','capacity'=>'integer'];}
 public function category(){return $this->belongsTo(Category::class);}
 public function author(){return $this->belongsTo(User::class,'created_by');}
 public function applications(){return $this->hasMany(Application::class);}
 public function activeApplications(){return $this->applications()->where('status','active');}
 public function scopePublished($query){return $query->where('status','published');}
 public function getAvailableAttribute(): int{return max(0,$this->capacity-($this->active_applications_count ?? $this->activeApplications()->count()));}
}
