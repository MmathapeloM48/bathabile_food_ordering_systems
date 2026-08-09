# Bathabile's Food Ordering System

A web-based food ordering system built to solve a real operational problem for a local food business: missed orders, duplicate orders, and no way to track order status. The system provides a customer-facing ordering flow and a full admin dashboard for managing menus, specials, and orders.

## Background

This project started as a personal case study because of one module called databases that is included in my BCom Business Informatics studies at UNISA. After studying and understanding the module, I wanted to see what knowledge can I apply through a real business working system. So I identified a business with a manual, error-prone ordering process and built a solution for it.

## Features

**Customer side**
- Browse menu and daily specials
- Add items to cart and place orders
- Order confirmation and order history

**Admin side**
- Add, edit, and delete menu items and specials
- View and manage incoming orders
- Track order status and history

## Tech Stack

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript
- **Environment:** XAMPP (local development)

## My Role

I designed the database structure and overall system logic myself as part of applying what I learned in my database modules. For parts of the implementation outside my current coursework, I used AI assistance to write the code, then handled all testing, debugging, and troubleshooting myself to get the system working end-to-end.

## Setup

1. Clone this repo into your `htdocs` folder (XAMPP)
2. Import the database schema from the `database` folder into MySQL
3. Copy `.env.example` to `.env` and add your local database credentials
4. Start Apache and MySQL in XAMPP
5. Visit `http://localhost/bathabile_food_ordering_system` in your browser

## Status

This is an ongoing learning project — feedback and suggestions are welcome.
