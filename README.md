# Student CRUD API — CIC 221 Final Exam
## By: [Your Name Here]

---

## 📁 Project Structure

```
crud_api/
├── index.php              ← API entry point / router
├── setup.sql              ← Run this in phpMyAdmin first!
├── config/
│   └── database.php       ← DB connection settings
├── api/
│   └── students.php       ← Full CRUD logic
└── frontend/
    └── index.html         ← Frontend UI
```

---

## 🚀 Setup Instructions (XAMPP)

### Step 1 — Place in htdocs
Copy the entire `crud_api` folder into:
```
C:\xampp\htdocs\crud_api
```

### Step 2 — Start XAMPP
- Open XAMPP Control Panel
- Start **Apache** and **MySQL**

### Step 3 — Create the Database
1. Open browser → go to `http://localhost/phpmyadmin`
2. Click the **SQL** tab
3. Copy and paste the contents of `setup.sql`
4. Click **Go**

### Step 4 — Open the App
- **Frontend:** `http://localhost/crud_api/frontend/index.html`
- **API directly:** `http://localhost/crud_api/index.php/api/students`

---

## 🔌 API Endpoints

| Method | URL | Description |
|--------|-----|-------------|
| GET | `/api/students` | Get all students |
| GET | `/api/students/{id}` | Get one student |
| POST | `/api/students` | Create student |
| PUT | `/api/students/{id}` | Update student |
| DELETE | `/api/students/{id}` | Delete student |

### POST / PUT Request Body (JSON)
```json
{
  "name": "Juan Dela Cruz",
  "email": "juan@email.com",
  "course": "BS Computer Science",
  "year_level": 3
}
```

---

## 🧪 Test the API (browser or Postman)

**Get all students:**
```
GET http://localhost/crud_api/index.php/api/students
```

**Get one student:**
```
GET http://localhost/crud_api/index.php/api/students/1
```

**Create student:**
```
POST http://localhost/crud_api/index.php/api/students
Body: { "name":"...", "email":"...", "course":"...", "year_level":1 }
```

**Update student:**
```
PUT http://localhost/crud_api/index.php/api/students/1
Body: { "name":"...", "email":"...", "course":"...", "year_level":2 }
```

**Delete student:**
```
DELETE http://localhost/crud_api/index.php/api/students/1
```

---

## ✅ Features
- Full CRUD (Create, Read, Update, Delete)
- MySQL database via XAMPP
- Input validation & error handling
- Duplicate email detection
- JSON responses with HTTP status codes
- CORS enabled for frontend connection
- Frontend UI connected to API
