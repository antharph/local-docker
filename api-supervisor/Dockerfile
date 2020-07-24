FROM codev_php7.2-webserver
# COPY api /var/www/api
COPY supervisor/*.conf /etc/supervisor/conf.d/
RUN apt-get install -y supervisor
RUN touch /var/www/laravel-worker.log
#RUN service supervisor start
ENTRYPOINT []
CMD ["/usr/bin/supervisord"]
