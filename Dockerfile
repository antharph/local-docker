FROM antharph/php-webserver
COPY apache-conf/laravel.conf /etc/apache2/sites-available
RUN a2ensite laravel

# WORKDIR /var/www

#download latest commit in branch: --single-branch --depth 1 to save time downloading
# RUN git clone --branch 8.x-3.x --single-branch --depth 1 https://git.drupal.org/project/bootstrap.git \ 
#     && chown -R www-data:www-data bootstrap

# RUN chown -R www-data:www-data laravel

#enable all sites
# COPY apache-conf/*.conf /etc/apache2/sites-available/
# RUN find /etc/apache2/sites-available/ -type f -and -not -name "*default*" -exec a2ensite {} \;