FROM postgres:15-alpine

# Copy initialization SQL script (runs automatically on first startup)
COPY init.sql /docker-entrypoint-initdb.d/init.sql

EXPOSE 5432

