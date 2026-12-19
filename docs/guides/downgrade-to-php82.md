<!-- markdownlint-disable MD013 -->
# Downgrade Code to make it PHP 8.2 compatible

> [!NOTE]
> This guide is valuable for Users that want to use or distribute CompatInfo on a platform with PHP 8.2 runtime support.

<!-- admonition separator -->

> [!IMPORTANT]
> It's not necessary for PHP 8.3 to 8.6 runtime/platform.

## Step 1. Install CompatInfo required dependencies

With dev tools (see `vendor-bin` folder), and by default [CaptainHook](https://github.com/captainhook-git/captainhook)
installed with git hooks :

```shell
composer update
```

If you don't want git hooks installed and CaptainHook, use instead :

```shell
composer update --no-scripts
```

## Step 2. Install CompatInfo DB 6.34 or greater

```shell
composer update bartlett/php-compatinfo-db --ignore-platform-req=php
```

> [!NOTE]
> At this step you have CompatInfo DB 6.34+ installed (but code is only PHP 8.3+ compatible)

## Step 3. Install Rector (embedded with CompatInfo)

```shell
composer bin rector update
```

## Step 4. Finally, downgrade CompatInfo DB source code to PHP 8.2

```shell
vendor/bin/rector --config vendor/bartlett/php-compatinfo-db/.config/rector-downgrade.php
```

You should see at end of Rector report:

```text
[OK] 19 files have been changed by Rector
```

> [!NOTE]
> - At this step you have CompatInfo 7.2 installed with all source code compatible with PHP 8.2 or greater.
> - Later, if you want to update CompatInfo DB to a new version, you must replay step 2 and step 4.

<!-- admonition separator -->

> [!TIP]
> If you want to play all operations in one command, use the following shell script :
>
> ```shell
> resources/downgrade-php-82.sh
> ```
