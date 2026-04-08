<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">アカウント編集</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">アカウント情報編集</h3>
                <form method="POST" action="{{ route('account.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label for="userName" class="block text-sm font-medium text-gray-700">ユーザ名</label>
                        <input type="text" id="userName" name="name" value="{{ old('name', $user->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700">Eメール</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="mb-4">
                        <label for="nameKanji" class="block text-sm font-medium text-gray-700">名前(漢字)</label>
                        <input type="text" id="nameKanji" name="name_kanji" value="{{ old('name_kanji', $user->name_kanji) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        @error('name_kanji')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="mb-4">
                        <label for="nameKana" class="block text-sm font-medium text-gray-700">カナ</label>
                        <input type="text" id="nameKana" name="name_kana" value="{{ old('name_kana', $user->name_kana) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        @error('name_kana')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex gap-4">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">更新</button>
                        <a href="{{ route('mypage.index') }}" class="inline-block px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">戻る</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
