FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends libicu-dev unzip git \
    && docker-php-ext-install intl mysqli \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
EXPOSE 8080

# Pasang dependency kalau folder vendor belum ada, lalu jalankan server bawaan CI4
CMD ["sh", "-c", "[ -d vendor ] || composer install --no-interaction; php spark serve --host 0.0.0.0 --port 8080"]
