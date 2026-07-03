# Runtime PHP (Apache + mod_php). Demo ligera: sirve index.php directamente.
FROM php:8.3-apache

# Copia la app al DocumentRoot por defecto de la imagen
COPY . /var/www/html/

EXPOSE 80
