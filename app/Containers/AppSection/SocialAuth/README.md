# SocialAuth Container

This container provides social authentication functionality for the application.

## Features

- Google Login
- Facebook Login (planned)
- Twitter Login (planned)

## Installation

1. Make sure Laravel Socialite is installed:
   ```
   composer require laravel/socialite
   ```

2. Add the necessary environment variables to your `.env` file:
   ```
   GOOGLE_CLIENT_ID=your_google_client_id
   GOOGLE_CLIENT_SECRET=your_google_client_secret
   GOOGLE_REDIRECT=http://localhost:8000/auth/google/callback
   ```

## API Endpoints

### Google Login
- **POST** `/v1/auth/google`
- **Body**: `access_token` (Google OAuth2 access token)
- **Response**: Authentication token for the application

## Usage

To use Google Login:

1. Obtain a Google OAuth2 access token from the frontend
2. Send it to the `/v1/auth/google` endpoint
3. Receive an application token for authentication