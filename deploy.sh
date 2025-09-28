#!/bin/bash

# Deployment script for Laravel application
echo "Starting deployment..."

# Set environment variables
export APP_ENV=production
export APP_DEBUG=false

# Build the application
echo "Building application..."
npm run build

# Set proper permissions
echo "Setting permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache

echo "Deployment completed!"