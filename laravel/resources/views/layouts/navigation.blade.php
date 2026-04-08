<nav class="layout-header ec-header bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="ec-header__inner">
            {{-- 左: サイト名のみ --}}
            <a href="{{ route('products.index') }}" class="ec-header__brand">Cytech EC</a>

            {{-- 右: Home / マイページ / ログインユーザー: 名前 / ログアウト --}}
            <div class="ec-header__nav">
                <a href="{{ route('products.index') }}" class="ec-header__link">Home</a>
                @auth
                    <a href="{{ route('mypage.index') }}" class="ec-header__link">マイページ</a>
                    <span class="ec-header__user-label">ログインユーザー: {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="ec-header__logout">ログアウト</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="ec-header__link">Login</a>
                    <a href="{{ route('register') }}" class="ec-header__link">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
