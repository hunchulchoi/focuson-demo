FROM wordpress:6.8.2-php8.3-apache

COPY wordpress/wp-content/plugins/focuson-lms-bridge /usr/src/wordpress/wp-content/plugins/focuson-lms-bridge
COPY wordpress/wp-content/themes/focuson /usr/src/wordpress/wp-content/themes/focuson
COPY docker/theme-init.sh /usr/local/bin/theme-init
RUN chmod +x /usr/local/bin/theme-init

ENTRYPOINT ["theme-init"]
CMD ["apache2-foreground"]
