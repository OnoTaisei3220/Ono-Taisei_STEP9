<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">出品商品詳細</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-700"><strong>商品名:</strong> {{ $product->product_name }}</p>
                <p class="text-gray-700 mt-2"><strong>説明:</strong> {{ $product->description }}</p>
                <p class="text-gray-700 mt-2"><strong>画像:</strong>
                    @if($product->img_path)
                        <img src="{{ asset('storage/' . $product->img_path) }}" alt="" class="mt-2 max-h-48 rounded object-contain" onerror="this.style.display='none'">
                    @else — @endif
                </p>
                <p class="text-gray-700 mt-2"><strong>金額:</strong> ¥{{ number_format($product->price) }}</p>
                <div class="mt-6 flex gap-4">
                    <a href="{{ route('exhibited.edit', $product->id) }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">編集</a>
                    <form method="POST" action="{{ route('exhibited.destroy', $product->id) }}" class="inline" onsubmit="return confirm('削除してよろしいですか？');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">削除する</button>
                    </form>
                    <a href="{{ route('mypage.index') }}" class="inline-block px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">戻る</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
