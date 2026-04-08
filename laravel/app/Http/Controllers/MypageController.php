<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class MypageController extends Controller
{
    /**
     * マイページ（ユーザ情報・出品商品・購入した商品）
     */
    public function index(): View
    {
        $user = auth()->user()->loadForMypage();
        $exhibited_products = $user->getExhibitedProducts();
        $purchased_sales = $user->getPurchasedSales();

        return view('mypage.index', [
            'user' => $user,
            'exhibited_products' => $exhibited_products,
            'purchased_sales' => $purchased_sales,
        ]);
    }
}
