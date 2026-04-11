<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">購入画面</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200" x-data="">
                <p class="text-gray-700"><strong>商品名:</strong> {{ $product->product_name }}</p>
                <p class="text-gray-700 mt-2"><strong>説明:</strong> {{ $product->description }}</p>
                @if($product->img_path)
                    <p class="text-gray-700 mt-2"><strong>画像:</strong></p>
                    <img src="{{ asset('storage/' . $product->img_path) }}" alt="" class="mt-2 max-h-40 rounded object-contain" onerror="this.style.display='none'">
                @endif
                <form id="purchase-form" method="POST" action="{{ route('purchase.store', $product->id) }}" class="mt-6">
                    @csrf
                    <div class="mb-4">
                        <label for="purchase-quantity" class="block text-sm font-medium text-gray-700">購入個数</label>
                        <input type="number" id="purchase-quantity" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="{{ $product->stock }}"
                               required
                               class="mt-1 block w-24 rounded-md border-gray-300 shadow-sm sm:text-sm">
                        @error('quantity')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <p class="text-gray-700"><strong>金額:</strong> ¥{{ number_format($product->price) }}</p>
                    <p class="text-gray-700"><strong>残り:</strong> {{ $product->stock }}</p>
                    <p class="text-gray-700"><strong>会社:</strong> {{ $product->company?->company_name ?? '—' }}</p>
                    <div class="mt-6 flex gap-4">
                        <button
                            type="button"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150"
                            x-on:click="
                                const el = document.getElementById('purchase-quantity');
                                if (!el.checkValidity()) { el.reportValidity(); return; }
                                const n = parseInt(el.value, 10);
                                document.getElementById('confirm-display-quantity').textContent = String(n);
                                document.getElementById('confirm-display-total').textContent = ({{ $product->price }} * n).toLocaleString('ja-JP');
                                $dispatch('open-modal', 'confirm-purchase');
                            "
                        >購入する</button>
                        <a href="{{ route('products.show', $product->id) }}" class="inline-block px-4 py-2 bg-gray-400 text-white rounded hover:bg-gray-500">戻る</a>
                    </div>
                </form>

                <x-modal name="confirm-purchase" maxWidth="md" focusable>
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900">購入の確認</h3>
                        <p class="mt-2 text-sm text-gray-600">以下の内容で購入してよろしいですか？</p>
                        <dl class="mt-4 text-sm text-gray-700 space-y-2">
                            <div class="flex gap-2"><dt class="font-medium shrink-0">商品名</dt><dd>{{ $product->product_name }}</dd></div>
                            <div class="flex gap-2"><dt class="font-medium shrink-0">単価</dt><dd>¥{{ number_format($product->price) }}</dd></div>
                            <div class="flex gap-2"><dt class="font-medium shrink-0">個数</dt><dd><span id="confirm-display-quantity">—</span></dd></div>
                            <div class="flex gap-2"><dt class="font-medium shrink-0">合計</dt><dd>¥<span id="confirm-display-total">—</span></dd></div>
                        </dl>
                        <div class="mt-6 flex justify-end gap-3">
                            <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'confirm-purchase')">
                                キャンセル
                            </x-secondary-button>
                            <x-primary-button type="button" x-on:click="document.getElementById('purchase-form').requestSubmit()">
                                購入を確定する
                            </x-primary-button>
                        </div>
                    </div>
                </x-modal>
            </div>
        </div>
    </div>
</x-app-layout>
