FROM php:5.6-apache

# Ganti URL repositori Debian ke archive.debian.org karena Debian Jessie/Stretch sudah EOL (End-of-Life)
RUN sed -i -e 's/deb.debian.org/archive.debian.org/g' \
           -e 's|security.debian.org|archive.debian.org/|g' \
           -e '/stretch-updates/d' /etc/apt/sources.list

# Abaikan pemeriksaan validitas waktu GPG key yang kedaluwarsa dan izinkan paket tanpa autentikasi
RUN echo 'Acquire::Check-Valid-Until "false";' > /etc/apt/apt.conf.d/10no-check-valid-until \
    && echo 'APT::Get::AllowUnauthenticated "true";' > /etc/apt/apt.conf.d/99allow-unauthenticated

# Update repository dan install dependensi untuk ekstensi gd dan zip dengan opsi abaikan GPG
RUN apt-get update && apt-get install -y --allow-unauthenticated \
    libpng-dev \
    libjpeg-dev \
    libzip-dev \
    && docker-php-ext-install mysql mysqli pdo_mysql gd zip

# Aktifkan modul mod_rewrite Apache
RUN a2enmod rewrite

# Tentukan working directory ke folder Apache root
WORKDIR /var/www/html
