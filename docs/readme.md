## 📝 Docker環境構築手順

### [前提として]
- composerコマンドが利用できること
- Docker for Mac / Windows がインストールされていること

### 構築環境、使用技術
- PHP: 8.1-fpm-alpine
- Laravel: 9.x
- nginx: 1.22.1
- PostgreSQL: 15.1
- composer: 2.5.1
- Node.js: 18.4.0
- yarn: 1.22.19

### [プロジェクトを新規作成する場合]

### 1. Laravelプロジェクト作成

```
$ composer create-project laravel/laravel reservation-system
```

### 2. Dcokerの設定ファイルの作成

```
$ cd reservation-system
$ mkdir docker
$ cd docker
```
docker/devディレクトリをファイルごとdockerディレクトリに設置し、``.env``ファイルを作成する
```
$ cd dev
$ cp .env.example .env
```

### 3. Dockerコンテナの起動

``docker/dev``ディレクトリにて下記コマンドを実行する

```
$ docker-compose up -d --build
```
コンテナ起動後、http://localhost:8080 にアクセスしwelcomeページが表示されることを確認する

### 4. Laravelの初期設定
appコンテナに入り、``.env.example``から``.env``を生成する
```
[mac]$ docker compose exec app bash
[app] $ cp .env.example .env
```
``.env``ファイルを開きDB部分を下記の内容で設定する

```
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=animal_hospital
DB_USERNAME=postgres
DB_PASSWORD=secret
```
migrationを実行する
```
[app]$ php artisan migrate
```

### [プロジェクトをcloneして利用する場合]
```
[mac]$ git clone git@github.com:newyee/animal-hospital.git
[mac]$ cd animal-hospital/docker/dev
[mac]$ cp .env.example .env
[mac]$ docker compose up -d --build
[mac]$ docker compose exec app bash
[app] $ composer install
[app] $ cp .env.example .env
[app] $ vi .env (envファイルを開きDB設定を行う)
[app] $ php artisan key:generate (アプリケーションキーの生成)
[app] $ php artisan migrate
```
