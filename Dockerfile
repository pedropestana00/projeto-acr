FROM php:8.5-apache

# Instalar dependências do sistema, extensões PHP e Node.js 24
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev libzip-dev libicu-dev zip unzip \
    && curl -fsSL https://nodesource.com | bash - \
    && apt-get install -y nodejs \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip intl \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Ativar mod_rewrite do Apache
RUN a2enmod rewrite

# Configurar /public como raiz do Apache
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copiar código do projeto
WORKDIR /var/www/html
COPY . .

# Instalar dependências PHP e compilar assets frontend (Vite/Tailwind)
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN npm ci && npm run build

# Permissões de escrita para o Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80


