# 実装順序の目安



---

## Phase 1: 基盤

1. **Migration**
   - `companies` → `users`（既存 users に name_kanji, name_kana, company_id を追加する migration も検討）
   - `products`, `sales`, `likes`
   - 論理名・型・NULL・PK/FK は `docs/SPECIFICATION_SUMMARY.md` のテーブル定義に準拠

2. **Model**
   - Company, Product, Sale, Like（User は既存を拡張）
   - リレーション: hasMany / belongsTo を定義
   - クエリは Model にメソッドとして記載し、Controller から呼び出す

3. **Seeder**
   - CompaniesTableSeeder で会社データを INSERT（仕様通り phpMyAdmin でも可）
   - 必要なら UsersSeeder, ProductsSeeder

4. **認証**
   - ログイン画面はデフォルトのまま
   - 新規登録: 名前(漢字)(カナ) 追加、company_id は後から phpMyAdmin で UPDATE する運用

---

## Phase 2: 共通レイアウト

5. **レイアウト Blade**
   - 共通レイアウト（ヘッダー・フッター）
   - ヘッダー: Cytech EC, Home, マイページ, ログインユーザー名, ログアウト
   - フッター: お問い合わせ, Home, マイページ
   - 未ログイン時は Login / Register リンクなどに切り替え

6. **CSS / JS 外部ファイル**
   - 規約通り Views に直書きせず、`public/css/`, `public/js/` または Vite で管理
   - BEM・ID はローワーキャメル

---

## Phase 3: 商品まわり（一覧・詳細・購入）

7. **商品一覧**
   - ログインユーザ以外の商品のみ、商品番号昇順
   - 検索フォーム（商品名・最低価格・最高価格）→ 非同期で自画面に結果表示
   - ルート名例: `products.index` など規約に合わせる

8. **商品詳細**
   - 表示項目、お気に入り（likes の登録/削除・色トグル）
   - カートに追加 → 購入画面へ

9. **購入画面**
   - 個数入力、残り 0 のときは購入不可
   - 確認モーダル → sales 登録・products.stock 減算 → 商品一覧へ
   - 必要に応じて購入 API（Postman 用）を実装

---

## Phase 4: マイページ・出品・アカウント

10. **マイページ**
    - ユーザ情報、出品商品（商品番号昇順）、購入した商品（sales.created_at 昇順）
    - アカウント編集・新規登録・詳細ボタンの遷移

11. **商品新規登録**
    - フォーム・バリデーション・画像アップロード・登録後マイページへ

12. **出品商品詳細**
    - 表示、編集ボタン、削除（確認ダイアログ後）→ マイページ

13. **商品編集**
    - 初期値表示、更新後は出品商品詳細へ

14. **アカウント編集**
    - 初期値表示、更新後はマイページへ

---

## Phase 5: その他

15. **お問い合わせ**
    - フォーム、送信処理（メール等）、送信後は商品一覧へ

16. **ルート・認可の見直し**
    - ログイン必須・ゲスト制限、ルート名の統一

17. **購入 API と Postman**
    - STEP8-05 に従い API 化し、Postman で動作確認

---

## 参照

- 詳細仕様: `docs/SPECIFICATION_SUMMARY.md`
- コーディング規約: 仕様書「コーディング規約」および上記まとめの「1. コーディング規約」
