#https://www.elastic.co/guide/en/beats/filebeat/current/running-on-docker.html
FROM docker.elastic.co/beats/filebeat-oss:7.16.2
COPY --chown=root:filebeat filebeat.yml /usr/share/filebeat/filebeat.yml
RUN /usr/share/filebeat/filebeat modules enable apache