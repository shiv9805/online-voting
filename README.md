Perfect 👍 — here’s a clean and professional **`README.md`** for your Laravel Voting System project.
It includes setup instructions, folder structure, and all important links for both voters and admins.

---

## 🗳️ Laravel Online Voting System

A simple Laravel-based online voting application where:

* Public users can **vote once** for a candidate using their email.
* Admins can **manage candidates** (create, edit, delete, view votes).
* Secure login for both **admin** and **voter** users.

---

## 🚀 Features

✅ Public voting system — each email can vote only once.
✅ Admin dashboard — manage candidates easily.
✅ Secure authentication for admin.
✅ Flash messages for feedback (success/error).
✅ Clean & modern UI using CSS.
✅ Organized folder structure.

---

## 📁 Folder Structure

```
resources/
└── views/
    ├── vote/
    │   └── index.blade.php        # Public voting page
    └── admin/
        ├── candidates/
        │   ├── index.blade.php    # Manage candidates
        │   ├── create.blade.php   # Add candidate
        │   ├── edit.blade.php     # Edit candidate
        └── login.blade.php        # Admin login
```

Controllers:

```
app/
└── Http/
    └── Controllers/
        ├── VotingController.php
        └── Admin/
            ├── CandidateController.php
            └── LoginController.php
```

---

## ⚙️ Installation

### 1️⃣ Clone the Repository

```bash
git clone //
cd laravel-voting-system
```

### 2️⃣ Install Dependencies

```bash
composer install
npm install
npm run dev
```

### 3️⃣ Set Up Environment

Copy the `.env` file and update your database details:

```bash
cp .env.example .env
```

Then generate the app key:

```bash
php artisan key:generate
```

### 4️⃣ Run Migrations

```bash
php artisan migrate
```

If you have seeders for default admin:

```bash
php artisan db:seed
```

### 5️⃣ Start the Server

```bash
php artisan serve
```

---

## 🌐 Application URLs

| Role                  | Page                 | URL                                                                              |
| --------------------- | -------------------- | -------------------------------------------------------------------------------- |
| 🏠 Home / Voting Page | Public voting list   | [http://127.0.0.1:8000/](http://127.0.0.1:8000/)                                 |
| ✉️ Voter Login        | Login for voters     | [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)                       |
| 🗳️ Submit Vote       | Vote submission      | [http://127.0.0.1:8000/vote](http://127.0.0.1:8000/vote)                         |
| 👨‍💼 Admin Login     | Admin authentication | [http://127.0.0.1:8000/admin/login](http://127.0.0.1:8000/admin/login)           |
| 🧾 Manage Candidates  | Admin dashboard      | [http://127.0.0.1:8000/admin/candidates](http://127.0.0.1:8000/admin/candidates) |

---

## 🔑 Default Admin Credentials (if seeded)

```
Email: admin@example.com
Password: admin123
```

*(You can modify these in `database/seeders/AdminSeeder.php` or the database.)*

---

## 🧩 Middleware Used

| Middleware | Description                                |
| ---------- | ------------------------------------------ |
| `admin`    | Protects admin routes                      |
| `voter`    | Ensures voter session exists before voting |

---

## 🛠️ Artisan Commands Summary

| Command                    | Description        |
| -------------------------- | ------------------ |
| `php artisan serve`        | Start local server |
| `php artisan migrate`      | Run migrations     |
| `php artisan route:clear`  | Clear route cache  |
| `php artisan cache:clear`  | Clear app cache    |
| `php artisan config:clear` | Clear config cache |

---

## 🧑‍💻 Contributing

Pull requests are welcome!
If you’d like to improve the design, add features, or fix bugs, please fork the repo and submit a PR.

---

## 🪪 License

This project is open-source under the [MIT License](LICENSE).

---




