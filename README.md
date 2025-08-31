# Task Management System - Laravel 11

A complete Task Management System built with Laravel 11, featuring user authentication, role-based access control, and comprehensive task management capabilities.

## Features

- **User Authentication**: Register, login, logout using Laravel Breeze API with Sanctum
- **Role-based Access Control**: Admin and User roles with different permissions
- **Task Management**: Full CRUD operations for tasks
- **Advanced Filtering**: Search, filter by status, due date, and pagination
- **API-First Design**: RESTful API endpoints with JSON responses
- **Security**: Middleware and policies for proper authorization

## Requirements

- PHP 8.2+
- Composer
- SQLite (or MySQL/PostgreSQL)
- Laravel 11

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd task-manager
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Start the server**
   ```bash
   php artisan serve
   ```

## Demo Accounts

After running the seeder, you'll have access to these demo accounts:

### Admin User
- **Email**: `admin@example.com`
- **Password**: `password`
- **Role**: Admin (full access to all features)

### Regular Users
- **Email**: Any email from the seeded users
- **Password**: `password`
- **Role**: User (limited access)

## API Endpoints

### Authentication
- `POST /api/register` - User registration
- `POST /api/login` - User login
- `POST /api/logout` - User logout (requires auth)
- `GET /api/user` - Get authenticated user info

### Tasks
- `GET /api/tasks` - List tasks (with filters and pagination)
- `POST /api/tasks` - Create a new task
- `GET /api/tasks/{id}` - Get task details
- `PUT /api/tasks/{id}` - Update task
- `DELETE /api/tasks/{id}` - Delete task (admin only)
- `PATCH /api/tasks/{id}/reassign` - Reassign task (admin only)

### Users
- `GET /api/users` - Get all users for task assignment

## API Usage Examples

### 1. Register a new user
```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password",
    "password_confirmation": "password"
  }'
```

### 2. Login
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password"
  }'
```

### 3. Create a task (requires auth token)
```bash
curl -X POST http://localhost:8000/api/tasks \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Complete project documentation",
    "description": "Write comprehensive documentation for the project",
    "assigned_to": 2,
    "due_date": "2024-01-15"
  }'
```

### 4. List tasks with filters
```bash
curl -X GET "http://localhost:8000/api/tasks?status=pending&search=documentation&per_page=10" \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Task Status Values

- `pending` - Task is waiting to be started
- `in-progress` - Task is currently being worked on
- `completed` - Task has been finished

## User Roles & Permissions

### Admin Users
- View all tasks
- Create tasks
- Update any task
- Delete tasks
- Reassign tasks to other users
- Access to all API endpoints

### Regular Users
- View only their assigned tasks and created tasks
- Create tasks
- Update only their assigned tasks (limited to status changes)
- Cannot delete tasks
- Cannot reassign tasks

## Filtering & Pagination

### Available Filters
- `status` - Filter by task status
- `due_date` - Filter by due date
- `search` - Search in title and description
- `sort_by` - Sort field (default: created_at)
- `sort_order` - Sort direction (asc/desc, default: desc)
- `per_page` - Items per page (default: 15)

### Example Filters
```
GET /api/tasks?status=pending&search=urgent&sort_by=due_date&sort_order=asc&per_page=20
```

## Database Schema

### Users Table
- `id` - Primary key
- `name` - User's full name
- `email` - Unique email address
- `password` - Hashed password
- `role` - User role (admin/user)
- `email_verified_at` - Email verification timestamp
- `created_at`, `updated_at` - Timestamps

### Tasks Table
- `id` - Primary key
- `title` - Task title
- `description` - Task description
- `assigned_to` - Foreign key to users table
- `created_by` - Foreign key to users table
- `status` - Task status (pending/in-progress/completed)
- `due_date` - Task due date
- `created_at`, `updated_at` - Timestamps

## Testing

Run the test suite:
```bash
php artisan test
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support, please open an issue in the GitHub repository or contact the development team.
"# task_manager_laravel" 
