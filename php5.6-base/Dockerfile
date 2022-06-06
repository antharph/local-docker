FROM ubuntu:18.04

ENV DEBIAN_FRONTEND noninteractive
ENV DEBCONF_NONINTERACTIVE_SEEN true

## preesed tzdata, update package index, upgrade packages and install needed software
RUN ln -s /usr/share/zoneinfo/UTC /etc/localtime
RUN apt-get update
RUN apt-get install -y tzdata apt-utils
RUN apt-get install -y lsb-core iputils-ping software-properties-common
RUN add-apt-repository -y ppa:ondrej/php
RUN apt-get update
RUN apt-get install -y php5.6 apache2 libapache2-mod-php php5.6-mysql mysql-client vim wget php-cli php-zip unzip php5.6-curl php5.6-mbstring
RUN update-alternatives --set php /usr/bin/php5.6
RUN apt-get install -y curl php-cli php-mbstring git unzip
RUN cd ~ \
    && curl -sS https://getcomposer.org/installer -o composer-setup.php \
    && php composer-setup.php --install-dir=/usr/local/bin --filename=composer
RUN echo 'ServerName localhost' >> /etc/apache2/apache2.conf
COPY healthcheck.php /var/www/html/

WORKDIR /var/www
RUN sed -i "s/^memory_limit.*/memory_limit = 512M/g" /etc/php/5.6/apache2/php.ini
RUN sed -i "s/^upload_max_filesize.*/upload_max_filesize = 10M/g" /etc/php/5.6/apache2/php.ini

RUN a2enmod ssl rewrite headers 
RUN apt-get install -y php5.6-mcrypt php5.6-xml

EXPOSE 80 443

ENTRYPOINT ["/usr/sbin/apache2ctl", "-D", "FOREGROUND"]
