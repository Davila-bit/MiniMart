# MiniMart - Local Marketplace

A simple, modern marketplace application built with PHP, MySQL, and Docker. Users can create accounts, post items for sale, and manage their listings.

## Features

- User Authentication (Register, Login, Logout)
- Session Management (stays logged in until browser closes or logout)
- Full CRUD functionality for listings
- Protected pages (only logged-in users can create/edit/delete)
- Image upload support
- JavaScript form validation
- Modern, responsive CSS design
- Dockerized application

## Tech Stack

- **Frontend**: HTML, CSS, JavaScript
- **Backend**: PHP 8.2
- **Database**: MySQL 8.0
- **Containerization**: Docker & Docker Compose
- **Web Server**: Apache

## Project Structure

```
MiniMart/
├── public/              # Public web files
│   ├── index.php        # Homepage (public)
│   ├── register.php     # User registration
│   ├── login.php        # User login
│   ├── logout.php       # User logout
│   ├── dashboard.php    # User dashboard (protected)
│   ├── create.php       # Create listing (protected)
│   ├── edit.php         # Edit listing (protected)
│   ├── delete.php       # Delete listing (protected)
│   └── uploads/         # Uploaded images
├── assets/              # Static assets
│   ├── css/
│   │   └── style.css    # Main stylesheet
│   └── js/
│       └── validation.js # Form validation
├── includes/            # PHP includes
│   └── config.php       # Database configuration
├── Dockerfile           # Docker configuration for PHP/Apache
├── docker-compose.yml   # Docker Compose configuration
├── init.sql             # Database initialization
└── README.md            # This file
```

## Pages

### Public Pages (Accessible to all)
1. **Home** - View all listings
2. **Login** - User login
3. **Register** - Create account

### Protected Pages (Login required)
4. **Dashboard** - Manage your listings
5. **Create Listing** - Post new item
6. **Edit Listing** - Update your listing
7. **Delete Listing** - Remove your listing

## Getting Started

### Prerequisites

- Docker Desktop installed
- Docker Compose installed

### Installation

1. Navigate to the project directory:
```bash
cd /home/motaphe/code/classes/blop/WebDev/MiniMart
```

2. Start the application:
```bash
docker-compose up -d
```

3. Wait for the containers to start (this may take a minute on first run)

4. Access the application:
   - **MiniMart**: http://localhost:9090
   - **phpMyAdmin**: http://localhost:9091

### Stopping the Application

```bash
docker-compose down
```

### Removing All Data

```bash
docker-compose down -v
```

## Ports Used

- **9090**: MiniMart web application
- **9091**: phpMyAdmin (database management)
- **3307**: MySQL database (host port)

These ports are chosen to avoid conflicts with common services.

## Database Credentials

- **Host**: db (or localhost:3307 from host machine)
- **Database**: minimart
- **User**: minimart_user
- **Password**: minimart_password
- **Root Password**: root_password

## Usage

1. **Register** a new account
2. **Login** with your credentials
3. **Post items** for sale with title, description, price, and photo
4. **View all listings** on the homepage
5. **Manage your listings** from the dashboard
6. **Edit or delete** your own listings
7. **Logout** when done