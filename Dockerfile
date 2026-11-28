FROM php:8.4-apache

COPY . /var/www/html/

EXPOSE 10000

CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT:-10000}/g\" /etc/apache2/ports.conf && sed -i \"s/:80/:${PORT:-10000}/g\" /etc/apache2/sites-available/000-default.conf && mkdir -p /var/www/html/config && chmod 755 /var/www/html/config && if [ -f /etc/secrets/config.php ]; then rm -f /var/www/html/config/config.php && cat /etc/secrets/config.php > /var/www/html/config/config.php; fi && if [ -f /etc/secrets/gemini.php ]; then rm -f /var/www/html/config/gemini.php && cat /etc/secrets/gemini.php > /var/www/html/config/gemini.php; fi && chown -R www-data:www-data /var/www/html/config && chmod 644 /var/www/html/config/*.php && (ls -la /var/www/html/config /etc/secrets 2>&1 || true) && exec apache2-foreground"]
