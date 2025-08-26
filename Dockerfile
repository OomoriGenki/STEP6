# PHPの公式イメージをベースとして使用
FROM php:8.2-apache

# 必要な拡張機能をインストール
RUN docker-php-ext-install pdo pdo_mysql

# sendmailをインストール
RUN apt-get update && apt-get install -y sendmail

# sendmail.iniの設定をコンテナ内にコピー
COPY ./sendmail.ini /etc/php/8.2/apache2/sendmail.ini

# プロジェクトのファイルをコンテナ内にコピー
COPY . /var/www/html/

# コンテナ内のファイルの所有者をwww-dataに変更する
RUN chown -R www-data:www-data /var/www/html/

# ドキュメントルートを設定
WORKDIR /var/www/html/

# コンテナがリッスンするポートを公開
EXPOSE 80