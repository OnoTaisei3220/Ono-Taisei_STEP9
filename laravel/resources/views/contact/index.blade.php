<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">お問い合わせフォーム</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('contact.send') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="contactName" class="block text-sm font-medium text-gray-700">名前</label>
                        <input type="text" id="contactName" name="name" value="{{ old('name') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="mb-4">
                        <label for="contactEmail" class="block text-sm font-medium text-gray-700">メールアドレス</label>
                        <input type="email" id="contactEmail" name="email" value="{{ old('email') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="mb-4">
                        <label for="contactBody" class="block text-sm font-medium text-gray-700">お問い合わせ内容</label>
                        <textarea id="contactBody" name="body" rows="6" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">{{ old('body') }}</textarea>
                        @error('body')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex gap-4">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">送信</button>
                        <a href="{{ route('products.index') }}" class="inline-block px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">戻る</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
