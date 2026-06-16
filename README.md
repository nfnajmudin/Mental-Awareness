# MentalAwareness (MindMate)

MentalAwareness (MindMate) is a web-based mental health awareness and self-assessment platform developed using Laravel. The system aims to help users better understand their mental well-being through self-assessment, educational resources, interactive activities, and a community sharing space.

This project was developed as part of a Software Development academic project at Universiti Sultan Zainal Abidin (UniSZA).

---

## Features

### 1. Well-Being Assessment

Users can complete a mental well-being assessment based on the Depression Anxiety Stress Scale (DASS).

**Important:**

* Users must create an account and log in before accessing the assessment.
* The assessment uses a 0–3 response scale:

  * 0 = Did not apply to me at all
  * 1 = Applied to me to some degree
  * 2 = Applied to me to a considerable degree
  * 3 = Applied to me very much

The assessment follows the DASS-21 scoring methodology (Depression, Anxiety, and Stress). Questions, severity ranges, and recommendations are managed through the CMS.

https://mits.moh.gov.my/Modules/Patient/public-dass/

After completing the assessment, users receive categorized results related to:

* Depression
* Anxiety
* Stress

Category subtotals are multiplied according to the DASS-21 methodology.

Results are then classified into:

* Normal
* Mild
* Moderate
* Severe
* Extremely Severe

Recommendations are generated using configurable CMS templates rather than AI-generated responses.
---

### 2. Mind Your Well-Being

This section provides educational mental health resources for users.

Resources include:

* Mental health awareness materials
* Educational posters
* Mental health guidance
* Embedded YouTube content

Current featured video:

**8 Things You Can Do To Improve Your Mental Health**

The purpose of this section is to promote mental health awareness and encourage healthy coping strategies.

---

### 3. Interactive Games

The platform includes several interactive games designed to help users relax, reduce stress, and improve engagement.

Current games include:

* Anatomy of Panic Attack (Anxiety)
* Squish 'Em (Stress)
* Stress Me Less (Stress)
* MonSTRESSity (Stress & Anxiety)
* Endless Bike
* Floppy Mario
* Tic Tac Toe

These games serve as light recreational activities and are not intended to replace professional mental health support.

---

### 4. Freedom Wall

The Freedom Wall provides a safe space where users can express their thoughts and feelings.

Users can:

* Create posts
* Share experiences
* View existing posts
* Edit their own posts

The Freedom Wall is intended to encourage healthy self-expression and community engagement.

---

## Default Superadmin Account

The project seeds a default superadmin account for administration purposes.

Username: Norfarhan

Password: 123456789

If required, the account can be recreated using:

```bash
php artisan db:seed --class=NorfarhanSuperadminSeeder
```

---

## System Requirements

* PHP 8.3+
* Composer
* MySQL
* Node.js
* NPM
* Laravel 10

---

## Installation

### Clone Project

```bash
git clone <repository-url>
cd mentalawareness
```

### Install PHP Dependencies

```bash
composer install
```

### Install Frontend Dependencies

```bash
npm install
```

### Environment Configuration

Copy the environment file:

```bash
cp .env.example .env
```

Configure database settings inside `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mentalawareness
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Generate Application Key

```bash
php artisan key:generate
```

### Run Database Migration

```bash
php artisan migrate
```

### Seed Initial Data

```bash
php artisan db:seed
```

---

## Running the Application

### Start Laravel Server

```bash
php artisan serve
```

Application:

```text
http://127.0.0.1:8000
```

### Start Vite Development Server

Open a second terminal:

```bash
npm run dev
```

---

## Developed With

### Backend

* Laravel 10
* PHP 8.3
* MySQL

### Frontend

* Blade Templates
* Bootstrap
* JavaScript
* Vite

### Development Tools

* Laragon
* Composer
* NPM
* Visual Studio Code