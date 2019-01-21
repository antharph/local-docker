Based on:
Ubuntu 18.04.1 LTS
Apache/2.4.29 (Ubuntu)
Apache using PHP 5.6

Other PHP versions available: 7.0 & 7.2

Check apache enable PHP enable version:
cd /etc/apache2
ls -l mods-/php*

Check CLI PHP version:
php -v

Change CLI PHP version:
update-alternatives --config php

Switch Apache's PHP version from 5.6 to 7.0:
a2dismod php5.6
a2enmod php7.0
/etc/init.d/apache2 reload

Note: service apache2 restart will terminate the server

Run:
docker container run --name webserver -d -p 80:80 antharph/php-webserver
docker container exec -it webserver bash