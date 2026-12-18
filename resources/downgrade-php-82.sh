#!/usr/bin/env bash

# Allow to reproduce procedure explained at
# @link https://github.com/llaville/php-compatinfo/issues/393#issuecomment-7844207975

rm -rf vendor/
rm composer.lock

# Install CompatInfo dependencies PHP 8.2 compatible
composer update --no-interaction

# Install Latest version available of CompatInfo DB (even if not PHP 8.2 compatible)
composer update bartlett/php-compatinfo-db --ignore-platform-req=php --no-interaction

# Install Rector dev tool
composer bin rector update

# Make CompatInfo DB dependency source code PHP 8.2 compatible
vendor/bin/rector --config vendor/bartlett/php-compatinfo-db/.config/rector-downgrade.php
