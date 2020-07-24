FROM antharph/apache-ubuntu
COPY *.conf /etc/apache2/sites-available/
RUN mkdir /etc/apache2/ssl.key && mkdir /etc/apache2/ssl.crt
COPY ssl/ssl.crt/* /etc/apache2/ssl.crt/
COPY ssl/ssl.key/* /etc/apache2/ssl.key/
RUN chown -R root:ssl-cert /etc/apache2/ssl.key
RUN chmod 710 /etc/apache2/ssl.key
RUN chmod 640 /etc/apache2/ssl.key/* && chown root:ssl-cert /etc/apache2/ssl.key/*
WORKDIR /var/www
#RUN add-apt-repository -y ppa:certbot/certbot \ 
    #&& apt-get install -y python-certbot-apache \
    #&& certbot -n --agree-tos --email antharph@yahoo.com --apache -d api-local.eyeqadvantage.org
RUN apt-get update
RUN apt-get install -y --fix-missing --ignore-missing php-all-dev

RUN a2enmod ssl && a2ensite *.conf && a2dissite default-ssl \
    && update-alternatives --set php /usr/bin/php7.2 \
    && update-alternatives --set php-config /usr/bin/php-config7.2 \
    && update-alternatives --set phpize /usr/bin/phpize7.2 \
    && a2dismod php7.0 \
    && a2enmod php7.2
    # && sed -i 's/supervised no/supervised systemd/g' /etc/redis/redis.conf
    # && /etc/init.d/apache2 reload
RUN curl -sL https://deb.nodesource.com/setup_12.x | bash -
RUN apt-get install -y nodejs 

RUN apt-get install -y php-pear php7.2-curl
RUN pecl install -f xdebug
RUN echo "[XDebug]" >> /etc/php/7.2/apache2/php.ini
RUN echo "zend_extension="$(find /usr/lib/php -name xdebug.so) >> /etc/php/7.2/apache2/php.ini
RUN echo "xdebug.remote_enable = 1" >> /etc/php/7.2/apache2/php.ini
RUN echo "xdebug.remote_autostart= on" >> /etc/php/7.2/apache2/php.ini
RUN echo "xdebug.remote_host = host.docker.internal" >> /etc/php/7.2/apache2/php.ini
RUN sed -i "s/^memory_limit.*/memory_limit = 512M/g" /etc/php/7.2/apache2/php.ini
RUN sed -i "s/^memory_limit.*/memory_limit = 512M/g" /etc/php/7.2/apache2/php.ini

# php vscode configuration
# {
#             "name": "Listen for XDebug",
#             "type": "php",
#             "request": "launch",
#             "port": 9000,
#             "pathMappings": {
#                 "/var/www/api": "${workspaceFolder}"
#             },
#             "xdebugSettings": {
#                 "max_data": 65535,
#                 "show_hidden": 1,
#                 "max_children": 100,
#                 "max_depth": 5
#             },
#         },

#default php version is 7.0
# Based on:
# Ubuntu 18.04.1 LTS
# Apache/2.4.29 (Ubuntu)
# Apache using PHP 7.0

# Other PHP versions available: 5.6, 7.0 & 7.2

# Check apache enable PHP enable version:
# cd /etc/apache2
# ls -l mods-/php*

# Check CLI PHP version:
# php -v

# Change CLI PHP version:
# update-alternatives --config php

# Switch Apache's PHP version from 5.6 to 7.0:
# a2dismod php5.6
# a2enmod php7.0
# /etc/init.d/apache2 reload

# Note: service apache2 restart will terminate the server

# Run:
# docker container run --name webserver -d -p 80:80 antharph/php-webserver
# docker container exec -it webserver bash

#download latest commit in branch: --single-branch --depth 1 to save time downloading
# RUN git clone --branch 8.x-3.x --single-branch --depth 1 https://git.drupal.org/project/bootstrap.git \ 
#     && chown -R www-data:www-data bootstrap
