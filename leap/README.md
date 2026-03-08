# LEAP WordPress テーマ

## 必要環境
- Custom Post Type UI（投稿タイプ `works`、タクソノミーに「カテゴリー」を紐付け）
- Advanced Custom Fields（ACF）

## カテゴリー（表示順・表示名そのまま）
制作事例で使用する投稿カテゴリー名：
- チラシ・ポスター
- 広告・POP
- WEB制作
- パッケージ
- パンフレット
- ロゴ・名刺
- グッズ
- イラスト
- SNSバナー

## ACF フィールド（works 投稿タイプ）
- `client_name` … クライアント名（テキスト）
- `work_type` … 制作種別（テキスト）

## 画像アセット
次の画像は `html/assets/img/` にないため、デザインから取得し `theme/assets/img/` に配置してください。
- contact@2x.png
- sp-link1@2x.png
- sp-link2@2x.png
- sticky@2x.png
- hero@2x.png

動画：`AdobeStock_1692567409_Video_HD_Preview.mov` を同フォルダに配置するとヒーローで再生されます。

## 固定ページ
- 会社概要：スラッグ `company`、テンプレート「Company」を指定
- プライバシーポリシー：スラッグ `privacy` など、テンプレート「Privacy」を指定（設定 > プライバシーで「プライバシーポリシーページ」に指定しても可）

## 制作事例アーカイブ
URL は CPT UI の「投稿タイプスラッグ」に依存します（例: `/works/`）。テンプレートは `archive-works.php` を使用します。
