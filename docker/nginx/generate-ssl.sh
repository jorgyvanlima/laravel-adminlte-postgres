#!/bin/bash
# Generate self-signed SSL certificate for local dev
mkdir -p docker/nginx/ssl
openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
  -keyout docker/nginx/ssl/server.key \
  -out docker/nginx/ssl/server.crt \
  -subj "/C=BR/ST=PA/L=Belem/O=LNX-Zero/CN=localhost"
