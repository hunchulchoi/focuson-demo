#!/bin/sh
# Sync baked theme/plugin into the wp_core volume on every start.
# Portainer git stacks cannot use relative bind mounts (they resolve inside
# the Portainer container), so code updates must arrive via the image.
set -e
mkdir -p /var/www/html/wp-content/themes /var/www/html/wp-content/plugins
for p in themes/focuson plugins/focuson-lms-bridge; do
  if [ -d "/usr/src/wordpress/wp-content/$p" ]; then
    rm -rf "/var/www/html/wp-content/$p"
    cp -a "/usr/src/wordpress/wp-content/$p" "/var/www/html/wp-content/$p"
  fi
done
exec docker-entrypoint.sh "$@"
