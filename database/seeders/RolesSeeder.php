<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name'=>'admin','display_name'=>'Administrator'],
            ['name'=>'unit','display_name'=>'Unit'],
            ['name'=>'head_legal','display_name'=>'Kepala Legal'],
            ['name'=>'secretary','display_name'=>'Sekretaris Direktur'],
            ['name'=>'director','display_name'=>'Direktur'],
        ];
        foreach ($roles as $r) {
            DB::table('roles')->updateOrInsert(['name'=>$r['name']], $r + ['description'=>null,'updated_at'=>now(),'created_at'=>now()]);
        }
    }
}