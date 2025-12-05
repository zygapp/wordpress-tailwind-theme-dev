FROM wordpress:latest

# Install SQLite and required packages
RUN apt-get update && apt-get install -y \
    unzip \
    wget \
    sqlite3 \
    && rm -rf /var/lib/apt/lists/*

# Download SQLite Database Integration plugin
RUN wget -q https://downloads.wordpress.org/plugin/sqlite-database-integration.zip -O /tmp/sqlite.zip \
    && unzip -q /tmp/sqlite.zip -d /tmp/ \
    && mkdir -p /usr/src/wordpress/wp-content/mu-plugins \
    && mv /tmp/sqlite-database-integration /usr/src/wordpress/wp-content/mu-plugins/ \
    && cp /usr/src/wordpress/wp-content/mu-plugins/sqlite-database-integration/db.copy \
       /usr/src/wordpress/wp-content/db.php \
    && mkdir -p /usr/src/wordpress/wp-content/database \
    && chown -R www-data:www-data /usr/src/wordpress/wp-content \
    && rm /tmp/sqlite.zip
