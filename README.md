# greece リポジトリ

## 1. テクニカル

- 言語：PHP 8.3.37
- フレームワーク：Laravel 12
- WEBサーバ：Apache 2.4.x

## 2. 前提
Git と Docker Desktop を用意し、Docker Desktop を起動します。

## 3. 環境構築方法

### 3.1. リポジトリのクローン
任意のディレクトリでクローンします。

```sh
git clone git@github.com-personal:dennie-tokyo/greece.git
```

### 3.2. envファイルの作成
`greece` ディレクトリ内で行います。

```sh
cd greece
cp src/.env.example src/.env
```

### 3.3. APP_KEYの設定
作成した `src/.env` ファイルにローカル環境用 `APP_KEY` の値を設定します。<br>
`APP_KEY`キーの値は下記を参照して下さい。

```sh
/Volumes/HDPH-UT/02_local/01_self_work/03_dennie_labo/03_dennie_trip/10_norway/00_others/app_key.txt
```

### 3.4. コンテナのビルド・起動

```sh
docker compose up -d --build
```

### 3.5. アクセス

```sh
http://localhost:8080
```

## 4. ディレクトリ説明

```text
greece/
├── docker/              # Apacheの設定とコンテナ起動スクリプト
├── src/                 # Laravelアプリケーション本体. コンテナにマウントされる
├── Dockerfile           # PHP・Apacheのコンテナイメージ定義
├── compose.yaml         # ポート・環境変数・ボリュームなどのDocker設定
└── README.md            # ローカル環境の説明
```

## 5. リリース

### 5.1. デプロイ準備
ローカルPCで行います。

#### 5.1.1. リリース用リポジトリのクローン
任意のディレクトリでクローンします。

```sh
git clone git@github.com-personal:dennie-tokyo/greece.git greece-release-work
```

#### 5.1.2. 本番用 .env
以下は先ほどクローンした `greece-release-work` ディレクトリで実行します。

##### 5.1.2.1. .env の準備
```sh
cd greece-release-work
cp src/.env.production src/.env
```

##### 5.1.2.2. APP_KEYの設定
作成した `src/.env` ファイルに既存の本番用 `APP_KEY` の値を設定します。
`APP_KEY`キーの値は下記を参照して下さい。

```sh
/Volumes/HDPH-UT/02_local/01_self_work/03_dennie_labo/03_dennie_trip/11_greece/00_others/app_key.txt
```

##### 5.1.2.3. パーミッションの設定
```sh
chmod 600 src/.env
```

#### 5.1.3. Laravelインストール
本番のPHPのバージョンに合わせたDocker環境で、依存パッケージ (`src/vendor`) とパッケージ検出結果を作成します。<br>
Docker Desktopを起動し、以下を実行します。

```sh
docker build --build-arg PHP_VERSION=8.3.37 -t greece-release-builder .
mkdir -p src/storage/framework/cache/data src/storage/framework/sessions src/storage/framework/views src/storage/logs src/bootstrap/cache
```

```sh
docker run --rm \
  --mount "type=bind,source=$(pwd)/src,target=/var/www/html" \
  greece-release-builder \
  composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
```

```sh
docker run --rm \
  --mount "type=bind,source=$(pwd)/src,target=/var/www/html" \
  greece-release-builder \
  composer check-platform-reqs --no-dev
```

#### 5.1.4. リリース資材の圧縮
本番用の `.env` と `vendor` を含めて、ローカルPCでリリース資材を圧縮します。

```sh
COPYFILE_DISABLE=1 tar --no-xattrs \
  --exclude='./.env.example' \
  --exclude='./.env.production' \
  --exclude='./node_modules' \
  --exclude='./storage/logs/?*' \
  --exclude='./storage/framework/cache/data/?*' \
  --exclude='./storage/framework/sessions/?*' \
  --exclude='./storage/framework/views/?*' \
  --exclude='./.DS_Store' \
  -czf greece-release.tar.gz -C src .
```

#### 5.1.5. パーミッションの設定
```sh
chmod 600 greece-release.tar.gz
```

### 5.2. リリース資材の転送
FTPでリリース資材(greece-release.tar.gz)をサーバへ転送します。<br>
FTPは公開ディレクトリにしか転送出来ません。

・公開ディレクトリ
```sh
dennie.tokyo/public_html
```

### 5.3. デプロイ
SSHでサーバーにログインし以下を行います。

#### 5.3.1. 非公開ディレクトリ生成
デプロイ(非公開)ディレクトリを作成します。

```sh
cd dennie.tokyo
mkdir -p greece_deploy
chmod 700 greece_deploy
```

#### 5.3.2. リリース資材の展開
リリース資材を展開します。

```sh
mv public_html/greece-release.tar.gz greece_deploy
cd greece_deploy
mkdir greece_release
tar -xzf greece-release.tar.gz -C greece_release
cd greece_release
test -s .env && test -f vendor/autoload.php
```

#### 5.3.3. バックアップ
既存の公開ディレクトリをバックアップします。<br>
切り替え中は短時間アクセスできなくなります。

```sh
cd ..
release_stamp=$(date +%Y%m%d-%H%M%S)
backup_dir="greece_bk_${release_stamp}"
test ! -e "$backup_dir" && mv ../public_html/greece "$backup_dir"
```

### 5.4. リリース

#### 5.4.1. 公開

```sh
mv greece_release ../public_html/greece
```

### 5.5. 表示確認

- `https://dennie.tokyo/greece/` からアテネ、メテオラ、サントリーニ、ロドスの各詳細ページに移動し、画像とリンクを確認します。
- スマートフォン表示と、ブラウザのコンソール・サーバーログにエラーがないことを確認します。
- `.env` やソース等へのHTTPアクセスが403または404になることを確認します。

### 5.6. (問題があった場合)リリースの切り戻し
リリースの切り戻しには、`backup_dir` を使用します。

#### 5.6.1. バックアップディレクトリの確認
サーバに再ログインした場合は、実際のバックアップ名を確認して `backup_dir` に設定してください。

```sh
# dennie.tokyo/greece_deploy にいることを確認します。
pwd
test -d "$backup_dir"
```

#### 5.6.2. 切り戻し
バックアップが存在することを確認してから実行します。

```sh
failed_dir="greece_failed_$(date +%Y%m%d-%H%M%S)"
test ! -e "$failed_dir" && mv ../public_html/greece "$failed_dir"
mv "$backup_dir" ../public_html/greece
```

### 5.7. 不要なリリース資材を削除
- ローカルのリリース作業ディレクトリ `greece-release-work`
- サーバのリリース作業ディレクトリ `dennie.tokyo/greece_deploy`

## 6. その他

### 6.1. docker操作

```sh
# 起動・停止（データは保持）
docker compose up -d
docker compose stop
# ログ・状態確認
docker compose logs --tail=100 web
docker compose ps
# テスト・ルート確認
docker compose exec web php artisan test
docker compose exec web php artisan route:list
```

### 6.2. 8080ポートが使用されている場合の起動方法
8080が使用中の場合は `GREECE_PORT=8081 docker compose up -d` で変更できます。
次回以降も同じ環境変数を指定してください。
