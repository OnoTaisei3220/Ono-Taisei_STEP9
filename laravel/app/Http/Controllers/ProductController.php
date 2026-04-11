<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Like;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * 商品一覧（ログインユーザ以外・商品番号昇順）。検索は非同期で別エンドポイントを想定。
     */
    public function index(Request $request): View
    {
        $product_name = $request->query('product_name');
        $min_price = $request->query('min_price');
        $max_price = $request->query('max_price');
        $products = Product::getIndexProducts(
            auth()->id(),
            $product_name,
            $min_price ? (int) $min_price : null,
            $max_price ? (int) $max_price : null
        );

        return view('products.index', [
            'products' => $products,
        ]);
    }

    /**
     * 商品一覧検索（非同期用 JSON）。条件・並びは index と同一。
     */
    public function search(Request $request): JsonResponse
    {
        $product_name = $request->query('product_name');
        $min_price = $request->query('min_price');
        $max_price = $request->query('max_price');
        $products = Product::getIndexProducts(
            auth()->id(),
            $product_name,
            $min_price !== null && $min_price !== '' ? (int) $min_price : null,
            $max_price !== null && $max_price !== '' ? (int) $max_price : null
        );

        return response()->json([
            'products' => $products->map(static function (Product $p) {
                return [
                    'id' => $p->id,
                    'product_name' => $p->product_name,
                    'description' => $p->description,
                    'price_formatted' => number_format($p->price),
                    'img_url' => $p->img_path ? asset('storage/'.$p->img_path) : null,
                    'detail_url' => route('products.show', $p->id),
                ];
            })->values(),
        ]);
    }

    /**
     * 商品詳細
     */
    public function show(int $id): View
    {
        $product = Product::findWithCompanyOrFail($id);
        $is_liked = false;
        if (auth()->check()) {
            $is_liked = $product->isLikedBy(auth()->id());
        }

        return view('products.show', [
            'product' => $product,
            'is_liked' => $is_liked,
        ]);
    }

    /**
     * 商品新規登録フォーム
     */
    public function create(): View
    {
        return view('products.create');
    }

    /**
     * 商品新規登録処理。登録後マイページへ。
     */
    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $request->validate([
            'product_name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string', 'max:255'],
            'stock' => ['required', 'integer', 'min:0'],
            'img_path' => ['required', 'file', 'image', 'max:2048'],
        ]);
        $path = $request->file('img_path')->store('products', 'public');
        $user->products()->create([
            'company_id' => $user->company_id ?? 1,
            'product_name' => $request->product_name,
            'price' => $request->price,
            'description' => $request->description,
            'stock' => $request->stock,
            'img_path' => $path,
        ]);
        return redirect()->route('mypage.index')->with('status', '商品を登録しました。');
    }

    /**
     * お気に入りトグル（押すたびに登録/削除）
     */
    public function toggleLike(int $id): RedirectResponse
    {
        Product::findOrFail($id);
        Like::toggle(auth()->id(), $id);
        return redirect()->back();
    }
}
