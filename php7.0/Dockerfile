FROM antharph/apache-ubuntu
COPY *.conf /etc/apache2/sites-available/
RUN mkdir /etc/apache2/ssl.key && mkdir /etc/apache2/ssl.crt
COPY ssl/ssl.crt/* /etc/apache2/ssl.crt/
COPY ssl/ssl.key/* /etc/apache2/ssl.key/
RUN chown -R root:ssl-cert /etc/apache2/ssl.key
RUN chmod 710 /etc/apache2/ssl.key
RUN chmod 640 /etc/apache2/ssl.key/* && chown root:ssl-cert /etc/apache2/ssl.key/*
WORKDIR /var/www
RUN a2enmod ssl && a2ensite *.conf && a2dissite default-ssl 
RUN apt-get install -y software-properties-common
RUN add-apt-repository -y ppa:ondrej/php
RUN apt-get clean && apt-get update
RUN apt-get install -y wget php7.0-gd
RUN apt-get install -ym php-all-dev
RUN apt-get install -ym fonts-liberation libappindicator3-1 libasound2 libatk-bridge2.0-0 libatk1.0-0 libatspi2.0-0 \
	libcairo2 libcups2 libgdk-pixbuf2.0-0 libgtk-3-0 libnspr4 libnss3 libpango-1.0-0 libpangocairo-1.0-0 \
	libx11-xcb1 libxcomposite1 libxcursor1 libxdamage1 libxfixes3 libxi6 libxrandr2 libxrender1 libxss1 libxtst6 xdg-utils

RUN apt-get install -y libgbm1
RUN wget https://dl.google.com/linux/direct/google-chrome-stable_current_amd64.deb \
	&& dpkg -i google-chrome-stable_current_amd64.deb 

# RUN apt-get install -y --fix-missing php7.0-dev
# RUN apt-get install -y --fix-missing php-dev
RUN apt-get install -y php-pear
RUN pecl install -f xdebug
RUN echo "[XDebug]" >> /etc/php/7.0/apache2/php.ini
RUN echo "zend_extension="$(find /usr/lib/php -name xdebug.so) >> /etc/php/7.0/apache2/php.ini
RUN echo "xdebug.remote_enable = 1" >> /etc/php/7.0/apache2/php.ini
RUN echo "xdebug.remote_autostart= on" >> /etc/php/7.0/apache2/php.ini
RUN echo "xdebug.remote_host = host.docker.internal" >> /etc/php/7.0/apache2/php.ini
RUN sed -i "s/^memory_limit.*/memory_limit = 512M/g" /etc/php/7.0/apache2/php.ini
RUN sed -i "s/^memory_limit.*/memory_limit = 512M/g" /etc/php/7.2/apache2/php.ini
RUN curl -o /etc/php/php_browscap.ini http://browscap.org/stream?q=PHP_BrowsCapINI
RUN echo "browscap = /etc/php/php_browscap.ini" >> /etc/php/7.0/apache2/php.ini

COPY ssh/* /root/.ssh/
RUN chown -R root:root /root/.ssh
RUN chmod 600 /root/.ssh/id_rsa
RUN chmod 644 /root/.ssh/id_rsa.pub
RUN ssh-keyscan github.com >> ~/.ssh/known_hosts

#-m, --ignore-missing, --fix-missing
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
