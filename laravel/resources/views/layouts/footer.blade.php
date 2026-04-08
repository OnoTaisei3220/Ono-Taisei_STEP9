<footer class="layout-footer ec-footer bg-white border-t border-gray-200 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('contact.index') }}" class="ec-footer__contact-btn">お問い合わせ</a>
        <div class="ec-footer__links">
            <a href="{{ route('products.index') }}" class="ec-footer__link">Home</a>
            @auth
                <a href="{{ route('mypage.index') }}" class="ec-footer__link">マイページ</a>
            @else
                <a href="{{ route('login') }}" class="ec-footer__link">マイページ</a>
            @endauth
        </div>
        <hr class="ec-footer__rule">
    </div>
</footer>
