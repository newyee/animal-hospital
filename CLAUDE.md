# CLAUDE.md

このファイルは、このリポジトリで作業する Claude Code (claude.ai/code) 向けのガイドです。

## プロジェクト概要

Laravel 12 (PHP 8.4) の SPA バックエンドと、Vue 3 + TypeScript のフロントエンド（Vite でビルド）の構成。Laravel は API を提供し、`/api` 以外のすべてのルートを単一の Blade ビューに渡して Vue SPA を起動する（`resources/views/app.blade.php` → `resources/ts/app.ts`）。認証は `api` ガード経由のステートレス JWT（`php-open-source-saver/jwt-auth`）で、Sanctum やセッション Cookie は使わない。

## 開発環境

Docker で動かす（PHP 8.4-fpm-alpine、nginx、PostgreSQL 15、Redis、Mailhog）。初回セットアップの詳細は `docs/readme.md` を参照。普段の起動:

```
cd docker/dev
docker compose up -d --build
docker compose exec app bash
```

以下のコマンド（composer、artisan、php-cs-fixer、npm/yarn）はすべて `app` コンテナ内で実行する。ホスト（Windows）には PHP も Node も入っていない。Claude が実行するときは対話シェルに入らず、`docker compose -f docker/dev/docker-compose.yml exec app <コマンド>` の形で 1 回ずつ実行する（例: `... exec app php artisan test`）。コンテナが起動していなければ先に `up -d` で起動する。

## よく使うコマンド

バックエンド (PHP):
```
composer install
php artisan migrate
php artisan test                       # 全テスト実行（phpunit.xml: Unit + Feature スイート、sqlite :memory:）
php artisan test --filter=TestName     # 単一テストの実行
vendor/bin/phpunit tests/Feature/...   # 直接実行する場合（上と同等）
```

コードスタイル — php-cs-fixer はアプリ本体とは別の独立した composer プロジェクトとして `tools/php-cs-fixer` 配下にある（アプリの `vendor/` ではなく専用の `vendor/` を持つ）。インストールと実行はそこから行う:
```
composer install --working-dir=tools/php-cs-fixer
./tools/php-cs-fixer/vendor/bin/php-cs-fixer fix --config=.php-cs-fixer.dist.php --diff
```
CI は PR ごとにこの fixer を dry-run/diff モードで実行し、修正を PR ブランチに自動コミットする（`.github/workflows/ci.yml`）。fixer で直せるスタイル違反を手で直さないこと。

フロントエンド (TypeScript/Vue)、リポジトリ直下で実行:
```
yarn            # または npm install
yarn dev         # vite 開発サーバー :3001（app コンテナ経由でプロキシ）
yarn build       # vite ビルド
yarn lint        # resources/ts に eslint --fix（vue3-recommended + typescript + prettier）
yarn format      # resources/ts に prettier --write
```
JS/Vue のテストランナーは設定されていない。存在する前提で進めないこと。

## テストの規約


Feature テストは `tests/Feature/Api/<Domain>/` 配下に置く（例: `tests/Feature/Api/Reservation/`）。sqlite `:memory:`（`phpunit.xml` で設定）で動くため `RefreshDatabase` が必要。認証は `$this->actingAs($user, 'api')` で行う — JWT ガードは標準の Guard コントラクトを実装しているので、トークンを発行する必要はない。`tests/TestCase.php` がグローバルに `withoutVite()` を呼んでいるため、テストにビルド済みマニフェストは不要。

## バックエンドのアーキテクチャ

- ルーティングの分担: `routes/api.php` に実際の API エンドポイントを置く（`/api` プレフィックス、`RouteServiceProvider` 参照）。`routes/web.php` はキャッチオール（`api` で始まるパスを除く `{any}`）で、常に `FrontendController@app` 経由で SPA のシェルを返す。
- `app/Http/Controllers/Api/**` 配下のコントローラーは 1 関心事 1 アクション（例: `Auth/LoginController`、`Auth/LogoutController`、`Auth/MeController`）で、リソースコントローラーではなく `handle()` メソッドを 1 つだけ持つ。新しい API エンドポイントもこのパターンに従い、コントローラーと合わせて `Requests/Api/**` のフォームリクエストと `Resources/**` の API リソースを追加する。
- `api` ガードは `jwt` ドライバーを使う（`config/auth.php`、設定は `config/jwt.php`）。ログインで Bearer トークンを発行し（`AuthorisationResource`）、フロントエンドはそれを `localStorage` に保存して axios インターセプター（後述）で付与する。API に CSRF/Cookie セッションはない。
- 全体で `declare(strict_types=1)` と PSR-4（`App\` → `app/`）を使う。php-cs-fixer が strict types、import の並び順、いくつかの risky ルール（`@PhpCsFixer:risky`）を強制するので、ファイルを追加するときは既存のスタイルに合わせる。
- `api/{version}` プレフィックスのため、`{version}` は常に**最初の**ルートパラメータになる。Laravel はスカラーのルートパラメータをコントローラーメソッドに位置順で注入するので、`handle(Request $request, string $id)` のようなシグネチャだと id ではなく `'v1'` が入る。後続のパラメータは名前で取得すること（`$request->route('id')`、`Api/Reservation/DeleteController` 参照）。

### 予約ドメイン

業務ルール（何ができて何ができないか）は `docs/spec.md` にまとめてある。仕様に関わる変更をする前に読み、「未決定事項」に該当するものは推測で決めずにユーザーに確認すること。

- 予約可能な時間枠は `app/Enums/TimeSlot.php`（文字列 backed enum、例: `'09:00'`）で一元定義された固定セット。`reservations.time_slot` は `string(5)` でこの enum にキャストされ、`reservations` には `(reserved_date, time_slot)` のユニーク制約があるため、1 つの枠は 1 回しか予約できない。
- `/api/v1/reservations` 配下のエンドポイント（すべて `auth:api` グループ内）は 1 アクションパターンに従う: `IndexController`（自分の予約一覧）、`StoreController`、`DeleteController`、`AvailabilityController`（`?date=Y-m-d` → 各枠と `available` フラグ）。
- 所有者チェックは Policy ではなく、クエリをユーザーでスコープすることで行う（`$request->user()->reservations()->findOrFail(...)`）。そのため所有者以外には 403 ではなく 404 が返る。
- `StoreController` は `UniqueConstraintViolationException` を捕捉し、`FailedValidationTrait` と同じ 400 `{"errors": {...}}` 形式で返す。これにより、バリデーションエラーと同時予約の競合負けの両方をフロントエンドの同じエラーマッピングで扱える。

## フロントエンドのアーキテクチャ

フロントエンドは pages/components のフラットな分割ではなく、feature 単位の構成になっている:

- `resources/ts/pages/*.vue` はルート単位の薄いシェル。対応する feature のコンポーネントを 1 つ import して描画するだけで、それ以外は何もしない（例: `pages/Home.vue` は `features/home` の `Home` を描画）。
- `resources/ts/features/<feature>/` に feature ごとの実装を置く: 実際の UI は `views/*.vue`、feature 内の定数（ページタイトルなど）は `config/index.ts`、公開する view を再エクスポートする `index.ts` バレル（`export { default as X } from './views/X.vue'`）。ページを追加するときは、実体のコンポーネントを feature フォルダに置き、`pages/` のファイルは再エクスポート用のシェルにとどめる。
- `resources/ts/components/` には feature をまたいで共有する UI を置く。同様に `<Group>/components/*.vue` + `<Group>/index.ts` バレルの構成（例: `Form`、`Layout`）。
- ルーティング（`resources/ts/router/index.ts`）は route の `meta` でレイアウト選択と認証制御を行う: `meta.layout` でレイアウトコンポーネント（`Auth`、`Dashboard`、デフォルト）を選び、`meta.requiresAuth` はグローバルの `beforeEach` ガードで `useAuth().isLoggedIn()` を呼んで判定する。`requiresAuth` を明示していないルートはどちらにも制御されない。
- `resources/ts/hooks/<useX>.ts` は共有のデータモジュール（`useAuth`、`useReservation`）で、すべて同じ作り方をしている。追加するときは後述の `useAuth` に倣うこと。
- `resources/ts/hooks/useAuth.ts` は認証/セッションを扱う唯一のモジュール。`@vueuse/core` の `createGlobalState` で作られており、すべての利用側が 1 つのリアクティブなシングルトンを共有する（Pinia/Vuex は使わない）。`@vueuse/integrations` の `useAxios` をラップし、現在の `user` はメモリ上で保持し、`localStorage` には JWT だけを `TOKEN_STORE_NAME` のキーで保存する。
- `resources/ts/libs/axios.ts` が唯一の axios インスタンス（`baseURL: /api/v1`）で、リクエストインターセプターが `localStorage` から `Authorization: Bearer <token>` を付与する。API を呼ぶときは素の `axios` ではなく必ずこのインスタンスを import すること。
- パスエイリアス `@/*` → `resources/ts/*`（`vite.config.ts` と `tsconfig.json` の両方で設定）。
- スタイリング: Tailwind + daisyUI（`tailwind.config.js`、`resources/css`、`resources/ts/index.css`）。

## コードスタイルの注意点

- フロントエンド: セミコロンなし、シングルクォート（`.prettierrc`）。ESLint は `vue3-recommended` + `@vue/typescript/recommended` + prettier を継承し、`vue/multi-word-component-names` は無効（`Home.vue`、`Login.vue` のような単語 1 つのコンポーネント名を使う前提）。
- バックエンド: php-cs-fixer の設定（`.php-cs-fixer.dist.php`）は `app/`、`config/`、`database/factories`、`database/seeders`、`routes/`、`tests/` のみを対象とする。それ以外のディレクトリのファイルは fixer と CI のチェック対象外。
