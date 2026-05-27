# 🎓 Students CRUD API

A RESTful CRUD API built with **PHP** and **SQLite** for managing student records.

---

## 📁 Project Structure

```
students-api/
├── index.php           # Main router / entry point
├── .htaccess           # URL rewriting (Apache)
├── seed.php            # Sample data seeder
├── config/
│   └── database.php    # SQLite connection & schema init
├── api/
│   └── students.php    # Students CRUD controller
└── database/
    └── students.db     # Auto-created by the app (SQLite file)
```

---

## ⚙️ Requirements

- PHP 8.0 or higher
- PHP `pdo_sqlite` extension enabled (enabled by default in most installs)
- Apache with `mod_rewrite` **or** PHP's built-in development server

---

## 🚀 Setup & Run

### Option A — PHP Built-in Server (easiest for local dev)

```bash
# Clone the repo
git clone https://github.com/YOUR_USERNAME/students-api.git
cd students-api

# Start the server
php -S localhost:8000

# (Optional) Seed sample data
php seed.php
```

Then open: `http://localhost:8000`

### Option B — Apache / XAMPP / WAMP

1. Clone or copy the project into your web server's root (e.g. `htdocs/students-api`).
2. Make sure `mod_rewrite` is enabled.
3. Visit `http://localhost/students-api/`.

---

## 📡 API Endpoints

Base URL: `http://localhost:8000`

| Method | Endpoint              | Description           |
|--------|-----------------------|-----------------------|
| GET    | `/students`           | Get all students      |
| GET    | `/students/{id}`      | Get a single student  |
| POST   | `/students`           | Create a student      |
| PUT    | `/students/{id}`      | Update a student      |
| DELETE | `/students/{id}`      | Delete a student      |

### Query Parameters (GET /students)

| Param    | Description                        | Example            |
|----------|------------------------------------|--------------------|
| `search` | Search by name or email            | `?search=maria`    |
| `course` | Filter by exact course name        | `?course=Computer Science` |
| `year`   | Filter by year level (1–6)         | `?year=2`          |

---

## 📋 Request & Response Examples

### ✅ Create a Student — `POST /students`

**Request Body:**
```json
{
  "name":   "Maria Santos",
  "email":  "maria@email.com",
  "course": "Computer Science",
  "year":   2,
  "gpa":    3.8
}
```

**Response `201 Created`:**
```json
{
  "success": true,
  "message": "Student created successfully",
  "data": {
    "id":         1,
    "name":       "Maria Santos",
    "email":      "maria@email.com",
    "course":     "Computer Science",
    "year":       2,
    "gpa":        3.8,
    "created_at": "2025-01-01 12:00:00",
    "updated_at": "2025-01-01 12:00:00"
  }
}
```

---

### 📄 Get All Students — `GET /students`

**Response `200 OK`:**
```json
{
  "success": true,
  "count":   1,
  "data": [ { ... } ]
}
```

---

### 🔍 Get One Student — `GET /students/1`

**Response `200 OK`:**
```json
{
  "success": true,
  "data": { "id": 1, "name": "Maria Santos", ... }
}
```

---

### ✏️ Update a Student — `PUT /students/1`

**Request Body:** _(same fields as POST — all required)_

**Response `200 OK`:**
```json
{
  "success": true,
  "message": "Student updated successfully",
  "data": { ... }
}
```

---

### 🗑️ Delete a Student — `DELETE /students/1`

**Response `200 OK`:**
```json
{
  "success": true,
  "message": "Student 'Maria Santos' deleted successfully"
}
```

---

## 🧪 Testing with cURL

```bash
# Get all students
curl http://localhost:8000/students

# Get one student
curl http://localhost:8000/students/1

# Search students
curl "http://localhost:8000/students?search=maria&year=2"

# Create
curl -X POST http://localhost:8000/students \
  -H "Content-Type: application/json" \
  -d '{"name":"Juan Dela Cruz","email":"juan@email.com","course":"IT","year":1,"gpa":3.2}'

# Update
curl -X PUT http://localhost:8000/students/1 \
  -H "Content-Type: application/json" \
  -d '{"name":"Juan Dela Cruz","email":"juan@email.com","course":"CS","year":2,"gpa":3.5}'

# Delete
curl -X DELETE http://localhost:8000/students/1
```

---

## 🗄️ Database Schema

```sql
CREATE TABLE students (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    name       TEXT    NOT NULL,
    email      TEXT    NOT NULL UNIQUE,
    course     TEXT    NOT NULL,
    year       INTEGER NOT NULL CHECK(year BETWEEN 1 AND 6),
    gpa        REAL    CHECK(gpa BETWEEN 0.0 AND 4.0),
    created_at TEXT    DEFAULT (datetime('now')),
    updated_at TEXT    DEFAULT (datetime('now'))
);
```

The database file (`database/students.db`) is **created automatically** on first run — no manual setup needed.

---

## 📌 Field Validation Rules

| Field    | Rules                                            |
|----------|--------------------------------------------------|
| `name`   | Required, non-empty string                       |
| `email`  | Required, must be a valid email, must be unique  |
| `course` | Required, non-empty string                       |
| `year`   | Required, integer between 1 and 6                |
| `gpa`    | Optional, decimal between 0.0 and 4.0            |

---

## 👤 Author

Built as a final exam project demonstrating PHP REST API development with SQLite.
