## 📝 Docker環境構築手順
Laravelのプロジェクト作成後、Dockerコンテナを起動するまで

### [前提として]
- composerコマンドが利用できること
- Docker for Mac / Windows がインストールされていること

### 構築環境、使用技術
- PHP: 8.1-fpm-alpine
- Laravel: 9.x
- nginx: 1.22.1
- PostgreSQL: 15.1
- composer: 2.0

### 1. Laravelプロジェクト作成

```
$ composer create-project laravel/laravel reservation-system
```

### 2. Dcokerの設定ファイルの作成

```
$ cd reservation-system
$ mkdir -p docker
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
