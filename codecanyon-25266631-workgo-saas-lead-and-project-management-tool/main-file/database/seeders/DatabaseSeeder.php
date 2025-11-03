<?php

namespace Database\Seeders;

use App\Models\Utility;
use Illuminate\Http\Request;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(Request $request)
    {
        Artisan::call('module:migrate LandingPage');
        Artisan::call('module:seed LandingPage');

        if($request->route()->getName()!='LaravelUpdater::database')
        {
            $this->call([
                PlansTableSeeder::class,
                UsersTableSeeder::class,
                NotificationSeeder::class,
                AiTemplateSeeder::class,
            ]);
        }else{
            Utility::languagecreate();
        }
    }
}
