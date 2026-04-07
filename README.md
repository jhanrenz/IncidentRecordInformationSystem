# Incident Record Information System (IRIS)

## Overview

The **Incident Record Information System (IRIS)** is an API-first backend application designed to manage, track, and analyze incident records efficiently. It provides role-based access for **Admin** and **Client/User** accounts, ensuring secure and structured data handling.

This system is ideal for organizations that need centralized incident reporting, monitoring, and data-driven decision-making.

---

## Key Features

### 🔐 Authentication & Authorization

* Secure user registration and login
* Role-based access control (Admin & Client/User)
* Admin approval required for new user registrations

### 👤 Admin Capabilities

* Approve or reject client/user registrations
* Manage incident categories (create, update, delete)
* View all incident records across the system
* Filter incidents based on various criteria
* Export incident data to PDF

### 🙋 Client/User Capabilities

* Create, update, and delete their own incident records
* View only their submitted incidents (data ownership enforced)
* Filter personal incident records
* Export their incident data to PDF

### 📊 Incident Management

* Categorized incident tracking
* Advanced filtering options (e.g., date, category, status)
* Structured data storage for reporting and analytics

### 📄 Export Functionality

* Generate PDF reports for incidents
* Separate export scopes for Admin (global) and Client/User (personal)

---

## System Architecture

This project follows an **API-first architecture**, meaning:

* Backend is fully decoupled from the frontend
* RESTful API endpoints handle all operations
* Can be integrated with web, mobile, or third-party applications

---

## Roles & Permissions

| Feature               | Admin | Client/User |
| --------------------- | ----- | ----------- |
| Approve registrations | ✅     | ❌           |
| Manage categories     | ✅     | ❌           |
| View all incidents    | ✅     | ❌           |
| Manage own incidents  | ❌     | ✅           |
| Filter incidents      | ✅     | ✅           |
| Export to PDF         | ✅     | ✅           |

---

## API Routes

### 🔐 Authentication

* `POST /api/register` — Register new user (pending approval)
* `POST /api/client/login` — Client login
* `POST /api/admin/login` — Admin login
* `POST /api/logout` — Logout (auth required)
* `GET /api/user` — Get authenticated user

### ✅ Client Verification (Admin)

* `GET /api/clients` — List all clients
* `PATCH /api/clients/{client}` — Verify client

### 📂 Categories

* `GET /api/public/categories` — Public category list

**Admin Only:**

* `GET /api/categories`
* `POST /api/categories`
* `GET /api/category/{category}`
* `PATCH /api/categories/{category}`
* `DELETE /api/categories/{category}`
* `PATCH /api/categories/{category}/restore`
* `DELETE /api/categories/{category}/force`

### 📋 Incidents (Client/User)

* `GET /api/incidents`
* `POST /api/incidents`
* `GET /api/incidents/{incident}`
* `PATCH /api/incidents/{incident}`
* `DELETE /api/incidents/{incident}`
* `PATCH /api/incidents/{incident}/restore`
* `DELETE /api/incidents/{incident}/force`
* `GET /api/incidents/export-pdf` — Export incidents to PDF

### 📊 Client Dashboard

* `GET /api/dashboard`
* `POST /api/dashboard/export-pdf`

### 🛠️ Admin

* `GET /api/admin/incidents` — View all incidents

### 📊 Admin Dashboard

* `GET /api/admin/dashboard`
* `POST /api/admin/dashboard/export-pdf`

---

## Data Ownership Rules

* **Client/User** can only access their own data
* **Admin** has full visibility across all records
* Strict access control ensures data privacy and security

---

## Tech Stack

### Backend

* Laravel (API-first architecture)
* Laravel Sanctum (authentication)
* RESTful API design

### PDF Generation

* DOMPDF (laravel-dompdf) for exporting incident reports

### Database

* MySQL / PostgreSQL / SQL Server

### Tools

* Git & GitHub
* Postman (API testing)

---

## Use Case Scenario

1. A user registers in the system
2. Admin reviews and approves the account
3. User logs in and submits incident records
4. User filters and exports their data as needed
5. Admin monitors all incidents and generates reports

---

## Project Status

The system is currently under active development. The developer is continuously improving the user interface (UI) and adding new features to enhance usability and functionality.

---

## License

This project is for academic and/or organizational use. License may vary depending on implementation.

---

## Author

Developed as part of a system for managing incident records with an API-first approach.
