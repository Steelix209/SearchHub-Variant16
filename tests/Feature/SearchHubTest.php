<?php
namespace Tests\Feature;
use App\Models\{User,Category,Item,Application};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
class SearchHubTest extends TestCase {
 use RefreshDatabase;
 protected function setUp(): void {parent::setUp();$this->withoutVite();$this->seed();}
 private function user(int $n=1): User {return User::where('email','user'.$n.'@searchhub.test')->firstOrFail();}
 private function admin(): User {return User::where('role','admin')->firstOrFail();}
 private function openItem(): Item {return Item::published()->whereDoesntHave('applications')->firstOrFail();}
 private function payload(array $extra=[]): array {return array_replace(['title'=>'Тестове заняття','description'=>'Опис тестового заняття з інформаційного пошуку.','category_id'=>Category::first()->id,'starts_at'=>now()->addDays(3)->format('Y-m-d H:i:s'),'ends_at'=>now()->addDays(3)->addHour()->format('Y-m-d H:i:s'),'capacity'=>20,'status'=>'published'],$extra);}
 public function test_home_and_catalog(): void {$this->get('/')->assertOk();$this->get('/items')->assertOk()->assertSee('Знайдено: 12')->assertDontSee('Історія розвитку вебпошуку');}
 public function test_horizon_connects_guest_and_authenticated_navigation(): void {
  $this->get('/SearchHub-Horizon.html')->assertOk()->assertSee('Актуальні заняття')->assertSee('Google: основи вебпошуку')->assertSee('Пошукові системи')->assertSee('Популярні пошукові системи')->assertSee('Реєстрація')->assertSee(route('items.index'))->assertSee(route('classic.home'));
  $this->get('/classic')->assertOk()->assertSee('Найближчі заняття');
  $this->actingAs($this->user())->get('/SearchHub-Horizon.html')->assertOk()->assertSee(route('account'))->assertDontSee('Адмінпанель');
  $this->actingAs($this->admin())->get('/')->assertOk()->assertSee(route('admin.dashboard'));
 }
 public function test_search_filters_and_pagination(): void {$this->get('/items?q=Google')->assertOk()->assertSee('Google: основи вебпошуку')->assertDontSee('Bing: пошук інформації');$this->get('/items?category='.Category::where('slug','engines')->first()->id)->assertOk()->assertDontSee('Сканування вебсторінок');$this->get('/items?page=2')->assertOk();}
 public function test_unpublished_and_missing_are_hidden(): void {$this->get('/items/'.Item::where('status','draft')->first()->id)->assertNotFound();$this->get('/items/99999')->assertNotFound();}
 public function test_registration_ignores_role(): void {$this->post('/register',['name'=>'Tester','email'=>'new@example.test','password'=>'password123','password_confirmation'=>'password123','role'=>'admin'])->assertRedirect('/account');$this->assertDatabaseHas('users',['email'=>'new@example.test','role'=>'user']);}
 public function test_login(): void {$this->post('/login',['email'=>'user1@searchhub.test','password'=>'DemoUser2026!'])->assertRedirect('/account');$this->assertAuthenticatedAs($this->user());}
 public function test_guest_cannot_apply(): void {$this->post('/items/'.$this->openItem()->id.'/apply')->assertRedirect('/login');}
 public function test_user_cannot_access_admin(): void {$this->actingAs($this->user())->get('/admin')->assertForbidden();$this->post('/admin/items',$this->payload())->assertForbidden();}
 public function test_apply_duplicate_cancel_and_reactivate(): void {$item=$this->openItem();$url='/items/'.$item->id.'/apply';$this->actingAs($this->user())->post($url)->assertRedirect();$a=Application::where('item_id',$item->id)->firstOrFail();$this->post($url)->assertSessionHasErrors('application');$this->delete('/applications/'.$a->id)->assertRedirect();$this->assertDatabaseHas('applications',['id'=>$a->id,'status'=>'cancelled']);$this->post($url)->assertRedirect();$this->assertDatabaseHas('applications',['id'=>$a->id,'status'=>'active']);$this->assertEquals(1,$item->applications()->count());}
 public function test_full_item_rejects_application(): void {$item=Item::where('capacity',2)->firstOrFail();$this->actingAs($this->user(3))->post('/items/'.$item->id.'/apply')->assertSessionHasErrors('application');$this->assertEquals(2,$item->activeApplications()->count());}
 public function test_cancel_only_own(): void {$a=$this->user(2)->applications()->firstOrFail();$this->actingAs($this->user())->delete('/applications/'.$a->id)->assertForbidden();}
 public function test_account(): void {$this->actingAs($this->user())->get('/account')->assertOk()->assertSee('user1@searchhub.test')->assertDontSee('user2@searchhub.test');}
 public function test_admin_crud_and_upload(): void {Storage::fake('public');$this->actingAs($this->admin())->post('/admin/items',$this->payload(['image'=>UploadedFile::fake()->createWithContent('test.png',base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+j2ioAAAAASUVORK5CYII='))]))->assertRedirect('/admin/items');$item=Item::where('title','Тестове заняття')->firstOrFail();Storage::disk('public')->assertExists($item->image_path);$this->get('/admin/items/'.$item->id)->assertOk();$this->put('/admin/items/'.$item->id,$this->payload(['title'=>'Оновлене заняття']))->assertRedirect('/admin/items');$this->delete('/admin/items/'.$item->id)->assertRedirect();$this->assertDatabaseMissing('items',['id'=>$item->id]);}
 public function test_validation_and_capacity(): void {$this->actingAs($this->admin())->post('/admin/items',$this->payload(['title'=>'а','capacity'=>0]))->assertSessionHasErrors(['title','capacity']);$item=Item::where('capacity',2)->firstOrFail();$this->put('/admin/items/'.$item->id,$this->payload(['capacity'=>1]))->assertSessionHasErrors('capacity');}
 public function test_archive_instead_of_delete(): void {$item=Item::where('capacity',2)->firstOrFail();$this->actingAs($this->admin())->delete('/admin/items/'.$item->id)->assertRedirect();$this->assertDatabaseHas('items',['id'=>$item->id,'status'=>'archived']);$this->assertEquals(2,$item->applications()->count());}
 public function test_date_range_and_combined_filters(): void {
  $item=Item::published()->where('title','Bing: пошук інформації')->firstOrFail();
  $date=$item->starts_at->format('Y-m-d');
  $this->get('/items?'.http_build_query(['q'=>'Bing','category'=>$item->category_id,'from'=>$date,'to'=>$date]))->assertOk()->assertSee($item->title)->assertSee('Знайдено: 1');
  $this->get('/items?'.http_build_query(['from'=>now()->addYears(2)->format('Y-m-d')]))->assertOk()->assertSee('Занять не знайдено');
 }
 public function test_admin_draft_publish_and_pages(): void {
  $this->actingAs($this->admin());
  foreach(['/admin','/admin/items','/admin/items/create','/admin/users','/admin/statistics'] as $path)$this->get($path)->assertOk();
  $this->post('/admin/items',$this->payload(['status'=>'draft']))->assertRedirect('/admin/items');
  $item=Item::where('title','Тестове заняття')->firstOrFail();
  $this->get('/items/'.$item->id)->assertNotFound();
  $this->get('/admin/items/'.$item->id.'/edit')->assertOk();
  $this->get('/admin/items/'.$item->id.'/applications')->assertOk();
  $this->put('/admin/items/'.$item->id,$this->payload(['status'=>'published']))->assertRedirect('/admin/items');
  $this->get('/items/'.$item->id)->assertOk()->assertSee($item->title);
 }
 public function test_statistics(): void {$this->actingAs($this->admin())->get('/admin/statistics')->assertOk()->assertViewHas('stats',fn($stats)=>$stats['Усі заняття']===15&&$stats['Активні заявки']===10);}
}
