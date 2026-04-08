<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">商品詳細</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-700"><strong>商品名:</strong> {{ $product->product_name }}</p>
                <p class="text-gray-700 mt-2"><strong>説明:</strong> {{ $product->description }}</p>
                <p class="text-gray-700 mt-2"><strong>画像:</strong>
                    @if($product->img_path)
                        <img src="{{ asset('storage/' . $product->img_path) }}" alt="{{ $product->product_name }}" class="mt-2 max-h-48 rounded object-contain" onerror="this.style.display='none'">
                    @else
                        —
                    @endif
                </p>
                <p class="text-gray-700 mt-2"><strong>金額:</strong> ¥{{ number_format($product->price) }}</p>
                <p class="text-gray-700 mt-2"><strong>会社:</strong> {{ $product->company?->company_name ?? '—' }}</p>

                @auth
                    <div class="mt-4 flex items-center gap-4">
                        <form method="POST" action="{{ route('products.like', $product->id) }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2 rounded {{ $is_liked ? 'text-red-600' : 'text-gray-400 hover:text-red-400' }}" title="お気に入り">
                                <svg class="w-6 h-6 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            </button>
                        </form>
                        <a href="{{ route('purchase.index', $product->id) }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">カートに追加する</a>
                    </div>
                @endauth

                <div class="mt-6">
                    <a href="{{ route('products.index') }}" class="inline-block px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">戻る</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
