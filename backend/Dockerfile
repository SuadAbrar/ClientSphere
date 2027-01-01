FROM serversideup/php:8.4-cli-v5.2.5

WORKDIR /var/www/html

USER root
RUN mkdir -p vendor /tmp/composer-cache && chown www-data:www-data vendor /tmp/composer-cache
USER www-data

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000", "--no-reload"]
