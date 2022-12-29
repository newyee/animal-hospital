## 📝 Dockerでの環境構築
Laravelのプロジェクト作成後、Dockerコンテナを起動するまで

### [前提として]
- composerコマンドが利用できること
- Docker for Mac / Windows がインストールされていること

### 1. Laravelプロジェクト作成

```
$ composer create-project laravel/laravel reservation-system
```

### 2. Dcokerの設定ファイルの作成

```
$ cd reservation-system
$ mkdir -p docker/dev
$ cd docker/dev
```
docker/devディレクトリにdocker関連の設定ファイルを一式設置し、``.env``ファイルを作成する

```
$ cp .env.example .env
```

### 3. Dcokerコンテナの起動

``docker/dev``ディレクトリにて下記コマンドを実行する

```
$ docker-compose up -d --build
```
コンテナ起動後、http://localhost:8080 にアクセスしwelcomeページが表示されることを確認する
