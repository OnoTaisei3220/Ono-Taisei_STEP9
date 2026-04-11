<x-app-layout>
    {{-- 仕様 5-5: タイトルは左上、検索バーは右上寄せ。表は横線のみ。 --}}
    <div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="ec-product-list__head">
                    <h1 class="ec-product-list__title">商品一覧</h1>
                    <form id="product-search-form" method="GET" action="{{ route('products.index') }}"
                          class="ec-product-list__search product-list__search"
                          data-search-url="{{ route('products.search') }}"
                          data-list-url="{{ url('/products') }}">
                        <div>
                            <label for="productName" class="sr-only">商品名を入力</label>
                            <input type="text" id="productName" name="product_name" value="{{ request('product_name') }}"
                                   placeholder="商品名を入力"
                                   class="ec-product-list__search-input w-48 sm:w-56">
                        </div>
                        <div>
                            <label for="minPrice" class="sr-only">最低価格</label>
                            <input type="number" id="minPrice" name="min_price" value="{{ request('min_price') }}"
                                   placeholder="最低価格"
                                   class="ec-product-list__search-input w-24">
                        </div>
                        <span class="ec-product-list__search-tilde" aria-hidden="true">~</span>
                        <div>
                            <label for="maxPrice" class="sr-only">最高価格</label>
                            <input type="number" id="maxPrice" name="max_price" value="{{ request('max_price') }}"
                                   placeholder="最高価格"
                                   class="ec-product-list__search-input w-24">
                        </div>
                        <button type="submit" class="ec-product-list__search-btn">検索</button>
                    </form>
                </div>

                <table class="ec-table product-list__table">
                    <thead>
                        <tr>
                            <th>商品番号</th>
                            <th>商品名</th>
                            <th>商品説明</th>
                            <th>画像</th>
                            <th>料金(¥)</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="product-list-tbody">
                        @forelse($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->product_name }}</td>
                                <td>{{ $product->description }}</td>
                                <td>
                                    @if($product->img_path)
                                        <img src="{{ asset('storage/' . $product->img_path) }}" alt="" class="h-12 w-12 object-cover rounded" onerror="this.style.display='none'">
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>
                                <td>{{ number_format($product->price) }}</td>
                                <td class="text-right">
                                    <a href="{{ route('products.show', $product->id) }}" class="ec-table__detail-btn">詳細</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-gray-500 py-8">商品がありません。</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
