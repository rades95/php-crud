# Koristi PHP sa Apache-om
FROM php:8.2-apache

# Kopiraj sve fajlove iz lokalnog foldera u Apache root
COPY . /var/www/html/

# Otvori port 80
EXPOSE 80