# 使用 PHP 8.2 FPM Alpine 版本作為基礎
FROM php:8.2-fpm-alpine

# 安裝系統依賴和 PHP 擴展
RUN apk update && apk add --no-cache \
    curl \
    git \
    build-base \
    mysql-client \
    autoconf \
    libxml2-dev \
    pcre-dev \
    # redis 擴展
    && docker-php-ext-install pdo pdo_mysql opcache \
    && pecl install redis \
    && docker-php-ext-enable redis

# 設定工作目錄
WORKDIR /var/www/html

# 安裝 Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 複製應用程式程式碼
COPY . .

# 安裝 PHP 依賴 (只安裝 production 依賴)
RUN composer install --no-dev --optimize-autoloader

# 設定檔案權限
RUN chown -R www-data:www-data /var/www/html/storage \
    && chown -R www-data:www-data /var/www/html/bootstrap/cache

# 暴露 FPM 端口
EXPOSE 9000

CMD ["php-fpm"]
