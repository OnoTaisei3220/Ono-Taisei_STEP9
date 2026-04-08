<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    /**
     * 購入画面（個数入力）。残り0の場合は購入不可。
     */
    public function index(int $id): View|RedirectResponse
    {
        $product = Product::findWithCompanyOrFail($id);
        if ($product->stock <= 0) {
            return redirect()->route('products.show', $id)->with('error', '在庫がありません。');
        }
        return view('purchase.index', ['product' => $product]);
    }

    /**
     * 購入処理（sales 登録・stock 減算）。完了後は商品一覧へ。
     */
    public function store(Request $request, int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . $product->stock],
        ]);
        $quantity = (int) $request->quantity;
        if (!$product->isPurchasable($quantity)) {
            return back()->with('error', '在庫が不足しています。');
        }
        $product->purchaseBy(auth()->id(), $quantity);
        return redirect()->route('products.index')->with('status', '購入しました。');
    }

    /**
     * 購入API（Postman用）。JSONで user_id, quantity を受け取り、sales 登録・stock 減算後に JSON で返す。
     */
    public function storeApi(Request $request, int $id): \Illuminate\Http\JsonResponse
    {
        $product = Product::findOrFail($id);
        $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:' . $product->stock],
        ]);
        $quantity = (int) $request->quantity;
        $user_id = (int) $request->user_id;
        if (!$product->isPurchasable($quantity)) {
            return response()->json(['success' => false, 'message' => '在庫が不足しています。'], 422);
        }
        $product->purchaseBy($user_id, $quantity);
        return response()->json(['success' => true, 'message' => '購入しました。', 'remaining_stock' => $product->fresh()->stock]);
    }
}
