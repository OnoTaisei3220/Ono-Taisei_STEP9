<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">購入画面</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                <p class="text-gray-700"><strong>商品名:</strong> {{ $product->product_name }}</p>
                <p class="text-gray-700 mt-2"><strong>説明:</strong> {{ $product->description }}</p>
                @if($product->img_path)
                    <p class="text-gray-700 mt-2"><strong>画像:</strong></p>
                    <img src="{{ asset('storage/' . $product->img_path) }}" alt="" class="mt-2 max-h-40 rounded object-contain" onerror="this.style.display='none'">
                @endif
                <form method="POST" action="{{ route('purchase.store', $product->id) }}" class="mt-6">
                    @csrf
                    <div class="mb-4">
                        <label for="quantity" class="block text-sm font-medium text-gray-700">購入個数</label>
                        <input type="number" id="quantity" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="{{ $product->stock }}"
                               class="mt-1 block w-24 rounded-md border-gray-300 shadow-sm sm:text-sm">
                        @error('quantity')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <p class="text-gray-700"><strong>金額:</strong> ¥{{ number_format($product->price) }}</p>
                    <p class="text-gray-700"><strong>残り:</strong> {{ $product->stock }}</p>
                    <p class="text-gray-700"><strong>会社:</strong> {{ $product->company?->company_name ?? '—' }}</p>
                    <div class="mt-6 flex gap-4">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">購入する</button>
                        <a href="{{ route('products.show', $product->id) }}" class="inline-block px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">戻る</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
