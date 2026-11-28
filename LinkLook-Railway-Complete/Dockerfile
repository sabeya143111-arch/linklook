FROM php:8.3-apache
RUN a2enmod rewrite headers
COPY . /var/www/html/
COPY docker-entrypoint.sh /usr/local/bin/linklook-entrypoint
RUN chmod +x /usr/local/bin/linklook-entrypoint \
    && mkdir -p /var/www/html/data \
    && chown -R www-data:www-data /var/www/html
ENV PORT=8080
EXPOSE 8080
ENTRYPOINT ["/usr/local/bin/linklook-entrypoint"]
