# Portfolio PHP

A modern, cyberpunk-themed portfolio web application built with PHP 8.3.x, PDO MySQL, and Tailwind CSS. This project features a responsive design, smooth animations, professional data tables, and a modular structure for easy customization and scalability.

## Features

- **PHP 8.3.x with PDO MySQL**: Secure, modern PHP codebase using PDO for database interactions.
- **Tailwind CSS Setup**: Utility-first CSS framework for rapid UI development.
- **Cyberpunk Aesthetic**: Dark theme with neon accents for a futuristic look.
- **Responsive Design**: Works seamlessly on all screen sizes and devices.
- **Interactive Elements**: Smooth animations and micro-interactions using GSAP and CSS.
- **Professional Data Tables**: Sortable and filterable tables for project and testimonial data.
- **Status Badges**: Color-coded badges for project status (completed, in-progress, planned, etc.).
- **Modular PHP Structure**: Clean separation of concerns for easy maintenance and extension.

## Learning Outcomes

- **PHP Foundations**: Understand core PHP concepts and build dynamic, high-performance web applications.
- **TailwindCSS Mastery**: Style your portfolio efficiently with Tailwind's utility-first approach.
- **GSAP & CSS Animations**: Create captivating animations and micro-interactions to enhance user experience.
- **End-to-End Project Build**: Step-by-step development from initial setup to deployment.

## Project Structure

- `index.php` — Main landing page (Hero, Featured Projects, etc.)
- `about.php` — About section
- `contact.php` — Contact form
- `projects.php` — Projects listing
- `testimonials.php` — Testimonials section
- `tape-section.php` — Decorative/animated tape section
- `assets/` — Static assets (CSS, JS, images)
  - `css/styles.css` — Custom styles
  - `js/main.js` — Main JS logic
  - `js/gsap-animations.js` — GSAP animation scripts
- `includes/` — Reusable PHP includes
  - `header.php`, `footer.php`, `config.php`, `database.php`, `functions.php`, `schema.sql`
- `src/` — PHP classes (About, Projects, Testimonials, User, etc.)
- `vendor/` — Composer dependencies

## Key Modules & Sections

- **Initial Setup**: Composer, Tailwind CSS, and project structure
- **Header Section**: Navigation with responsive menu and neon accents
- **Hero Section**: Eye-catching intro with animated text and call-to-action
- **Featured Projects Section**: Highlighted projects with status badges and animations
- **Tape Section**: Animated tape for visual separation
- **Testimonials Section**: Client feedback with animated cards
- **About Section**: Personal/professional background
- **Call To Action Section**: Prominent CTA for contact or hiring
- **Footer Section**: Social links and copyright

## Animations

- **Hero Section Animations**: Fade-in, slide, and neon pulse effects
- **Featured Projects Section Animations**: Card entrance, hover scaling, and badge highlights
- **Tape Section Animations**: Animated tape movement and glow
- **Testimonials Section Animations**: Card fade/slide and glitch effects
- **About Section Animations**: Content reveal and floating effects

## Getting Started

### Prerequisites

- PHP 8.3.x
- MySQL 8.x
- Composer
- Node.js & npm (for Tailwind CSS build)

### Installation

1. Clone the repository:
   ```sh
   git clone https://github.com/sisovin/portfolio-php.git
   cd portfolio-php
   ```
2. Install PHP dependencies:
   ```sh
   composer install
   ```
3. Install Node dependencies and build Tailwind CSS:
   ```sh
   npm install
   npm run build
   ```
4. Configure your database in `includes/database.php` and import `includes/schema.sql`.
5. Set up your web server (e.g., XAMPP) to serve the `portfolio-php` directory.

### Usage

- Access the site at `http://localhost/portfolio-php/`
- Edit content and sections as needed in the respective PHP files.

## Customization

- Update colors and theme in the Tailwind config in `header.php`.
- Add or modify projects, testimonials, and about info in the database or PHP files.
- Extend with new sections or features as desired.

## License

MIT License

---

> This project demonstrates a full-featured, modern PHP portfolio with a cyberpunk aesthetic, advanced animations, and best practices for modular, maintainable code.
