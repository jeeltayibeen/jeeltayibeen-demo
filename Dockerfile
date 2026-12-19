# Public demo of Jeel Tayibeen TV: https://github.com/jeeltayibeen/jeeltayibeen
FROM php:8.3-apache
ARG CMS_REF=main
RUN apt-get update && apt-get install -y --no-install-recommends git ca-certificates && rm -rf /var/lib/apt/lists/* \
 && git clone --depth 1 --branch "$CMS_REF" https://github.com/jeeltayibeen/jeeltayibeen.git /tmp/cms \
 && rm -rf /var/www/html && mv /tmp/cms /var/www/html && rm -rf /var/www/html/.git /var/www/html/docs \
 && sed -i -z 's#<RequireAny>.*</RequireAny>#Require all granted#' /var/www/html/.htaccess \
 && a2enmod rewrite headers \
 && sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf \
 && sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf \
 && echo 'ServerName localhost' >> /etc/apache2/apache2.conf \
 && echo 'PassEnv RENDER_EXTERNAL_URL' >> /etc/apache2/apache2.conf
COPY hosting.php /var/www/html/app/hosting.php
COPY storage/ /var/jeel/
COPY seed.php /tmp/seed.php
RUN php /tmp/seed.php && rm /tmp/seed.php && chown -R www-data:www-data /var/jeel /var/www/html
ENV PORT=10000 RENDER_EXTERNAL_URL=https://jeeltayibeen-demo.onrender.com
EXPOSE 10000
