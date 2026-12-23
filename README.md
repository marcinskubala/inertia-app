# Inertia App

[![CI](https://github.com/maskulabs/inertia-app/actions/workflows/ci.yml/badge.svg?branch=master)](https://github.com/maskulabs/inertia-app/actions/workflows/ci.yml)

Web application based on Yii 3 and Inertia.js.

<p>
    <img src="screenshot.png" alt="Application screenshot">
</p>

## About

This repository contains an application built on top of the
[`yiisoft/app`](https://github.com/yiisoft/app) template.

It includes project-specific modifications and configuration for a web application using:

- PHP 8.5
- Yii 3
- Inertia.js
- Vue 3
- Vite

## Requirements

- PHP 8.5
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) with npm

## Installation

### Local installation

Create a project and install dependencies:
```shell
composer create-project maskulabs/inertia-app myproject --stability=dev
cd myproject
npm install
```
> [!NOTE]
> Ensure that Composer is executed with the same PHP version that will be used to run the application.

Copy the example environment file and adjust as needed:

```shell
cp .env.example .env
```

To run the app:
```shell
composer serve
```

This starts both Vite and the PHP development server. Open the application at the URL
printed in the console, usually `http://localhost:8080`.

> [!TIP]
> Keep the local `.env` file out of version control. In production, configure
> environment variables through your server or container.

### Installation with Docker

> [!WARNING]
> Docker Compose version 2.24 or newer is required.

Clone the repository and install dependencies:
```shell
make composer update
```
Start the development environment:
```shell
make up
```

To open the running app in your default browser:

```shell
make open
```

To stop the app:

```shell
make down
```
The application will be available at:
```text
http://localhost
```
To see all available commands:
```shell
make help
```

## Server-side rendering (SSR)

SSR is disabled by default. To enable it, set `gateway.enabled` to `true` in the
`maskulabs/inertia-yii` configuration in `config/web/params.php`.

### Development

The Inertia Vite plugin handles SSR through the running Vite development server.
With `APP_ENV=dev`, the gateway uses development mode automatically.

- Local installation: use `http://localhost:5173` as the gateway URL.
- Docker: use `http://vite:5173` as the gateway URL, since PHP and Vite run in
  separate containers.

No separate SSR server is required in development.

### Production

With `APP_ENV=prod`, the application uses the compiled SPA assets and the gateway
switches to the standalone SSR endpoint. The production PHP Docker image builds
the SPA assets automatically but does not run an SSR server.

To enable production SSR, install the npm dependencies and build both bundles in
the environment where the Node.js SSR server will run. Use the same application
revision and dependency versions as the deployed SPA:

```shell
npm install
npm run build
node assets/build/ssr/app.js
```

Keep the SSR server running alongside the PHP application and configure the
gateway URL to reach it, for example `http://localhost:13714` if both processes
run on the same host without separate network namespaces, or
`http://ssr:13714` if the SSR server runs as a separate Docker service named
`ssr`. The SSR port should not be exposed publicly.

The gateway's `devMode` controls the SSR endpoint independently of Vite's asset
loading mode. If the SSR server is unavailable or rendering fails, the
application falls back to client-side rendering by default. For troubleshooting, set
`gateway.throwOnError` to `true` temporarily to surface rendering errors.

## HTTP error pages

The application renders 404 responses as the Inertia `error` component in all
environments. In production, the same component also handles 403, 500 and 503
responses. Yii's standard diagnostic error responses remain available during
development.

Configure the component and the handled HTTP statuses in
`config/web/di/inertia.php`. API responses and errors outside the Inertia page
middleware continue to use normal Yii error handling.

## Useful make commands

### Development
```shell
make build
make up
make down
make stop
make clear
make shell
```
### Tools
```shell
make yii <command>
make composer <command>
make rector
make cs-fix
make npm <command>
```
### Tests and analysis
```shell
make test
make test-coverage
make codecept <command>
make psalm
make composer-dependency-analyser
```
### Production
```shell
make prod-build
make prod-push
make prod-deploy
```
## Directory structure
```text
assets/                 Asset bundle source files.
config/                 Configuration files.
docker/                 Docker configuration.
frontend/               Frontend source files.
public/                 Publicly accessible files.
runtime/                Runtime-generated files.
src/                    Application source code.
    Console/            Console commands.
    Shared/             Code shared between web and console applications.
    Web/                Web-specific actions, middleware and layout.
    Environment.php     Environment configuration class.
tests/                  Codeception test suite.
    Console/            Console command tests.
    Functional/         Functional tests.
    Unit/               Unit tests.
    Web/                Web actions tests.
vendor/                 Composer dependencies.
Makefile                Development and deployment commands.
yii                     Console application entry point.
```
## Testing

The project uses [Codeception](https://codeception.com/) and PHPUnit-based tooling.

For local execution:
```shell
./vendor/bin/codecept build
APP_ENV=test ./yii serve > ./runtime/yii.log 2>&1 &
./vendor/bin/codecept run
```
Using Docker:
```shell
make codecept build
make test
```
## Static analysis

Static analysis is available via Psalm:
```shell
./vendor/bin/psalm
```
Or with Docker:
```shell
make psalm
```
## Attribution

This project is based on the
[`yiisoft/app`](https://github.com/yiisoft/app) application template by Yii Software.

## License

This repository is based on software originally distributed under the BSD License.

See [LICENSE.md](./LICENSE.md) for the full license text and terms applicable to the original code.

Unless stated otherwise, modifications contained in this repository are distributed under the same license.
