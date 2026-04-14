# ベースイメージとして公式のPHP Apacheイメージを指定
FROM php:8.2-apache

# 必要なモジュールをインストール
RUN apt-get update && apt-get install -y \
    libzip-dev zip unzip && \
    docker-php-ext-install zip

# Apacheのドキュメントルートを設定
WORKDIR /var/www/html

# サンプルのPHPファイルを作成（テスト用）
RUN echo "<?php phpinfo(); ?>" > /var/www/html/index.php

# ポート80で待ち受け
EXPOSE 80
