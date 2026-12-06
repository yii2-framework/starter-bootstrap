<!-- markdownlint-disable MD041 -->
<p align="center">
    <picture>
        <source media="(prefers-color-scheme: dark)" srcset="https://www.yiiframework.com/image/design/logo/yii3_full_for_dark.svg">
        <source media="(prefers-color-scheme: light)" srcset="https://www.yiiframework.com/image/design/logo/yii3_full_for_light.svg">
        <img src="https://www.yiiframework.com/image/design/logo/yii3_full_for_light.svg" alt="Yii Framework" width="80%">
    </picture>
    <h1 align="center">Starter Bootstrap</h1>
    <br>
</p>
<!-- markdownlint-enable MD041 -->

<p align="center">
    <a href="https://github.com/yii2-framework/starter-bootstrap/actions/workflows/build.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/yii2-framework/starter-bootstrap/build.yml?style=for-the-badge&label=PHPUnit&logo=github" alt="PHPUnit">
    </a>
    <a href="https://codecov.io/github/yii2-framework/starter-bootstrap" target="_blank">
        <img src="https://img.shields.io/codecov/c/github/yii2-framework/starter-bootstrap.svg?style=for-the-badge&logo=codecov&logoColor=white&label=Coverage" alt="Coverage">
    </a>
    <a href="https://dashboard.stryker-mutator.io/reports/github.com/yii2-framework/starter-bootstrap/main" target="_blank">
        <img src="https://img.shields.io/endpoint?style=for-the-badge&url=https%3A%2F%2Fbadge-api.stryker-mutator.io%2Fgithub.com%2Fyii2-framework%2Fstarter-bootstrap%2Fmain" alt="Mutation Testing">
    </a>
    <a href="https://github.com/yii2-framework/starter-bootstrap/actions/workflows/static.yml" target="_blank">
        <img src="https://img.shields.io/github/actions/workflow/status/yii2-framework/starter-bootstrap/static.yml?style=for-the-badge&label=PHPStan&logo=github" alt="PHPStan">
    </a>
</p>

<p align="center">
    <strong>A Yii 22.0 application with Bootstrap 6, ready for <code>composer create-project</code></strong><br>
    <em>SQLite by default, any PHP runtime, PHPUnit, PHPStan, ECS and GitHub Actions ready out of the box</em>
</p>

## Features

<picture>
    <source media="(min-width: 768px)" srcset="https://raw.githubusercontent.com/yii2-framework/starter-bootstrap/main/docs/svgs/features.svg">
    <img src="https://raw.githubusercontent.com/yii2-framework/starter-bootstrap/main/docs/svgs/features-mobile.svg" alt="Feature Overview" style="width: 100%;">
</picture>

## Quick start

### Installation

```bash
composer create-project yii2-framework/starter-bootstrap:^0.1@dev my-app
```

The project resolves the Yii 22.0 development branch through the stability flags in its `composer.json`. The
[installation guide](https://github.com/yii2-framework/starter-bootstrap/blob/main/docs/installation.md) lists the PHP
extensions the application needs.

### Basic usage

Create the SQLite database with the seeded administrator (`admin` / `admin`) and start PHP's built-in web server.

```bash
cd my-app
./yii migrate
./yii serve
```

The application answers at `http://localhost:8080`. To serve it from RoadRunner workers instead, follow
[`runtimes/roadrunner/README.md`](runtimes/roadrunner/README.md).

## Documentation

Practical guides for installing, configuring, serving and testing the application.

- 📚 [Installation Guide](https://github.com/yii2-framework/starter-bootstrap/blob/main/docs/installation.md)
- ⚙️ [Configuration Guide](https://github.com/yii2-framework/starter-bootstrap/blob/main/docs/configuration.md)
- 💡 [Runtimes Guide](https://github.com/yii2-framework/starter-bootstrap/blob/main/docs/runtimes.md)
- 🧪 [Testing Guide](https://github.com/yii2-framework/starter-bootstrap/blob/main/docs/testing.md)

## AI assistance

AI agents: read the [documentation index](https://yii2-framework.github.io/docs/llms.txt) and fetch the Markdown version
of a page by appending `index.md` to its URL. The
[AI agents guide](https://yii2-framework.github.io/docs/project/ai-agents/) covers skill installation, client setup and
verification.

- 🧭 [`yii2-framework` skill](https://yii2-framework.github.io/docs/guide/skills/yii2-framework/): Yii 22.0 application
  conventions.

`composer install` synchronizes the skills of the trusted packages listed in `skills.json` into `.agents/skills`, with a
link at `.claude/skills`.

The hosted documentation covers Yii 22.0. If it does not match the installed revision or is unavailable, use the
[repository guides](#documentation), the source PHPDoc and the [changelog](CHANGELOG.md).

## Package information

[![PHP](https://img.shields.io/badge/%3E%3D8.3-777BB4.svg?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/releases/8.3/en.php)
[![Yii 22.0.x](https://img.shields.io/badge/22.0.x-0073AA.svg?style=for-the-badge&logo=yii&logoColor=white)](https://github.com/yiisoft/yii2/tree/22.0)

## Project status

[![PHPStan Level Max](https://img.shields.io/badge/PHPStan-Level%20Max-4F5D95.svg?style=for-the-badge&logo=github&logoColor=white)](https://github.com/yii2-framework/starter-bootstrap/actions/workflows/static.yml)
[![Quality](https://img.shields.io/github/actions/workflow/status/yii2-framework/starter-bootstrap/quality.yml?style=for-the-badge&label=Quality&logo=github)](https://github.com/yii2-framework/starter-bootstrap/actions/workflows/quality.yml)

## Security

[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/yii2-framework/starter-bootstrap/badge?style=for-the-badge)](https://scorecard.dev/viewer/?uri=github.com/yii2-framework/starter-bootstrap)
[![Zizmor](https://img.shields.io/github/actions/workflow/status/yii2-framework/starter-bootstrap/security.yml?style=for-the-badge&label=Zizmor&logo=github)](https://github.com/yii2-framework/starter-bootstrap/actions/workflows/security.yml)

## Built with AI

[![Built with Claude Code](https://img.shields.io/badge/Built%20with-Claude%20Code-D97757.svg?style=for-the-badge&logo=claude&logoColor=white)](https://claude.com/claude-code)
[![Built with Codex](https://img.shields.io/badge/Built%20with-Codex-10A37F.svg?style=for-the-badge&logo=openaigym&logoColor=white)](https://openai.com/codex)
[![Reviewed by CodeRabbit](https://img.shields.io/badge/Reviewed%20by-CodeRabbit-FF570A.svg?style=for-the-badge&logo=coderabbit&logoColor=white)](https://www.coderabbit.ai)

## Our social networks

[![Follow on X](https://img.shields.io/badge/-Follow%20on%20X-1DA1F2.svg?style=for-the-badge&logo=x&logoColor=white&labelColor=000000)](https://x.com/Terabytesoftw)
[![Follow on Facebook](https://img.shields.io/badge/-Follow%20on%20Facebook-1877F2.svg?style=for-the-badge&logo=facebook&logoColor=white&labelColor=000000)](https://www.facebook.com/wilmer.arambula.9)
[![Join our Subreddit](https://img.shields.io/badge/-Join%20our%20Subreddit-FF4500.svg?style=for-the-badge&logo=reddit&logoColor=white&labelColor=000000)](https://www.reddit.com/r/Yii2/)
[![Join on Telegram](https://img.shields.io/badge/-Join%20on%20Telegram-26A5E4.svg?style=for-the-badge&logo=telegram&logoColor=white&labelColor=000000)](https://t.me/yii_framework_in_english)

## License

[![License](https://img.shields.io/badge/License-BSD--3--Clause-brightgreen.svg?style=for-the-badge&logo=opensourceinitiative&logoColor=white&labelColor=555555)](LICENSE)
