# Event Management System

A comprehensive Symfony application for managing events and venues with web CRUD interfaces and a JWT-protected REST API.

## Features

- **Venue Management**: Create, read, update, and delete venues
- **Event Management**: Create, read, update, and delete events
- **Relationship Management**: Events are linked to venues
- **User Authentication**: Register and login system
- **JWT API**: Secure REST API with JWT token authentication
- **sample Data**: Pre-loaded sample data for testing
- **Web Interface**: Clean Bootstrap-based UI for managing data

## Tech Stack

- **Framework**: Symfony 7.4
- **Database**: MySQL 8.0 (Docker)
- **API**: API Platform
- **Authentication**: Lexik JWT Authentication Bundle
- **Database ORM**: Doctrine ORM
- **UI**: Bootstrap 5

## Project Structure

```
event_management/
├── src/
│   ├── Controller/          # All route controllers
│   │   ├── HomeController.php
│   │   ├── LoginController.php
│   │   ├── RegisterController.php
│   │   ├── VenueController.php
│   │   ├── EventController.php
│   │   └── ApiAuthController.php
│   ├── Entity/              # Database entities
│   │   ├── User.php
│   │   ├── Venue.php
│   │   └── Event.php
│   ├── Repository/          # Database repositories
│   │   ├── UserRepository.php
│   │   ├── VenueRepository.php
│   │   └── EventRepository.php
│   └── DataFixtures/        # Sample data
│       └── AppFixtures.php
├── templates/               # Twig templates
│   ├── base.html.twig       # Base template with navigation
│   ├── home.html.twig
│   ├── login.html.twig
│   ├── register.html.twig
│   ├── venue/               # Venue templates
│   │   ├── index.html.twig
│   │   ├── form.html.twig
│   │   └── show.html.twig
│   └── event/               # Event templates
│       ├── index.html.twig
│       ├── form.html.twig
│       └── show.html.twig
├── config/
│   ├── routes.yaml
│   ├── packages/
│   │   ├── security.yaml
│   │   ├── api_platform.yaml
│   │   └── lexik_jwt_authentication.yaml
│   └── jwt/                 # JWT keys
│       ├── private.pem
│       └── public.pem
├── docker-compose.yaml
└── .env                     # Environment variables
```

## Entities

### User
- **Fields**: id, email, firstName, lastName, password, roles
- **Relationships**: None
- **Purpose**: User authentication and authorization

### Venue
- **Fields**: id, name, address, capacity
- **Relationships**: One-to-Many with Event
- **Purpose**: Represents event venues/locations

### Event
- **Fields**: id, title, description, startDate, endDate, price, maxAttendees, status
- **Relationships**: Many-to-One with Venue
- **Purpose**: Represents events tied to venues

## Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Docker & Docker Compose
- OpenSSL (for JWT keys)

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd event_management
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Start Docker containers**
   ```bash
   docker compose up -d
   ```

4. **Run migrations**
   ```bash
   php bin/console doctrine:migrations:migrate --no-interaction
   ```

5. **Load sample data**
   ```bash
   php bin/console doctrine:fixtures:load --no-interaction
   ```

6. **Start Symfony server** (in a new terminal)
   ```bash
   symfony server:start
   ```

The application will be available at `http://localhost:8000`

## API Endpoints

### Authentication

**Register User**
```
POST /api/register
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password123",
  "firstName": "John",
  "lastName": "Doe"
}
```

**Login (Get JWT Token)**
```
POST /api/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password123"
}
```

Response:
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbG..."
}
```

### Venues API

**Get All Venues**
```
GET /api/venues
Authorization: Bearer {token}
```

**Get Single Venue**
```
GET /api/venues/{id}
Authorization: Bearer {token}
```

**Create Venue**
```
POST /api/venues
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Grand Hall",
  "address": "123 Main St",
  "capacity": 500
}
```

**Update Venue**
```
PUT /api/venues/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Updated Hall",
  "address": "456 Oak Ave",
  "capacity": 600
}
```

**Delete Venue**
```
DELETE /api/venues/{id}
Authorization: Bearer {token}
```

### Events API

**Get All Events**
```
GET /api/events
Authorization: Bearer {token}
```

**Get Single Event**
```
GET /api/events/{id}
Authorization: Bearer {token}
```

**Create Event**
```
POST /api/events
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Tech Conference",
  "description": "Annual technology conference",
  "startDate": "2026-03-15T09:00:00",
  "endDate": "2026-03-15T17:00:00",
  "price": 99.99,
  "maxAttendees": 500,
  "status": "scheduled",
  "venue": "/api/venues/1"
}
```

**Update Event**
```
PUT /api/events/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "title": "Updated Title",
  ...
}
```

**Delete Event**
```
DELETE /api/events/{id}
Authorization: Bearer {token}
```

### Users API

**Get All Users**
```
GET /api/users
Authorization: Bearer {token}
```

**Get Single User**
```
GET /api/users/{id}
Authorization: Bearer {token}
```

## Web Interface

### Available Routes

| Route | Method | Description |
|-------|--------|-------------|
| `/` | GET | Home page |
| `/login` | GET, POST | Login form |
| `/register` | GET, POST | Registration form |
| `/logout` | GET | Logout |
| `/venues` | GET | List all venues |
| `/venues/new` | GET, POST | Create new venue |
| `/venues/{id}` | GET | View venue details |
| `/venues/{id}/edit` | GET, POST | Edit venue |
| `/venues/{id}` | POST | Delete venue |
| `/events` | GET | List all events |
| `/events/new` | GET, POST | Create new event |
| `/events/{id}` | GET | View event details |
| `/events/{id}/edit` | GET, POST | Edit event |
| `/events/{id}` | POST | Delete event |

## Sample Data

The application comes with pre-loaded sample data:

**Users:**
- john@example.com (password: password123)
- jane@example.com (password: password123)
- admin@example.com (password: admin123) - Admin role

**Venues:**
- Grand Central Hall
- Riverside Convention Center
- Museum of Modern Art
- Tech Park Auditorium

**Events:**
- Annual Tech Conference 2026
- Spring Art Exhibition Opening
- Business Networking Summit
- World Music Festival
- Charity Gala Dinner
- Product Launch: NextGen Solutions

## JWT Token Configuration

JWT tokens are automatically configured with:
- **TTL**: 1 hour (3600 seconds)
- **Algorithm**: RS256 (RSA)
- **Keys**: Stored in `config/jwt/` directory

To regenerate JWT keys:
```bash
cd config/jwt
openssl genrsa -out private.pem -aes256 -passout pass:symfony_jwt_secret 4096
openssl rsa -in private.pem -passin pass:symfony_jwt_secret -pubout -out public.pem
```

## Database

MySQL is running in Docker on port 3307. Access phpMyAdmin at `http://localhost:8080`

**Credentials:**
- Host: mysql
- User: test_user
- Password: test_password
- Database: event_mgt_db

## Security Features

- Password hashing using BCRYPT
- CSRF token protection on forms
- JWT token-based API authentication
- Role-based access control (ROLE_USER, ROLE_ADMIN)
- Secure password reset capability
- SQL injection protection via Doctrine ORM

## API Documentation

Full API documentation is available at `/api/docs` when the server is running.

## Troubleshooting

**Database Connection Issues**
```bash
# Check Docker status
docker compose ps

# View MySQL logs
docker compose logs mysql

# Restart containers
docker compose restart
```

**Migration Issues**
```bash
# Check migration status
php bin/console doctrine:migrations:status

# Rollback migrations
php bin/console doctrine:migrations:migrate --down
```

**Cache Issues**
```bash
# Clear all caches
php bin/console cache:clear

# Warm up cache
php bin/console cache:warmup
```

## Testing the API with cURL

```bash
# Register a new user
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "test123",
    "firstName": "Test",
    "lastName": "User"
  }'

# Login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "password123"
  }'

# Get all venues (replace TOKEN with actual JWT token)
curl -X GET http://localhost:8000/api/venues \
  -H "Authorization: Bearer TOKEN"

# Create a venue
curl -X POST http://localhost:8000/api/venues \
  -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "New Venue",
    "address": "123 Street",
    "capacity": 300
  }'
```

## Development

### Creating Migrations

```bash
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
```

### Running Tests

```bash
php bin/phpunit
```

### Debugging

Enable the Symfony debugger:
```bash
# View debug information in browser
http://localhost:8000/_profiler/
```

## Performance Optimization

For production:
1. Build production Docker images
2. Enable response caching
3. Optimize database queries
4. Use Redis for session storage
5. Enable gzip compression

## License

This project is open source and available under the MIT License.

## Support

For issues or questions, please contact the development team or create an issue in the repository.
# Web_Development_2_Activity_Event_Management_System
# Web_Development_2_Activity_Event_Management_System
# Web_Development_2_Activity_Event_Management_System
