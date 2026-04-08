# 実装メモ（ONO-Taisei STEP9）

目標成果物仕様書に沿って Laravel プロジェクト内に実装した内容

## プロジェクト構成

- **Laravel 本体**: `laravel/`（Breeze Blade 認証済み）
- **仕様・手順**: `docs/SPECIFICATION_SUMMARY.md`, `docs/IMPLEMENTATION_ORDER.md`

## 実装済み機能

### Phase 1: 基盤
- **Migration**: companies, users（name_kanji, name_kana, company_id 追加）, products, sales, likes
- **Model**: Company, Product, Sale, Like、User 拡張（リレーション・fillable）
- **Seeder**: CompaniesTableSeeder（TNG, Cytech）
- **認証**: Breeze Blade。新規登録に「名前(漢字)」「名前(カナ)」を追加。ログイン後は商品一覧へリダイレクト。

### Phase 2: 共通レイアウト
- **ヘッダー**: Cytech EC, Home, マイページ（認証時）, ログインユーザー名, ログアウト
- **フッター**: お問い合わせ, Home, マイページ
- スタイルは Vite（resources/css/app.css）を利用。

### Phase 3: 商品まわり
- **商品一覧**: ログインユーザ以外の商品を商品番号昇順で表示。検索（商品名・最低価格・最高価格）は GET で自画面に表示。
- **商品詳細**: 表示、お気に入り（ハート）トグル、カートに追加→購入画面へ。
- **購入画面**: 個数入力。残り 0 のときは購入不可。購入で sales 登録・stock 減算。完了後は商品一覧へ。

### Phase 4: マイページ・出品・アカウント
- **マイページ**: ユーザ情報、出品商品（商品番号昇順）、購入した商品（sales.created_at 昇順）。アカウント編集・新規登録・出品詳細へのリンク。
- **商品新規登録**: 商品名・価格・説明・在庫数・画像。登録後マイページへ。
- **出品商品詳細**: 表示、編集、削除（確認ダイアログ後）→マイページ。
- **商品編集**: 初期値表示、更新後は出品商品詳細へ。
- **アカウント編集**: ユーザ名・Eメール・名前(漢字)・カナ。更新後マイページへ。

### Phase 5: その他
- **お問い合わせ**: 名前・メール・内容。送信後は商品一覧へ。
- **購入API**: `POST /api/purchase/{id}`。Body: `{"user_id": 1, "quantity": 2}`。Postman で動作確認可能。

## 起動方法

```bash
cd laravel
php artisan serve
```

ブラウザで `http://localhost:8000` を開く。トップは商品一覧（`/products`）にリダイレクトされます。

## データベース

- 初期状態は **SQLite**（`database/database.sqlite`）。PHP で `pdo_sqlite` を有効にしてください。
- MySQL 利用時は `.env` の `DB_*` を設定し、`php artisan migrate` を実行。
- ユーザ新規登録後、仕様通り `company_id` は phpMyAdmin 等で UPDATE して設定してください。商品登録時は未設定なら `company_id = 1` を使用しています。

## Postman で購入APIを試す場合

1. ユーザを 1 件作成（画面から新規登録）。
2. 商品を 1 件作成（ログイン→マイページ→新規登録）。
3. `POST http://localhost:8000/api/purchase/1`  
   Body (JSON): `{"user_id": 1, "quantity": 1}`  
   Header: `Accept: application/json`, `Content-Type: application/json`

## ルート名（規約: 小文字ドット区切り）

- 商品一覧: `products.index`
- 商品詳細: `products.show`
- 購入: `purchase.index`, `purchase.store`
- マイページ: `mypage.index`
- お問い合わせ: `contact.index`, `contact.send`
- 出品: `exhibited.show`, `exhibited.edit`, `exhibited.update`, `exhibited.destroy`
- アカウント編集: `account.edit`, `account.update`


