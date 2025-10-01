# Utiliser une image PHP avec FPM
FROM php:8.2-fpm

# Installer les extensions nécessaires et outils requis
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpq-dev \
    zip \
    unzip \
    git \
    curl \
    && docker-php-ext-install pdo pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# Copier Composer depuis l'image officielle
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Définir le répertoire de travail
WORKDIR /app

# Copier les fichiers du projet dans l'image
COPY . .

# Définir l'environnement pour Composer
ENV COMPOSER_ALLOW_SUPERUSER=1

# Installer Symfony CLI
RUN curl -sS https://get.symfony.com/cli/installer | bash && \
    mv /root/.symfony*/bin/symfony /usr/local/bin/symfony

# Installer les dépendances Symfony en production
RUN composer install --no-dev --optimize-autoloader --no-scripts

# Nettoyer le cache Symfony (mode production)
RUN php bin/console cache:clear --env=prod

# Exposer le port 9000 pour PHP-FPM
EXPOSE 9000

# Commande par défaut
CMD ["php-fpm"]
