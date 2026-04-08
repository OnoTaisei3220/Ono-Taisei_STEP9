<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountEditController extends Controller
{
    /**
     * アカウント編集フォーム
     */
    public function edit(): View
    {
        return view('account.edit', ['user' => auth()->user()]);
    }

    /**
     * アカウント更新。更新後マイページへ。
     */
    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_kanji' => ['required', 'string', 'max:255'],
            'name_kana' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);
        $user->update($request->only(['name', 'name_kanji', 'name_kana', 'email']));
        return redirect()->route('mypage.index')->with('status', 'アカウントを更新しました。');
    }
}
