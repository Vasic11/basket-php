# Basket

A small PHP and MySQL web app for managing basketball players and teams.
I built it to learn PHP, with guidance from an AI assistant.

![Screenshot](Screenshot 2026-12-22 142625.png)

## Features
- Add, edit, delete and list players
- Add and list teams
- Search by player or team name
- Server-side input validation

## What I learned
- PDO prepared statements (protection against SQL injection)
- Escaping output with htmlspecialchars (protection against XSS)
- Foreign keys and JOIN
- When to use GET and when to use POST

## How to run
1. Install XAMPP and start Apache and MySQL.
2. Copy this folder to `C:\xampp\htdocs\basket`.
3. Import `schema.sql` in phpMyAdmin.
4. Open `http://localhost/basket`.