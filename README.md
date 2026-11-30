# Syncro

チームのタスク管理をわかりやすく可視化するためのランディングページです。
WordPress テーマとして実装されており、プロジェクト管理、カレンダー、リソース管理、料金プラン、FAQ などを紹介します。

## 主な機能

- チーム内の課題や Syncro の提供価値を紹介
- プロジェクト管理、カレンダー、リソース可視化、直感的な UI の機能紹介
- アプリ操作イメージの動画セクション
- Free / Pro / Business の料金プラン一覧
- クリックで開閉できる FAQ アコーディオン
- レスポンシブ対応のヘッダードロワーメニュー

## 技術構成

- WordPress
- PHP
- HTML / CSS
- JavaScript / jQuery
- Sass（Dart Sass）
- Gulp
- PostCSS / Autoprefixer
- gulp-merge-media-queries

## 必要環境

- WordPress
- Node.js
- npm
- ローカルまたはリモートの WordPress 環境

## セットアップ

### 1. テーマとして配置

このフォルダを WordPress のテーマディレクトリへ配置し、テーマ名を開発環境に合わせて変更します。

```text
wp-content/themes/syncro/
```

WordPress 管理画面の「外観」→「テーマ」から **Syncro** を有効化します。

フロントページとして表示する場合は、管理画面の「設定」→「表示設定」で固定ページをフロントページに設定し、このテーマの `front-page.php` が使用されるようにします。

### 2. フロントエンドの依存関係をインストール

リポジトリのルートで実行します。

```bash
npm install
```

### 3. Sass をビルド

`src/assets/sass/style.scss` を編集してビルドする場合は、次のコマンドを実行します。

```bash
npm run build
```

ビルドされた CSS は `public/assets/css/style.css` に出力されます。

### 4. 開発時の Sass 自動ビルド

Sass ファイルの変更を監視するには、次を実行します。

```bash
npm run dev
```

終了するにはターミナルで `Ctrl + C` を押します。

## ビルド処理

Gulp は以下の処理を行います。

1. `src/assets/sass/style.scss` を Sass としてコンパイル
2. Autoprefixer を適用
3. CSS プロパティを並び替え
4. メディアクエリを統合
5. `public/assets/css/style.css` を生成

## 主なディレクトリ構成

```text
.
├── front-page.php                 # フロントページのテンプレート
├── header.php                     # ヘッダー
├── footer.php                     # フッター
├── functions.php                  # スタイル・スクリプトの読み込み
├── style.css                      # WordPress テーマ情報
├── gulpfile.js                    # Gulp のビルド設定
├── package.json                   # npm スクリプトと依存関係
├── public/
│   └── assets/
│       ├── css/style.css          # ビルド済み CSS
│       ├── img/                   # 画像・アイコン
│       └── video/                 # 機能紹介用動画
└── src/
    ├── assets/
    │   └── sass/
    │       ├── style.scss         # Sass エントリーポイント
    │       ├── foundation/        # リセット・変数・mixin
    │       ├── layout/            # ヘッダー・フッター・inner
    │       └── object/            # コンポーネント・プロジェクト・ユーティリティ
    └── js/script.js               # ドロワー・動画・FAQ の処理
```

## 開発時のポイント

- スタイルは `src/assets/sass/` を編集し、`public/assets/css/style.css` を直接編集しないでください。
- Gulp の開発サーバーやブラウザリロード機能は含まれていないため、Sass の監視と WordPress のローカル表示を別途用意してください。
- 動画ファイルは `public/assets/video/` に配置されています。
- ボタンやヘッダー内のリンクには、現在 `#` またはページ内アンカーが設定されています。

## ライセンス

このリポジトリにはライセンス情報が明示されていません。公開・再配布する場合は、プロジェクトオーナー([rinku214](https://github.com/rinku214))へライセンスを確認してください。
