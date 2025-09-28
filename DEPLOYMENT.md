# Deployment Guide

## Docker Deployment

This project now includes a root-level Dockerfile that handles both the Laravel backend and frontend assets.

### Files Created/Modified:
- `Dockerfile` - Multi-stage build for Laravel with frontend assets
- `docker/nginx.conf` - Nginx configuration for the container
- `.dockerignore` - Optimizes build by excluding unnecessary files
- `docker-compose.yml` - Updated to use root Dockerfile

### Deployment Options:

#### Option 1: Using Docker Compose (Local Development)
```bash
docker-compose up --build
```

#### Option 2: Direct Docker Build (For deployment platforms)
```bash
# Build the image
docker build -t your-app-name .

# Run the container
docker run -p 8000:80 your-app-name
```

### Environment Variables:
Make sure to set these environment variables in your deployment platform:
- `DB_CONNECTION=mysql`
- `DB_HOST=your-database-host`
- `DB_PORT=3306`
- `DB_DATABASE=your_database_name`
- `DB_USERNAME=your_username`
- `DB_PASSWORD=your_password`

### Notes:
- The Dockerfile uses a multi-stage build to optimize the final image size
- Frontend assets are built during the Docker build process
- The container runs both Nginx and PHP-FPM
- Port 80 is exposed for web traffic