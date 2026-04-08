<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * お問い合わせフォーム表示
     */
    public function index(): View
    {
        return view('contact.index');
    }

    /**
     * お問い合わせ送信（送信後は商品一覧へ）
     */
    public function send(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'body' => ['required', 'string'],
        ]);

        // TODO: メール送信など。ここではフラッシュのみ。
        return redirect()->route('products.index')->with('status', 'お問い合わせを受け付けました。');
    }
}
