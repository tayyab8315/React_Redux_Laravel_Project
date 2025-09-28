# React Redux Laravel Project

## Overview
This project is a full-stack application built with Laravel for the backend and React with Redux for the frontend. It is designed to be deployed using Docker, allowing for easy setup and scalability.

## Project Structure
```
React_Redux_Laravel_Project
├── backend
│   ├── Dockerfile
│   └── .dockerignore
├── frontend
│   ├── Dockerfile
│   └── .dockerignore
├── docker-compose.yml
├── .env.example
└── README.md
```

## Prerequisites
- Docker
- Docker Compose

## Setup Instructions

1. **Clone the Repository**
   ```bash
   git clone <repository-url>
   cd React_Redux_Laravel_Project
   ```

2. **Build the Docker Images**
   Run the following command to build the images for both the backend and frontend:
   ```bash
   docker-compose build
   ```

3. **Run the Application**
   Start the application using Docker Compose:
   ```bash
   docker-compose up
   ```

4. **Access the Application**
   - The backend API will be available at `http://localhost:8000`
   - The frontend application will be available at `http://localhost:3000`

## Environment Variables
Copy the `.env.example` file to `.env` and update the values as needed for your local environment.

## Usage
- The backend is built with Laravel and provides a RESTful API.
- The frontend is built with React and uses Redux for state management.

## Contributing
Feel free to submit issues or pull requests for any improvements or bug fixes.

## License
This project is licensed under the MIT License.