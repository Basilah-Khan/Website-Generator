# AI Website Builder 🚀

An intelligent, Laravel-powered website generator that transforms business ideas into professional landing pages instantly.

## 🛠 Features

- **AI-Powered Generation**: Instantly generate website titles, taglines, "About" sections, and service lists based on simple business descriptions.
- **Smart Theming**: Automatically selects templates (Modern, Dark, Corporate) and color palettes based on business type and user preferences.
- **Daily Generation Limits**: Built-in usage management allowing up to 5 AI generations per user per day.
- **Website Management**: Full CRUD operations for managing generated websites via a clean Dashboard.
- **Integrated Chat Interface**: A conversational UI for interacting with the AI builder.
- **Export & Preview**: Instant live preview of generated sites and standalone HTML download functionality.
- **RESTful API**: Comprehensive API endpoints with Sanctum authentication for external integrations.
- **History Tracking**: Complete logs of AI prompts and responses for every generation.

## 💻 Tech Stack

- **Framework**: [Laravel 11](https://laravel.com)
- **Frontend**: [Bootstrap 5](https://getbootstrap.com), [Vite](https://vitejs.dev)
- **Authentication**: [Laravel Sanctum](https://laravel.com/docs/sanctum)
- **Service Layer**: Custom `AiGeneratorService` for intelligent content parsing.

## 🚀 Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Node.js & NPM
- SQLite (or MySQL/PostgreSQL)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/Basilah-Khan/Website-Generator.git
   cd Website-Generator
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install JS dependencies**
   ```bash
   npm install
   ```

4. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Note: Ensure your database connection is configured in `.env` (Default is SQLite).*

5. **Run Migrations**
   ```bash
   php artisan migrate
   ```

6. **Start the Application**
   ```bash
   # In terminal 1
   php artisan serve

   # In terminal 2
   npm run dev
   ```

## 📡 API Overview

The project provides a robust API for managing websites and tracking AI usage.

### Authentication
| Method | Endpoint | Description |
| :--- | :--- | :--- |
| POST | `/api/auth/register` | Register a new account |
| POST | `/api/auth/login` | Login and receive Sanctum token |
| GET | `/api/auth/me` | Get current user details |

### Websites & AI
| Method | Endpoint | Description |
| :--- | :--- | :--- |
| GET | `/api/websites` | List all user websites |
| POST | `/api/websites` | Generate a new website via AI |
| GET | `/api/websites/{id}` | View website details |
| GET | `/api/ai-logs` | View all AI generation history |

## 📝 Usage

1. **Register/Login**: Start by creating an account.
2. **Dashboard**: Navigate to the dashboard to see your current websites.
3. **Generate**: Use the Chat interface to describe your business (e.g., *"I want a modern gym website with a dark theme"*).
4. **Download**: Once generated, preview your site or download the source code as a standalone HTML file.

## 📄 In case of any failure 
- import the website_generation.sql to Mysql Workbench
