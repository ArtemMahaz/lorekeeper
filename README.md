# 📜 Lorekeeper CMS (Worldbuilding & Lore Archive)

**Lorekeeper** is a custom Content Management System (CMS) built with Laravel. It is designed for authors, worldbuilders, and game designers to structure fictional universes, manage character relationships, and document historical locations with deep relational mapping.

## 🚀 Business Value & Purpose

Creating massive fictional worlds (like the historical Zhytomyr universe featuring characters such as Bozhena, Zhorzh, Andriy Umanets, and Valeriy Horobets) requires more than just text documents. It requires a relational database to track who is where, who is allied with whom, and what events occurred in which locations.

Lorekeeper solves this by providing a structured, API-ready backend and an intuitive UI to manage complex lore elements.

## 🛠️ Tech Stack & Architecture

- **Framework:** Laravel 11 (PHP 8.2+)
- **Database:** SQLite (Default, easy setup) / PostgreSQL (Production ready)
- **Architecture:** MVC (Model-View-Controller)
- **Frontend:** Laravel Blade + Vanilla CSS (Custom styling)
- **Routing:** Standard Laravel Web Routes (`routes/web.php`)

## 🏗️ Core Features (MVP)

- **Character Management:** Create, read, and manage character profiles (Name, Alias, Status, Biography)
- **Database Migrations:** Structured schema for characters with defined data types and default values
- **Eloquent ORM:** Clean, object-oriented database interactions
- **Mass Assignment Protection:** Secure data handling using `$fillable` attributes

## 🗄️ Database Schema

### `characters` table

| Column | Type | Constraints | Description |
|--------|------|-------------|-------------|
| `id` | BigInt | Primary Key, Auto-increment | Unique identifier |
| `first_name` | String | Required | Character's first name |
| `last_name` | String | Nullable | Character's family name |
| `alias` | String | Nullable | Nickname or title |
| `biography` | Text | Nullable | Detailed backstory |
| `status` | Enum | Default: 'alive' | Current state (alive, deceased, missing) |
| `timestamps` | Timestamp | Auto-managed | `created_at` and `updated_at` |

## 💻 Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/ArtemMahaz/lorekeeper.git
cd lorekeeper
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

> **Note:** Ensure `DB_CONNECTION=sqlite` is set in your `.env` file

### 4. Run Database Migrations

```bash
php artisan migrate
```

### 5. Start the Local Development Server

```bash
php artisan serve
```

Visit **http://127.0.0.1:8000/characters** to view the application.

## 🔮 Roadmap (Future Features)

- [ ] **Locations Module:** Many-to-Many relationships mapping characters to specific places
- [ ] **Relationships Module:** Self-referencing relationships (Allies, Enemies, Relatives)
- [ ] **Media Uploads:** Attaching character portraits using Laravel Storage
- [ ] **Authentication:** Laravel Breeze integration for admin-only access

---

## 📝 Contributing

Contributions are welcome! Please feel free to submit pull requests or open issues to help improve Lorekeeper.

## 📄 License

This project is open source and available under the MIT License.

---

**Created with ✨ for worldbuilders everywhere**
