FROM php:8.4-apache

COPY . /var/www/html/

EXPOSE 10000

CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT:-10000}/g\" /etc/apache2/ports.conf && sed -i \"s/:80/:${PORT:-10000}/g\" /etc/apache2/sites-available/000-default.conf && mkdir -p /var/www/html/config && [ -f /etc/secrets/config.php ] && cp /etc/secrets/config.php /var/www/html/config/config.php || true; [ -f /etc/secrets/gemini.php ] && cp /etc/secrets/gemini.php /var/www/html/config/gemini.php || true; chmod 644 /var/www/html/config/*.php && exec apache2-foreground"]
