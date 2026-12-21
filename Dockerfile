FROM wordpress:6.8.3-php8.3-apache

RUN a2enmod headers expires rewrite

COPY docker/apache-security.conf /etc/apache2/conf-available/sawyerlab-security.conf
RUN a2enconf sawyerlab-security

COPY wp-content/themes/sawyerlab /usr/src/wordpress/wp-content/themes/sawyerlab
COPY wp-content/mu-plugins /usr/src/wordpress/wp-content/mu-plugins

HEALTHCHECK --interval=30s --timeout=5s --start-period=60s --retries=5 \
  CMD curl -fsS http://127.0.0.1/wp-json/ >/dev/null || exit 1
