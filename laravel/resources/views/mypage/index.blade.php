<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">マイページ</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            {{-- ユーザ情報 --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <a href="{{ route('account.edit') }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 mb-4">アカウント編集</a>
                <p class="text-gray-700"><strong>ユーザ名:</strong> {{ $user->name }}</p>
                <p class="text-gray-700"><strong>Eメール:</strong> {{ $user->email }}</p>
                <p class="text-gray-700"><strong>名前:</strong> {{ $user->name_kanji }}</p>
                <p class="text-gray-700"><strong>カナ:</strong> {{ $user->name_kana }}</p>
            </div>

            {{-- 出品商品 --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-2">&lt;出品商品&gt;</h3>
                <a href="{{ route('products.create') }}" class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 mb-4">新規登録</a>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">商品番号</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">商品名</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">商品説明</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">料金(¥)</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($exhibited_products as $p)
                            <tr>
                                <td class="px-4 py-3 text-sm">{{ $p->id }}</td>
                                <td class="px-4 py-3 text-sm">{{ $p->product_name }}</td>
                                <td class="px-4 py-3 text-sm">{{ $p->description }}</td>
                                <td class="px-4 py-3 text-sm">{{ number_format($p->price) }}</td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('exhibited.show', $p->id) }}" class="px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700">詳細</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-4 text-gray-500">出品商品はありません。</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- 購入した商品 --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">&lt;購入した商品&gt;</h3>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">商品名</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">商品説明</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">料金(¥)</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">個数</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($purchased_sales as $sale)
                            <tr>
                                <td class="px-4 py-3 text-sm">{{ $sale->product->product_name }}</td>
                                <td class="px-4 py-3 text-sm">{{ $sale->product->description }}</td>
                                <td class="px-4 py-3 text-sm">{{ number_format($sale->product->price) }}</td>
                                <td class="px-4 py-3 text-sm">{{ $sale->quantity }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-4 text-gray-500">購入した商品はありません。</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
