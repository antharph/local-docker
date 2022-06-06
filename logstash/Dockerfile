#https://towardsdatascience.com/how-to-synchronize-elasticsearch-with-mysql-ed32fc57b339
#https://www.elastic.co/blog/how-to-keep-elasticsearch-synchronized-with-a-relational-database-using-logstash
#https://hub.docker.com/r/opensearchproject/logstash-oss-with-opensearch-output-plugin
#https://github.com/opensearch-project/logstash-output-opensearch
#https://www.elastic.co/guide/en/cloud/current/ec-getting-started-search-use-cases-db-logstash.html
#FROM docker.elastic.co/logstash/logstash:8.2.2
FROM opensearchproject/logstash-oss-with-opensearch-output-plugin:latest
# Download JDBC connector for Logstash
RUN curl -L --output "mysql-connector-java-8.0.22.tar.gz" "https://dev.mysql.com/get/Downloads/Connector-J/mysql-connector-java-8.0.22.tar.gz" \
    && tar -xf "mysql-connector-java-8.0.22.tar.gz" "mysql-connector-java-8.0.22/mysql-connector-java-8.0.22.jar" \
    && mv "mysql-connector-java-8.0.22/mysql-connector-java-8.0.22.jar" "mysql-connector-java-8.0.22.jar" \
    && rm -r "mysql-connector-java-8.0.22" "mysql-connector-java-8.0.22.tar.gz"
ENTRYPOINT ["/usr/local/bin/docker-entrypoint"]