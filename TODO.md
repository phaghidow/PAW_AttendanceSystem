# TODO: Add First-Time User Guidance Features

## Database Changes
- [x] Add 'first_login' column to users table in seed_test_users.sql

## Backend Changes
- [x] Modify backend/login.php to check and update first_login status

## Frontend Changes
- [x] Create welcome.html page with system overview and role descriptions
- [x] Update frontend/login.html to redirect to welcome page for first-time users
- [x] Remove modal logic from frontend/admin/home.php
- [x] Remove modal logic from frontend/professor/home.php
- [x] Remove modal logic from frontend/student/home.php
- [x] Remove WelcomeModal object from frontend/js/main.js

## Testing
- [x] Test welcome page display for first-time users
- [x] Test login flow after seeing welcome page
- [x] Verify no modals appear on home pages
