FROM antharph/apache-ubuntu
WORKDIR /var/www
#RUN add-apt-repository -y ppa:certbot/certbot \ 
    #&& apt-get install -y python-certbot-apache \
    #&& certbot -n --agree-tos --email antharph@yahoo.com --apache -d api-local.eyeqadvantage.org
# RUN apt-get update
# RUN apt-get install -y --fix-missing --ignore-missing php-all-dev

RUN apt-get update \
    && apt-get install -y php7.4 php7.4-gd php7.4-mysql
RUN apt-get install -y php7.4-mbstring php7.4-dom php7.4-curl php7.4-bcmath

RUN curl -sL https://deb.nodesource.com/setup_12.x | bash -
RUN apt-get install -y nodejs 

RUN apt-get install -y php-pear php7.4-curl

RUN curl -o /etc/php/php_browscap.ini http://browscap.org/stream?q=PHP_BrowsCapINI
RUN echo "browscap = /etc/php/php_browscap.ini" >> /etc/php/7.4/apache2/php.ini

RUN composer self-update && composer global require laravel/envoy && composer global update
RUN echo 'export PATH="$PATH:/root/.composer/vendor/bin"' >> /root/.bashrc

COPY ssh/* /root/.ssh/
RUN chown -R root:root /root/.ssh
RUN chmod 600 /root/.ssh/id_rsa
RUN chmod 644 /root/.ssh/id_rsa.pub
RUN ssh-keyscan github.com >> ~/.ssh/known_hosts
RUN npm install --global cross-env

# RUN pecl install -f xdebug
# RUN echo "[XDebug]" >> /etc/php/7.4/apache2/php.ini
# RUN echo "zend_extension="$(find /usr/lib/php -name xdebug.so) >> /etc/php/7.4/apache2/php.ini
# RUN echo "xdebug.remote_enable = 1" >> /etc/php/7.4/apache2/php.ini
# RUN echo "xdebug.remote_autostart= on" >> /etc/php/7.4/apache2/php.ini
# RUN echo "xdebug.remote_host = host.docker.internal" >> /etc/php/7.4/apache2/php.ini
# RUN sed -i "s/^memory_limit.*/memory_limit = 512M/g" /etc/php/7.4/apache2/php.ini
# RUN sed -i "s/^memory_limit.*/memory_limit = 512M/g" /etc/php/7.4/apache2/php.ini
# RUN curl -o /etc/php/php_browscap.ini http://browscap.org/stream?q=PHP_BrowsCapINI
# RUN echo "browscap = /etc/php/php_browscap.ini" >> /etc/php/7.4/apache2/php.ini


COPY *.conf /etc/apache2/sites-available/
RUN mkdir /etc/apache2/ssl.key && mkdir /etc/apache2/ssl.crt
COPY ssl/ssl.crt/* /etc/apache2/ssl.crt/
COPY ssl/ssl.key/* /etc/apache2/ssl.key/
RUN chown -R root:ssl-cert /etc/apache2/ssl.key
RUN chmod 710 /etc/apache2/ssl.key
RUN chmod 640 /etc/apache2/ssl.key/* && chown root:ssl-cert /etc/apache2/ssl.key/*

RUN a2enmod ssl && a2ensite *.conf && a2dissite default-ssl \
    && update-alternatives --set php /usr/bin/php7.4 \
    # && update-alternatives --set php-config /usr/bin/php-config7.4 \
    # && update-alternatives --set phpize /usr/bin/phpize7.4 \
    && a2dismod php7.0 \
    && a2enmod php7.4
    # && sed -i 's/supervised no/supervised systemd/g' /etc/redis/redis.conf
    # && /etc/init.d/apache2 reload
