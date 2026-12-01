FROM php:8.3-cli
# Extensiones para conectarse a MariaDB/MySQL
RUN docker-php-ext-install pdo pdo_mysql
WORKDIR /app
COPY . /app
# Railway indica el puerto en la variable PORT
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-8080} -t /app"]
