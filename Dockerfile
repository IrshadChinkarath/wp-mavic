FROM wordpress:latest

# Custom PHP upload limits
COPY uploads.ini /usr/local/etc/php/conf.d/uploads.ini

# Bundle custom themes, plugins, mu-plugins, and uploads into WordPress source
# so docker-entrypoint.sh initializes named volumes cleanly on first boot.
COPY --chown=www-data:www-data wp-data/wp-content /usr/src/wordpress/wp-content
