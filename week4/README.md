# Week 4: データベース基礎(MySQL)

## 概要
PHP と MySQL をつなぎ、ユーザーの登録・一覧・編集・削除ができるユーザー管理システムを作りました。

## 使用技術
- PHP
- MySQL 8.0(Docker で起動)
- phpMyAdmin
- HTML / CSS

## 機能
- ユーザー一覧の表示
- 新規ユーザーの登録
- ユーザー情報の編集
- ユーザーの削除(確認メッセージつき)

## 動かし方
1. Docker Desktop を起動する
2. `week4` フォルダで `docker compose up -d` を実行する(MySQL と phpMyAdmin が起動する)
3. `user_management` フォルダで `php -S localhost:3000` を実行する
4. ブラウザで http://localhost:3000/index.php を開く

## 安全のための工夫
- SQL はすべてプリペアドステートメントで実行(SQLインジェクション対策)
- 画面に出す文字は htmlspecialchars() を通す(XSS対策)

## 学んだこと
- データベースは「表(テーブル)」でデータを整理する。主キーで1行を特定する
- SQL の CRUD: INSERT(作る)・SELECT(見る)・UPDATE(直す)・DELETE(消す)
- UPDATE と DELETE は WHERE を忘れると全員に影響する
- プリペアドステートメントで、入力を「ただの文字」として安全に扱える
