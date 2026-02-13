# OMDb Movie Explorer

OMDb Movie Explorer is a web application built using **Laravel 5.5** and **PHP 7.2**.  
This application allows users to search movies from the OMDb API, view movie details, and manage their favorite movies.

## Application Preview

### Login Page

<img src="screenshots/log.png" width="300">

- Users must log in before accessing the movie explorer.
- Invalid credentials will display an error message.

### Movie Explorer (Infinite Scroll + Lazy Load)

<img src="screenshots/allblank.png" width="300">
<img src="screenshots/all.png" width="300">
<img src="screenshots/film.png" width="300">
<img src="screenshots/ser.png" width="300">

- Search movies by keyword
- Filter by type (Movie / Series)
- Infinite scroll pagination
- Lazy load movie posters

### Movie Detail Page

<img src="screenshots/det.png" width="400">

- Detailed information includes:
- Year
- Genre
- Director
- Actors
- IMDb Rating
- Plot summary
- Users can add movies to favorites from this page.

### Favorites Page

<img src="screenshots/fav.png" width="400">

- View all saved favorite movies
- Remove movie from favorites
- Prevent duplicate entries

## Features

### Authentication

- Users must log in before accessing the movie list or movie details.
- Invalid credentials will display an error message.

### Movie Explorer

- Search movies using multiple parameters (keyword, type, etc).
- Display movie list with **Infinite Scroll**.
- View detailed movie information.
- Implement **Lazy Load** for movie posters.

### Favorites

- Add movie to favorites from:
    - Movie List page
    - Movie Detail page
- View all favorite movies in a dedicated page.
- Remove movie from favorites.

### Multi Language (EN / ID)

- Default language: English (EN)
- Users can switch language via navbar.
- Localization applied only to static text.
- OMDb API response data is not localized.

## Tech Stack

- Laravel 5.5
- PHP 7.2
- Bootstrap
- OMDb API
- Session-based Authentication
- File-based Session Driver

---

## Project Structure Highlights

- `app/Http/Controllers` – Controllers (Auth, Movie, Favorite, Locale)
- `app/Http/Middleware` – Custom middleware (AuthCheck, SetLocale)
- `resources/views` – Blade templates
- `resources/lang` – Multi-language files (EN / ID)
- `routes/web.php` – Application routes
