# Authentication System Setup - Quick Reference

## Files Created/Modified

### New Files:
1. **login.html** - Login page with form validation
2. **signup.html** - Account creation page (already created)
3. **api/login.php** - Login API endpoint
4. **api/create_account.php** - Account creation endpoint (already created)
5. **test_db_connection.php** - Database connection test

### Modified Files:
1. **index.html** - Added account dropdown menu with authentication UI
2. **styles.css** - Added dropdown menu styling
3. **script.js** - Added authentication logic and session management

---

## How It Works

### User Registration Flow:
1. User clicks account button → sees "Create Account" option
2. Navigates to `signup.html`
3. Fills out form (first name, last name, username, email, password, phone)
4. Form validates on client-side and server-side
5. Password is hashed using bcrypt
6. Account created in database
7. User is redirected to login page

### User Login Flow:
1. User can login with email or username
2. Password is verified against bcrypt hash
3. User data stored in localStorage
4. Logged-in user sees personalized greeting in dropdown
5. Options to view profile, orders, wishlist, settings, and logout

### Session Management:
- User data stored in browser's localStorage:
  - `user_id`
  - `username`
  - `email`
  - `first_name`
  - `is_logged_in` (true/false)
- "Remember Me" option on login page saves email to localStorage
- Logout clears all user data and returns to home page

---

## Testing the System

### Test Login/Signup:
1. Go to `index.html`
2. Click the account button (👤) in the header
3. Choose "Create Account" or "Login"
4. For signup: Fill in all fields and submit
5. For login: Use the credentials you just created

### Test Database Connection:
```powershell
& "c:\laragon\bin\php\php-8.3.26-Win32-vs16-x64\php.exe" "test_db_connection.php"
```

---

## API Endpoints

### POST /api/login.php
**Request:**
```json
{
  "email": "user@email.com",  // or username
  "password": "password123"
}
```

**Success Response (200):**
```json
{
  "success": true,
  "user_id": 1,
  "username": "john_doe",
  "email": "john@example.com",
  "first_name": "John"
}
```

**Error Response (401):**
```json
{
  "success": false,
  "error": "Invalid email/username or password"
}
```

### POST /api/create_account.php
**Request:**
```json
{
  "firstName": "John",
  "lastName": "Doe",
  "username": "john_doe",
  "email": "john@example.com",
  "password": "secure_password",
  "phone": "+44 1234 567890"  // optional
}
```

**Success Response (201):**
```json
{
  "success": true,
  "message": "Account created successfully",
  "user_id": 1
}
```

**Error Response (400/409):**
```json
{
  "success": false,
  "error": "Username already exists. Please choose a different username."
}
```

---

## Features

✅ **Secure Password Hashing** - bcrypt with cost factor 10
✅ **Input Validation** - Both client-side and server-side
✅ **Unique Constraints** - Username and email must be unique
✅ **Error Handling** - Comprehensive error messages
✅ **Session Management** - localStorage-based sessions
✅ **Responsive Design** - Works on desktop and mobile
✅ **Remember Me** - Optional email remembering on login
✅ **User Personalization** - Shows user greeting in dropdown

---

## Database Schema

### users table:
- `user_id` (INT, PRIMARY KEY, AUTO_INCREMENT)
- `username` (VARCHAR(50), UNIQUE, NOT NULL)
- `email` (VARCHAR(100), UNIQUE, NOT NULL)
- `password_hash` (VARCHAR(255), NOT NULL)
- `first_name` (VARCHAR(50))
- `last_name` (VARCHAR(50))
- `phone` (VARCHAR(15))
- `created_at` (TIMESTAMP)
- `updated_at` (TIMESTAMP)

---

## Next Steps (Future Enhancements)

- [ ] Add "Forgot Password" functionality
- [ ] Add email verification on signup
- [ ] Add JWT tokens for API authentication
- [ ] Add user profile page
- [ ] Add order history page
- [ ] Add change password functionality
- [ ] Add two-factor authentication (2FA)
- [ ] Session timeout handling
- [ ] CSRF protection
