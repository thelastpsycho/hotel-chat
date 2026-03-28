---
phase: 01-foundation-core-authentication
plan: 02
subsystem: Authentication
tags: [jwt, auth, middleware, api]
title: "JWT Authentication System"
one-liner: "JWT-based authentication for staff login and guest room sessions with multi-tenancy enforcement"
dependency_graph:
  requires: []
  provides: [AUTH-01, AUTH-02, AUTH-03, AUTH-05, API-04]
  affects: ["01-03"]
tech_stack:
  added: ["firebase/php-jwt ^7.0.4"]
  patterns: ["Service layer pattern (JwtService)", "Middleware pipeline", "HTTP-only cookies for security"]
key_files:
  created:
    - backend/app/Services/Jwt/JwtService.php
    - backend/app/Services/Jwt/JwtException.php
    - backend/app/Http/Middleware/AuthenticateJwt.php
    - backend/app/Http/Middleware/CheckHotelAccess.php
    - backend/app/Http/Controllers/Auth/AuthController.php
    - backend/app/Http/Requests/Auth/LoginRequest.php
    - backend/app/Http/Requests/Auth/GuestSessionRequest.php
    - backend/config/jwt.php
    - backend/config/cors.php
    - backend/tests/Feature/Jwt/JwtServiceTest.php
    - backend/tests/Feature/Auth/LoginTest.php
    - backend/tests/Feature/Auth/GuestSessionTest.php
  modified:
    - backend/composer.json
    - backend/composer.lock
    - backend/bootstrap/app.php
    - backend/routes/api.php
    - backend/.env.example
    - backend/tests/TestCase.php
    - backend/app/Models/User.php
    - backend/database/factories/UserFactory.php
    - backend/app/Http/Controllers/Api/V1/RoomController.php
    - backend/tests/Feature/Api/HotelApiTest.php
    - backend/tests/Feature/Api/RoomApiTest.php
    - backend/tests/Feature/Api/QrCodeTest.php
decisions:
  - "Use firebase/php-jwt over Laravel Sanctum for pure JWT with custom payload requirements"
  - "Store JWT in httpOnly cookies (7-day staff, 24-hour guest) for security"
  - "Auto-renew guest tokens when < 60 minutes remaining to prevent session expiry"
  - "Enforce multi-tenancy via CheckHotelAccess middleware extracting hotel_id from JWT payload"
  - "Cast UUIDs to string for comparison to prevent type mismatch bugs"
metrics:
  duration_minutes: 7
  tasks_completed: 4
  files_created: 12
  files_modified: 13
  tests_added: 26
  tests_passing: "46/46 (100%)"
  assertions: "137"
  commits: 5
completed_date: "2026-03-28"
---

# Phase 01 Plan 02: JWT Authentication System Summary

## Overview

Implemented complete JWT-based authentication system enabling staff login with email/password credentials and guest room-based sessions via QR codes. All protected API routes now require valid JWT tokens, with multi-tenancy enforced through middleware.

## Implementation Details

### 1. JWT Infrastructure (Task 1)

**Commit**: `0311390` - feat(01-02): set up JWT infrastructure and service

- Installed `firebase/php-jwt ^7.0.4` library
- Created `JwtService` with methods for staff/guest token generation and validation
- Created `JwtException` for JWT-specific error handling
- Created `config/jwt.php` with configurable expiry times (staff: 10080 min, guest: 1440 min)
- Added JWT environment variables to `.env.example`

### 2. Authentication Middleware (Task 2)

**Commit**: `fd2da21` - feat(01-02): implement JWT authentication middleware

- Created `AuthenticateJwt` middleware:
  - Validates JWT tokens from Authorization header or cookie
  - Stores decoded payload in request attributes
  - Auto-renews guest tokens when < 60 minutes remaining
  - Returns 401 for invalid/missing tokens
- Updated `CheckHotelAccess` middleware to extract user/guest context from JWT payload
- Registered middleware aliases in `bootstrap/app.php`
- Removed stub `JwtAuth` middleware

### 3. Authentication Endpoints (Task 3)

**Commit**: `1e16c65` - feat(01-02): create authentication endpoints

- Created `LoginRequest` and `GuestSessionRequest` form requests
- Created `AuthController` with endpoints:
  - `POST /api/v1/auth/login` - Staff login, returns JWT in httpOnly cookie (7-day expiry)
  - `POST /api/v1/auth/guest-session` - Guest session creation, returns JWT in httpOnly cookie (24-hour expiry)
  - `GET /api/v1/auth/me` - Get current authenticated user/guest info
  - `POST /api/v1/auth/logout` - Clear JWT cookie
- Configured CORS to support httpOnly cookies (`supports_credentials: true`)
- Protected all hotel/room routes with JWT authentication middleware

### 4. Authentication Tests (Task 4)

**Commit**: `112b724` - test(01-02): add authentication tests (TDD)

- Created `JwtServiceTest` (11 tests): Token generation, validation, expiry, renewal logic
- Created `LoginTest` (8 tests): Staff login flow, cookie handling, protected routes
- Created `GuestSessionTest` (7 tests): Guest session creation, inactive room handling
- All 26 authentication tests passing (72 assertions)

### 5. Bug Fixes and Test Updates

**Commit**: `8bb18ff` - fix(01-02): fix tests and UUID comparison issues

**Rule 1 - Bug Fixes**:
- Fixed `UserFactory` setting non-existent `remember_token` field
- Fixed UUID comparison in `RoomController` (cast to string for type safety)
- Removed `remember_token` from User model's hidden attributes

**Test Updates**:
- Updated `TestCase` with `createAuthUser()` helper for authenticated requests
- Updated existing tests (`HotelApiTest`, `RoomApiTest`, `QrCodeTest`) to use authentication
- All 46 tests now passing (137 assertions)

## Deviations from Plan

### Auto-fixed Issues (Rule 1 - Bug)

**1. UserFactory setting non-existent remember_token field**
- **Found during**: Task 4 (test execution)
- **Issue**: UserFactory trying to set `remember_token` which doesn't exist in users table migration
- **Fix**: Removed `remember_token` from factory definition and User model hidden attributes
- **Files modified**: `database/factories/UserFactory.php`, `app/Models/User.php`

**2. UUID type mismatch in access control**
- **Found during**: Task 4 (test execution)
- **Issue**: RoomController comparing UUIDs with `!==` operator causing type mismatch (403 errors)
- **Fix**: Cast both sides of comparison to string: `(string) $room->hotel_id !== (string) $userHotelId`
- **Files modified**: `app/Http/Controllers/Api/V1/RoomController.php`

### Breaking Changes (Expected)

**Existing tests now require authentication**: JWT middleware enforcement broke existing tests from Plans 01-01 and 01-03. Updated all tests to include authentication setup via `createAuthUser()` helper. This is expected behavior as JWT was not implemented in previous plans.

## Technical Decisions

1. **firebase/php-jwt over Laravel Sanctum**: Chose pure JWT implementation for full control over token payload structure (user_id, hotel_id, role, department_access)

2. **httpOnly cookies for JWT storage**: More secure than localStorage, prevents XSS attacks while allowing CORS with `supports_credentials: true`

3. **Auto-renewal for guest tokens**: Prevents session expiry during active guest use, renews when < 60 minutes remaining per D-02 requirement

4. **Middleware-based multi-tenancy**: `CheckHotelAccess` extracts hotel_id from JWT payload, enforces hotel scoping at middleware level (AUTH-05)

5. **String casting for UUID comparison**: Prevents type mismatch bugs in access control checks

## Requirements Coverage

- ✅ **AUTH-01**: Staff login with email/password receiving JWT token
- ✅ **AUTH-02**: Guest sessions with 24-hour expiry and auto-renewal
- ✅ **AUTH-03**: Guest session creation via room QR codes
- ✅ **AUTH-05**: Multi-tenancy enforcement via middleware
- ✅ **API-04**: JWT token storage in httpOnly cookies with 7-day expiry for staff

## Test Results

```
Tests:    46 passed (137 assertions)
Duration: 0.77s

Breakdown:
- JwtServiceTest: 11 tests (token generation, validation, expiry, renewal)
- LoginTest: 8 tests (staff login, cookies, protected routes)
- GuestSessionTest: 7 tests (guest sessions, inactive rooms)
- HotelApiTest: 7 tests (hotel CRUD with auth)
- RoomApiTest: 6 tests (room CRUD with auth)
- QrCodeTest: 5 tests (QR code operations with auth)
```

## Known Stubs

None. All authentication functionality is fully implemented and tested.

## Next Steps

- **Plan 01-04**: Staff management API (create, update, delete staff with department assignments)
- **Plan 01-05**: Department management API
- **Plan 01-06**: Role-based access control (RBAC) with permission scoping

## Self-Check: PASSED

- [x] All created files exist
- [x] All commits exist in git history
- [x] All tests passing (46/46)
- [x] No authentication gates encountered
- [x] No unresolved blockers
- [x] Deviations documented
