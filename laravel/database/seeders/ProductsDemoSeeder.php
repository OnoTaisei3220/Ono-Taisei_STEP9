<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * 商品一覧の見本データ（複数ユーザーの出品）。
 * ログイン中は「自分以外」の商品として表示されます。
 */
class ProductsDemoSeeder extends Seeder
{
    public function run(): void
    {
        $companyId = 1;

        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='
        );
        Storage::disk('public')->put('products/demo.png', $png);
        $img = 'products/demo.png';

        $sellerA = User::firstOrCreate(
            ['email' => 'seller-a@demo.local'],
            [
                'name' => 'デモ出品者A',
                'name_kanji' => 'デモ出品者A',
                'name_kana' => 'デモシュッピンシャエー',
                'password' => Hash::make('password'),
                'company_id' => $companyId,
            ]
        );

        $sellerB = User::firstOrCreate(
            ['email' => 'seller-b@demo.local'],
            [
                'name' => 'デモ出品者B',
                'name_kanji' => 'デモ出品者B',
                'name_kana' => 'デモシュッピンシャビー',
                'password' => Hash::make('password'),
                'company_id' => $companyId,
            ]
        );

        $rows = [
            ['user_id' => $sellerA->id, 'product_name' => '鉛筆', 'description' => '描きやすい鉛筆です', 'price' => 200],
            ['user_id' => $sellerB->id, 'product_name' => 'イヤホン', 'description' => 'ワイヤレスです。', 'price' => 1000],
            ['user_id' => $sellerB->id, 'product_name' => 'タブレット', 'description' => '軽量です', 'price' => 25000],
            ['user_id' => $sellerB->id, 'product_name' => 'デスク', 'description' => '昇降できます', 'price' => 30000],
        ];

        foreach ($rows as $row) {
            Product::firstOrCreate(
                [
                    'user_id' => $row['user_id'],
                    'product_name' => $row['product_name'],
                ],
                [
                    'company_id' => $companyId,
                    'price' => $row['price'],
                    'stock' => 10,
                    'description' => $row['description'],
                    'img_path' => $img,
                ]
            );
        }
    }
}
