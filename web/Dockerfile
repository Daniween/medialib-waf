FROM debian:12

RUN apt-get update \
     && DEBIAN_FRONTEND=noninteractive apt-get install -y --no-install-recommends \
     apache2 libapache2-mod-php php-mysql \
     libapache2-mod-security2 modsecurity-crs \
     curl mariadb-client nano less \
     && rm -rf /var/lib/apt/lists/*

RUN a2dismod -f security2 \
     && echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf \
     && a2enconf servername \
     && mkdir -p /etc/modsecurity/medialib \
     && echo "IncludeOptional /etc/modsecurity/medialib/*.conf" > /etc/modsecurity/medialib-regles.conf \
     && rm -f /var/www/html/index.html

EXPOSE 80

CMD ["/bin/sh", "-c", ". /etc/apache2/envvars && mkdir -p \"$APACHE_RUN_DIR\" \"$APACHE_LOCK_DIR\" \"$APACHE_LOG_DIR\" && exec apache2 -D FOREGROUND"]
