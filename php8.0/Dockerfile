FROM infmind/eyeq
COPY *.conf /etc/apache2/sites-available/
RUN apt-get update
RUN apt install -y php8.0 libapache2-mod-php8.0
RUN apt-get install -y php8.0-gd php8.0-mysql
RUN apt-get install -y php8.0-mbstring php8.0-dom php8.0-curl php8.0-bcmath
RUN a2enmod headers ssl
RUN a2ensite *.conf \
    && update-alternatives --set php /usr/bin/php8.0 \
    && a2dismod php7.0 \
    && a2enmod php8.0
RUN curl -sL https://deb.nodesource.com/setup_12.x | bash -
RUN apt-get install -y nodejs
RUN curl -o /etc/php/php_browscap.ini http://browscap.org/stream?q=PHP_BrowsCapINI
RUN echo "browscap = /etc/php/php_browscap.ini" >> /etc/php/8.0/apache2/php.ini
RUN composer self-update && composer global require laravel/envoy && composer global update
RUN echo 'export PATH="$PATH:/root/.composer/vendor/bin"' >> /root/.bashrc
COPY ssh/* /root/.ssh/
RUN chown -R root:root /root/.ssh
RUN chmod 600 /root/.ssh/id_rsa
RUN chmod 644 /root/.ssh/id_rsa.pub
RUN ssh-keyscan github.com >> ~/.ssh/known_hosts
RUN cd ~ && curl "https://awscli.amazonaws.com/awscli-exe-linux-x86_64.zip" -o "awscliv2.zip" && unzip awscliv2.zip && ./aws/install
ENV NODE_OPTIONS="--max_old_space_size=2048"
#install filebeat into the web server instance
#RUN apt-get update
#RUN apt-get install -y wget
#RUN apt-get install -y --fix-missing --reinstall systemd
#filebeat for Opeansearch
#RUN wget https://artifacts.elastic.co/downloads/beats/filebeat/filebeat-oss-7.16.2-amd64.deb
#RUN apt-get install -yf ./filebeat-oss-7.16.2-amd64.deb
#RUN filebeat modules enable apache
WORKDIR /var/www
