<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Freelancer;
use App\Models\skill;
use App\Models\User;
use Illuminate\Database\Seeder;
use Nette\Utils\Random;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Admin::factory()->create([
            'name' => 'Test admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('123456789')
        ]);
        User::factory()->create([
           











            
        ]);
        
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'User One',
        //     'email' => 'user@example.com',
        //     'password' => Hash::make('password'),
        //     'bio' => 'Lorem ipsum dolor sit amet.',
        //     'id_img' => 'user1-id.jpg',
        //     'self_img' => 'user1-self.jpg',
        //     'created_at' => now(),
        //     'updated_at' => now(),
        // ]);
        // Admin::factory()->create([
        //     'name' => 'Test admin',
        //     'email' => 'admin@example.com',
        //     'password' => Hash::make('123456789')
        // ]);
        // Freelancer::factory()->create([
        //     'name' => 'Freelancer One',
        //     'email' => 'freelancer@example.com',
        //     'password' => Hash::make('password'),
        //     'bio' => 'Experienced web developer.',
        //     'experience' => '5 years',
        //     'id_img' => 'freelancer1-id.jpg',
        //     'self_img' => 'freelancer1-self.jpg',
        //     'created_at' => now(),
        //     'updated_at' => now(),
        // ]);
 // Skill::factory(8)->create();
$skills = [
            'تطوير تطبيقات',
            'تطبيقات الموبايل',
            'تصميم جرافيك',
            'كتابة المحتوى',
            'التسويق الرقمي',
            'الترجمة',
            'مونتاج الفيديو',
            'تحسين محركات البحث'
        ];
        foreach($skills as $skill){
            skill::factory()->create([
            'name_skill' => $skill,
            ]);
        }
//         /* user : view , store , update , delete */
//         /**create perm */
//         Permission::create(['name'=>'users.view','guard_name'=>'admin','description'=>'anything']);
//         Permission::create(['name'=>'users.store','guard_name'=>'admin','description'=>'anything']);
//         Permission::create(['name'=>'users.update','guard_name'=>'admin','description'=>'anything']);
//         Permission::create(['name'=>'users.delete','guard_name'=>'admin','description'=>'anything']);
//         /** انشاء create role */
//        $super = Role::create(['name'=>'super','guard_name'=>'admin']);
//        $viewer = Role::create(['name'=>'viewer','guard_name'=>'admin']);
//        $editor = Role::create(['name'=>'editor','guard_name'=>'admin']);
//        /**give perm to role */
//        $super->givePermissionTo(permission::all());
//        $viewer->givePermissionTo(['users.view']);
//        $editor->givePermissionTo(['users.view','users.store','users.delete']);
//        /**give per to user */
//        $user = Admin::find(1);
//        $user->syncRoles('editor');

    }
}
