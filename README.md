# 🌟 WriteHub – Multi-User Blog & Content Platform

**WriteHub** is a modern, multi-user blog and content platform built with **Laravel** for the backend and a mobile-friendly frontend. Writers can create and share articles, readers can interact with content, and admins can manage the platform. The design invites users to “Read me!” with elegant typography, soft colors, and smooth interactions.

---

## 🚀 Features

### Core Features
- **User Authentication & Profiles**
  - Register & login via email or social accounts (Google/GitHub)
  - Profile page with avatar, bio, and social links
  - Role-based access: Admin, Author, Reader

- **Content Management**
  - Authors can create, edit, delete, and publish articles
  - Markdown/WYSIWYG editor with preview
  - Categories & tags
  - Draft & scheduled publishing

- **Reader Interaction**
  - Like, comment, and share articles
  - Bookmark articles for later reading
  - Related posts & reading time estimate

- **Admin Dashboard**
  - Manage users, articles, comments, categories
  - Analytics: most read articles, active authors, trending tags

- **Search & Filters**
  - Full-text search powered by **Laravel Scout + Meilisearch**
  - Filter by category, tag, or author

- **Notifications**
  - Email and in-app notifications for followers, comments, etc.

- **Mobile App**
  - API-based backend for Flutter/React Native app
  - Offline reading supported

### Optional Enhancements
- Dark mode toggle
- SEO-friendly meta fields
- Social sharing (Twitter, Facebook, LinkedIn)
- Premium content monetization via Stripe (Laravel Cashier)

---

## 🏗️ Project Structure
```bash
WriteHub/
├── backend/                    # Laravel backend
│   ├── app/
│   │   ├── Models/             # Article, User, Comment, Tag, Category
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── Web/       # Web controllers for Blade views
│   │   │   │   └── Api/       # API controllers for mobile/frontend
│   │   │   ├── Middleware/
│   │   │   └── Requests/      # Form request validations
│   │   ├── Policies/           # Authorization policies
│   │   └── Services/           # Business logic (search, notifications)
│   │
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   │
│   ├── resources/
│   │   ├── views/              # Blade templates for web
│   │   ├── css/
│   │   ├── js/
│   │   └── img/
│   │
│   ├── routes/
│   │   ├── web.php
│   │   └── api.php
│   │
│   └── composer.json
│
├── mobile/                     # Flutter or React Native frontend
│   ├── lib/ or src/
│   │   ├── screens/            # Home, Article, Profile, Login, etc.
│   │   ├── components/         # Reusable UI components
│   │   └── services/           # API service calls
│   │
│   └── assets/                 # Images, fonts, icons
│
└── README.md

```
---

## 🎨 Design Guidelines

- **Look & Feel:** Minimalist, elegant, focused on readability
- **Typography:** 
  - Serif or humanist font for article text (e.g., *Merriweather*)
  - Clean sans-serif for UI (e.g., *Inter*)
- **Color Palette:** Soft whites & grays for background, bold accent colors for CTA buttons
- **Web Layout:**
  - Home: grid of featured articles, trending tags sidebar
  - Article page: large hero title, author info, social sharing, comments
- **Mobile Layout:**
  - Bottom navigation: Home, Explore, Bookmarks, Profile
  - Pull-to-refresh feed, smooth card animations
- **Interaction:** Subtle hover effects, sticky “Start Reading” button, smooth page transitions

---

## ⚡ Tech Stack

- **Backend:** Laravel 11, MySQL/PostgreSQL, Laravel Scout, Cashier
- **Frontend (Web):** Blade + Tailwind CSS or Inertia.js + Vue/React
- **Mobile:** Flutter or React Native
- **Others:** Laravel Sanctum for API auth, Meilisearch for search, Horizon for queues

---

## 🛠️ Installation

1. Clone the repository:
```bash
git clone https://github.com/your-username/writehub.git
cd writehub/backend
Install dependencies:

composer install
npm install && npm run dev
Configure .env file:

env
APP_NAME=WriteHub
APP_URL=http://localhost
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=writehub
DB_USERNAME=root
DB_PASSWORD=
Run migrations & seeders:

php artisan migrate --seed
Serve the application:

php artisan serve
For mobile app, navigate to /mobile and follow Flutter or React Native setup instructions.
