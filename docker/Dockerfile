FROM php:8.2-apache

ARG MODX_VERSION=3.2.5-pl

RUN echo 'Acquire::ForceIPv4 "true";' > /etc/apt/apt.conf.d/99force-ipv4 \
    && apt-get update && apt-get install -y --no-install-recommends \
    curl \
    unzip \
    git \
    libpng-dev \
    libjpeg62-turbo-dev \
    libwebp-dev \
    libfreetype6-dev \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    mariadb-client \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mysqli \
        gd \
        zip \
        intl \
        opcache \
        exif \
        mbstring \
    && a2enmod rewrite headers expires deflate \
    && rm -rf /var/lib/apt/lists/*

# PHP production-friendly tuning for MODX 3
RUN { \
    echo "memory_limit = 256M"; \
    echo "upload_max_filesize = 32M"; \
    echo "post_max_size = 32M"; \
    echo "max_execution_time = 120"; \
    echo "date.timezone = UTC"; \
    echo "opcache.enable = 1"; \
    echo "opcache.memory_consumption = 128"; \
    echo "opcache.max_accelerated_files = 10000"; \
    echo "opcache.revalidate_freq = 2"; \
    echo "display_errors = Off"; \
    echo "log_errors = On"; \
} > /usr/local/etc/php/conf.d/modx.ini

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Download MODX Revolution 3 release into /usr/src/modx
RUN mkdir -p /usr/src/modx \
    && curl -4 -fSL "https://modx.s3.amazonaws.com/releases/3.2.5/modx-${MODX_VERSION}.zip" -o /tmp/modx.zip \
    && unzip -q /tmp/modx.zip -d /tmp/modx-extract \
    && cp -a /tmp/modx-extract/modx-${MODX_VERSION}/. /usr/src/modx/ \
    && rm -rf /tmp/modx.zip /tmp/modx-extract

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/htaccess /usr/src/modx-htaccess
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/html
EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["apache2-foreground"]
