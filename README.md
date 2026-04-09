# AngularApp3

This Git repository is `AngularApp3` and its `origin` remote points to GitHub.

This repository has two project directories:

- `frontend`: Angular app with routing, forms, and HTTP data access.
- `backend`: PHP + MySQL API for books data plus user registration and login.

## Frontend setup

1. `cd frontend`
2. `npm install --legacy-peer-deps --cache .npm-cache`
3. `npm start`
4. Open `http://localhost:4200`

Routes:

- `/list`: list all books
- `/add`: add a new book
- `/update`: update an existing book and replace/remove its uploaded cover image
- `/delete`: delete an existing book
- `/register`: create a new user account
- `/login`: sign in to unlock add, update, and delete routes

## Backend setup (XAMPP)

1. Copy this `backend` folder into `XAMPP/htdocs/AngularApp3/backend` or keep the repo itself under `htdocs/AngularApp3`.
2. Start Apache and MySQL in XAMPP.
3. Run `backend/sql/books.sql` in phpMyAdmin to create the schema, sample books, and the `users` table.
4. Confirm the APIs are reachable at:
   - `http://localhost/AngularApp3/backend/api/books.php`
   - `http://localhost/AngularApp3/backend/api/register.php`
   - `http://localhost/AngularApp3/backend/api/login.php`

## Notes

- Angular `BookService` exposes `getBooks`, `getBook`, `addBook`, `updateBook`, and `deleteBook`.
- Angular `AuthService` exposes `register`, `login`, `logout`, and stores the current user in `localStorage`.
- Create and update requests use `FormData` so the app can upload optional cover images to `backend/uploads`.
- The UI demonstrates read, create, update, delete, registration, login, route protection, and file upload flows against the PHP/MySQL backend.
