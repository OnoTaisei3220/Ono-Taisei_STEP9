<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">商品新規登録</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">商品登録</h3>
                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label for="productName" class="block text-sm font-medium text-gray-700">商品名</label>
                        <input type="text" id="productName" name="product_name" value="{{ old('product_name') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        @error('product_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="mb-4">
                        <label for="price" class="block text-sm font-medium text-gray-700">価格</label>
                        <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        @error('price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700">商品説明</label>
                        <textarea id="description" name="description" rows="4" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">{{ old('description') }}</textarea>
                        @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="mb-4">
                        <label for="stock" class="block text-sm font-medium text-gray-700">在庫数</label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock', 0) }}" min="0" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm sm:text-sm">
                        @error('stock')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="mb-4">
                        <label for="imgPath" class="block text-sm font-medium text-gray-700">商品画像</label>
                        <input type="file" id="imgPath" name="img_path" accept="image/*" required class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:bg-indigo-50 file:text-indigo-700">
                        @error('img_path')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex gap-4">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">登録</button>
                        <a href="{{ route('mypage.index') }}" class="inline-block px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">戻る</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
