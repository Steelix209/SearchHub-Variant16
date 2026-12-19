<?php
namespace Database\Seeders;
use App\Models\{User,Category,Item,Application};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  $admin=User::firstOrNew(['email'=>'admin@searchhub.test']);$admin->forceFill(['name'=>'Адміністратор','password'=>Hash::make('DemoAdmin2026!'),'role'=>'admin'])->save();
  $users=collect(['Олена','Андрій','Марія','Іван','Софія'])->map(function($name,$i){$u=User::firstOrNew(['email'=>'user'.($i+1).'@searchhub.test']);$u->forceFill(['name'=>$name,'password'=>Hash::make('DemoUser2026!'),'role'=>'user'])->save();return $u;});
  $categories=collect([['name'=>'Популярні пошукові системи','slug'=>'engines'],['name'=>'Технології інформаційного пошуку','slug'=>'technology'],['name'=>'Ефективний та безпечний пошук','slug'=>'skills']])->map(fn($c)=>Category::updateOrCreate(['slug'=>$c['slug']],$c));
  $topics=[
   ['Google: основи вебпошуку','Практичне заняття з формулювання запитів, пошуку вебсторінок та аналізу результатів.',0],
   ['Bing: пошук інформації','Ознайомлення з пошуковою системою Bing та її можливостями для пошуку зображень і текстів.',0],
   ['DuckDuckGo і приватність','Розгляд принципів приватного пошуку та налаштувань, пов’язаних із конфіденційністю.',0],
   ['Сканування вебсторінок','Вивчення роботи пошукових роботів, переходів за посиланнями та виявлення нових сторінок.',1],
   ['Індексація вебресурсів','Розгляд структури пошукового індексу та способів підготовки матеріалів до пошуку.',1],
   ['Ранжування результатів','Пояснення релевантності, сигналів ранжування та відмінностей між результатами пошуку.',1],
   ['Оператори пошуку Google','Практика використання лапок, site: та інших операторів для уточнення пошукового запиту.',2],
   ['Перевірка достовірності джерел','Аналіз авторства, дат публікацій та порівняння відомостей із незалежними джерелами.',2],
   ['Безпечний пошук в Інтернеті','Огляд фішингових сторінок, підозрілих посилань і правил безпечного переходу.',2],
   ['Пошук зображень','Вивчення пошуку графічних матеріалів та перевірки їхнього походження.',2],
   ['Google Scholar: науковий пошук','Практика пошуку статей, авторів та бібліографічних відомостей для навчальних робіт.',0],
   ['Порівняння пошукових систем','Порівняння результатів однакових запитів у різних пошукових сервісах.',0],
   ['Пошук документів і PDF','Вивчення способів знаходження методичних матеріалів, документів та навчальних посібників.',2],
   ['Основи SEO та індексації','Огляд семантичної розмітки, метаданих і доступності сторінки для пошукових роботів.',1],
   ['Історія розвитку вебпошуку','Ознайомлення з етапами розвитку пошукових технологій і їх впливом на доступ до інформації.',1],
  ];
  $items=collect($topics)->map(function($topic,$i)use($admin,$categories){$start=now()->addDays($i+2)->setTime(15,0);return Item::updateOrCreate(['title'=>$topic[0]],['description'=>$topic[1],'category_id'=>$categories[$topic[2]]->id,'created_by'=>$admin->id,'starts_at'=>$start,'ends_at'=>$start->copy()->addHour(),'capacity'=>$i===0?2:20,'status'=>$i<12?'published':($i===14?'archived':'draft')]);});
  for($i=0;$i<10;$i++){Application::updateOrCreate(['user_id'=>$users[$i%5]->id,'item_id'=>$items[$i<2?0:$i-1]->id],['status'=>'active']);}
  Application::updateOrCreate(['user_id'=>$users[0]->id,'item_id'=>$items[10]->id],['status'=>'cancelled']);
  Application::updateOrCreate(['user_id'=>$users[1]->id,'item_id'=>$items[11]->id],['status'=>'cancelled']);
 }
}
