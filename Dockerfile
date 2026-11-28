FROM php:8.4-apache

COPY . /var/www/html/

EXPOSE 80

CMD ["sh", "-c", "mkdir -p /var/www/html/config && [ -f /etc/secrets/config.php ] && cp /etc/secrets/config.php /var/www/html/config/config.php || true; [ -f /etc/secrets/gemini.php ] && cp /etc/secrets/gemini.php /var/www/html/config/gemini.php || true; exec apache2-foreground"]
