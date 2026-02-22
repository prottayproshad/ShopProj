<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $area = Area::create([
            'name' => 'Main Area',
            'code' => 'MAIN',
            'description' => 'Primary community area',
            'is_active' => true,
        ]);

        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@admin.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);
        Wallet::create(['user_id' => $superAdmin->id, 'balance' => 0]);

        $areaAdmin = User::create([
            'name' => 'Area Admin',
            'email' => 'admin@area.com',
            'password' => Hash::make('password'),
            'role' => 'area_admin',
            'area_id' => $area->id,
            'is_active' => true,
        ]);
        Wallet::create(['user_id' => $areaAdmin->id, 'balance' => 0]);

        $fieldMember = User::create([
            'name' => 'Field Member',
            'email' => 'field@member.com',
            'password' => Hash::make('password'),
            'role' => 'field_member',
            'area_id' => $area->id,
            'assigned_admin_id' => $areaAdmin->id,
            'is_active' => true,
        ]);
        Wallet::create(['user_id' => $fieldMember->id, 'balance' => 0]);

        $customer = User::create([
            'name' => 'Test Customer',
            'email' => 'customer@test.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'area_id' => $area->id,
            'address' => '123 Customer Street',
            'phone' => '01700000001',
            'is_active' => true,
        ]);
        Wallet::create(['user_id' => $customer->id, 'balance' => 1000]);

        $delivery = User::create([
            'name' => 'Delivery Staff',
            'email' => 'delivery@staff.com',
            'password' => Hash::make('password'),
            'role' => 'delivery_staff',
            'area_id' => $area->id,
            'is_active' => true,
        ]);
        Wallet::create(['user_id' => $delivery->id, 'balance' => 0]);

        $cat1 = ProductCategory::create(['name' => 'Vegetables', 'slug' => 'vegetables', 'sort_order' => 1]);
        $cat2 = ProductCategory::create(['name' => 'Groceries', 'slug' => 'groceries', 'sort_order' => 2]);

        Product::create([
            'category_id' => $cat1->id,
            'name' => 'Tomato',
            'unit' => 'kg',
            'price_per_unit' => 40,
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $cat1->id,
            'name' => 'Potato',
            'unit' => 'kg',
            'price_per_unit' => 35,
            'is_active' => true,
        ]);
        Product::create([
            'category_id' => $cat2->id,
            'name' => 'Rice',
            'unit' => 'kg',
            'price_per_unit' => 70,
            'is_active' => true,
        ]);
    }
}
