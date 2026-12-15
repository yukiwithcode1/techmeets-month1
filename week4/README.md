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

---

# 実践課題:記事投稿システム

## 概要
PHP と MySQL で作った、ブログのような記事投稿システムです。記事を「作る・見る・直す・消す」ことができます。

## 使用技術
- PHP(画面とデータベースをつなぐ)
- MySQL(記事を保存する)
- Docker(MySQL と phpMyAdmin を動かす)
- HTML / CSS(画面と見た目)

## 機能
- 記事一覧の表示(新しい順)
- 記事の投稿(タイトル・本文・書いた人)
- 記事の編集
- 記事の削除(確認つき)

## フォルダ構成
- `article_system/db.php` : データベースにつなぐ
- `article_system/index.php` : 記事一覧
- `article_system/create.php` : 記事の投稿
- `article_system/edit.php` : 記事の編集
- `article_system/delete.php` : 記事の削除
- `article_system/style.css` : 見た目

## 動かし方
1. `docker compose up -d` でデータベースを起動する
2. phpMyAdmin(http://localhost:8080)で `posts` テーブルを作る
3. `cd article_system && php -S localhost:3001` を実行する
4. ブラウザで http://localhost:3001/index.php を開く

## 安全のための工夫
- すべての SQL に、プリペアドステートメント(空欄つきの注文用紙)を使い、SQLインジェクションを防いだ
- 画面に出す文字は `htmlspecialchars()` で、ただの文字にした(`<b>` と入力しても、太字にならず、そのまま出ることを確認した)

## 学んだこと
- 記事の番号(ID)は自動で付き、消した番号は再利用されない
- 入力された文字は、そのまま信用せず、安全に扱う
- ユーザー管理システムと同じ作り方で、別のテーマの CRUD も作れる
