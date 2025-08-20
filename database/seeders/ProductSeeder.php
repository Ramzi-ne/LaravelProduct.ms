<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            
            'name'=>'iphone',
            'price'=>'100',
            'discription'=>'is good',
            'name'=>'ggggg',
            'price'=>'5666',
            'discription'=>'is ferr'

        ]);
    }
}
