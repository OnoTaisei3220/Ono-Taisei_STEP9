<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ExhibitedProductController extends Controller
{
    /**
     * 出品商品詳細。自分の商品のみ。
     */
    public function show(int $id): View|RedirectResponse
    {
        $product = Product::findOwnedWithCompanyOrFail(auth()->id(), $id);
        return view('exhibited.show', ['product' => $product]);
    }

    /**
     * 出品商品編集フォーム
     */
    public function edit(int $id): View|RedirectResponse
    {
        $product = Product::findOwnedOrFail(auth()->id(), $id);
        return view('exhibited.edit', ['product' => $product]);
    }

    /**
     * 出品商品更新。更新後は出品商品詳細へ。
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $product = Product::findOwnedOrFail(auth()->id(), $id);
        $rules = [
            'product_name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0'],
        ];
        if ($request->hasFile('img_path')) {
            $rules['img_path'] = ['file', 'image', 'max:2048'];
        }
        $request->validate($rules);
        $data = $request->only(['product_name', 'price', 'description', 'stock']);
        if ($request->hasFile('img_path')) {
            if ($product->img_path) {
                Storage::disk('public')->delete($product->img_path);
            }
            $data['img_path'] = $request->file('img_path')->store('products', 'public');
        }
        $product->update($data);
        return redirect()->route('exhibited.show', $id)->with('status', '更新しました。');
    }

    /**
     * 出品商品削除。確認ダイアログはフロントで表示想定。削除後マイページへ。
     */
    public function destroy(int $id): RedirectResponse
    {
        $product = Product::findOwnedOrFail(auth()->id(), $id);
        if ($product->img_path) {
            Storage::disk('public')->delete($product->img_path);
        }
        $product->delete();
        return redirect()->route('mypage.index')->with('status', '商品を削除しました。');
    }
}
