FROM php:8.4-fpm

WORKDIR /var/www

RUN apt-get update && apt-get install -y \
    git \
        unzip \
            libzip-dev \
                libpq-dev \
                    libonig-dev \
                        && docker-php-ext-install \
                                pdo \
                                        pdo_mysql \
                                                pdo_pgsql \
                                                        zip \
                                                                mbstring \
                                                                        bcmath \
                                                                            && rm -rf /var/lib/apt/lists/*

                                                                            COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

                                                                            COPY . /var/www
                                                                            RUN touch /var/www/database/database.sqlite

                                                                            RUN composer install --no-dev --optimize-autoloader --no-interaction

                                                                            RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
                                                                                && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

                                                                                EXPOSE 8000
                                                                            
                                                                                CMD php artisan config:clear && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
                                                                             