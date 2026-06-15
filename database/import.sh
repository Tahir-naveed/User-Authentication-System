#!/bin/bash

# Database import script
# Usage: ./import_database.sh

echo "Importing database schema..."

mysql -h localhost -u root -p auth_system < database/schema.sql

echo "Database schema imported successfully!"
