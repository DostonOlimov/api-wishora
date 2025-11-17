# Login API Documentation

## Overview
This document describes the login API endpoints available in the api-wishora application.

## Available Endpoints

### 1. Public Login Endpoint (Recommended)
- **URL**: `/v1/login`
- **Method**: `POST`
- **Authentication**: None required
- **Description**: Login a user using their email and password to get access tokens

#### Request Body
```json
{
  "email": "user@example.com",
  "password": "userpassword"
}
```

#### Response Format
```json
{
  "data": {
    "token_type": "Bearer",
    "expires_in": 315360000,
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbG...",
    "refresh_token": "ZFDPA1S7H8Wydjkjl+xt+hPGWTagX..."
  }
}
```

### 2. Legacy Login Endpoint
- **URL**: `/v1/clients/web/login`
- **Method**: `POST`
- **Authentication**: None required
- **Description**: Legacy login endpoint (still functional for backward compatibility)

#### Request Body
```json
{
  "email": "user@example.com",
  "password": "userpassword"
}
```

#### Response Format
```json
{
  "data": {
    "token_type": "Bearer",
    "expires_in": 315360000,
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbG...",
    "refresh_token": "ZFDPA1S7H8Wydjkjl+xt+hPGWTagX..."
  }
}
```

## Implementation Details

The login functionality is implemented using:
- **Controller**: `App\Containers\AppSection\Authentication\UI\API\Controllers\WebClient\IssueTokenController`
- **Action**: `App\Containers\AppSection\Authentication\Actions\Api\WebClient\IssueTokenAction`
- **Request**: `App\Containers\AppSection\Authentication\UI\API\Requests\WebClient\IssueTokenRequest`
- **Transformer**: `App\Containers\AppSection\Authentication\UI\API\Transformers\PasswordTokenTransformer`

## Usage Instructions

1. Make a POST request to `/v1/login` with the user's email and password
2. On successful authentication, you will receive access and refresh tokens
3. Use the `access_token` in the Authorization header for subsequent API requests:
   ```
   Authorization: Bearer YOUR_ACCESS_TOKEN
   ```

## Testing

To test the login functionality:
1. Ensure you have a user account in the database
2. Send a POST request to `/v1/login` with valid credentials
3. Verify that you receive a successful response with tokens

Example using curl:
```bash
curl -X POST http://localhost:8000/v1/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }'
```