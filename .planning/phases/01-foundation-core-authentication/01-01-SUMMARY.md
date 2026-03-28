---
phase: 01-foundation-core-authentication
plan: 01
subsystem: database
tags: [database, migrations, models, eloquent, laravel]
dependency_graph:
  requires: []
  provides: [multi-tenancy-support, user-authentication-schema, room-management-schema, department-assignments]
  affects: [01-02, 01-03, 01-04, 01-05, 01-06]
tech_stack:
  added:
    - "Laravel 13.2.0"
    - "PostgreSQL (via SQLite for development)"
    - "ramsey/uuid ^4.9"
  patterns:
    - "UUID primary keys for all entities"
    - "Eloquent ORM with relationships"
    - "Model factories for testing"
    - "Database seeders for reference data"
key_files:
  created:
    - "backend/database/migrations/2024_03_28_000001_create_hotels_table.php"
    - "backend/database/migrations/2024_03_28_000002_create_users_table.php"
    - "backend/database/migrations/2024_03_28_000003_create_rooms_table.php"
    - "backend/database/migrations/2024_03_28_000004_create_departments_table.php"
    - "backend/database/migrations/2024_03_28_000005_create_department_user_table.php"
    - "backend/app/Models/Hotel.php"
    - "backend/app/Models/User.php"
    - "backend/app/Models/Room.php"
    - "backend/app/Models/Department.php"
    - "backend/app/Traits/HasUuid.php"
    - "backend/database/seeders/DepartmentSeeder.php"
    - "backend/database/factories/HotelFactory.php"
    - "backend/database/factories/UserFactory.php"
    - "backend/database/factories/RoomFactory.php"
    - "backend/database/factories/DepartmentFactory.php"
  modified: []
decisions:
  - "Use UUID primary keys instead of auto-increment IDs for better distributed system support"
  - "Create HasUuid trait to auto-generate UUIDs on model creation"
  - "Use Laravel 13 native PHP 8 attributes for fillable/hidden properties"
  - "Configure foreign key constraints with CASCADE delete for data integrity"
  - "Seed departments globally (not per-hotel) as they are shared across all hotels"
metrics:
  duration: "5 minutes"
  completed_date: "2026-03-28"
  tasks_completed: 2
  files_created: 16
  commits: 2
deviations: []
auth_gates: []
---

# Phase 1 Plan 1: Core Database Schema Summary

**One-liner:** Multi-tenant hotel management database with UUID-based entities, role-based user authentication, and department assignments using Laravel migrations and Eloquent models.

## Objective

Create the core database schema for multi-tenant hotel management with user authentication, room management, and department assignments. Establish the data foundation that supports hotel isolation, staff authentication, and room-based guest access.

## Implementation Summary

### Task 1: Database Migrations (Commit: 4f759bf)

Created 5 core database tables with proper relationships and constraints:

1. **hotels table** - Multi-tenant foundation
   - UUID primary key
   - name, address, phone, email
   - JSON settings for hotel-specific configuration
   - Indexed on name and email

2. **departments table** - Global department definitions
   - UUID primary key
   - name, slug (unique), description
   - Seeded with 5 departments: Housekeeping, Engineering, Food & Beverage, Front Desk, General
   - Indexed on slug

3. **users table** - Staff authentication with role-based access
   - UUID primary key with hotel_id foreign key (CASCADE delete)
   - name, email (unique), password
   - role enum: admin, manager, staff (default: staff)
   - telegram_id for notifications
   - Indexed on hotel_id and email

4. **department_user pivot table** - Many-to-many department assignments
   - Auto-incrementing primary key
   - user_id and department_id foreign keys (CASCADE delete)
   - Composite unique index on (user_id, department_id)

5. **rooms table** - Room management with QR codes
   - UUID primary key with hotel_id foreign key (CASCADE delete)
   - room_number, qr_code (unique), qr_code_url
   - is_active boolean, floor number
   - Composite unique index on (hotel_id, room_number)

**Key Achievement:** All foreign key constraints enforce referential integrity with CASCADE delete, ensuring orphaned records cannot exist.

### Task 2: Eloquent Models (Commit: 0d79de0)

Created 4 Eloquent models with proper relationships and UUID support:

1. **Hotel Model**
   - HasFactory, HasUuid traits
   - Fillable: name, address, phone, email, settings
   - Casts: settings → array
   - Relationships: hasMany users, hasMany rooms

2. **User Model** (extends Authenticatable)
   - HasFactory, Notifiable, HasUuid traits
   - Fillable: name, email, password, hotel_id, role, telegram_id
   - Hidden: password, remember_token
   - Casts: email_verified_at → datetime, password → hashed, role → string
   - Relationships: belongsTo hotel, belongsToMany departments (withTimestamps)

3. **Room Model**
   - HasFactory, HasUuid traits
   - Fillable: hotel_id, room_number, qr_code, qr_code_url, is_active, floor
   - Casts: is_active → boolean
   - Relationships: belongsTo hotel

4. **Department Model**
   - HasFactory, HasUuid traits
   - Fillable: name, slug, description
   - Relationships: belongsToMany users (withTimestamps)

5. **HasUuid Trait** (New)
   - Automatically generates UUID on model creation
   - Used by all models for consistent primary key generation

**Key Achievement:** All models use UUID primary keys (string type, non-incrementing) with automatic generation via trait.

### Supporting Infrastructure

- **DepartmentSeeder** - Seeds 5 departments on migration
- **DatabaseSeeder** - Updated to call DepartmentSeeder
- **Model Factories** - Created HotelFactory, UserFactory, RoomFactory, DepartmentFactory for testing

## Technical Details

### Database Design Patterns

1. **UUID Primary Keys** - All entities use UUID (string) primary keys instead of auto-increment integers for better distributed system support

2. **Multi-Tenancy** - Users and Rooms belong to Hotels via foreign key with CASCADE delete

3. **Soft Relationships** - Department-User is a many-to-many pivot relationship with timestamps

4. **Data Integrity** - All foreign keys use CASCADE delete to prevent orphaned records

5. **Indexing Strategy** - Foreign keys and unique fields indexed for query performance

### Laravel Version Notes

- Using Laravel 13.2.0 with PHP 8.3
- Leveraging PHP 8 attributes for model properties (#[Fillable], #[Hidden])
- Used modern Laravel syntax throughout

## Deviations from Plan

**None** - Plan executed exactly as written.

## Known Stubs

**None** - All functionality is fully implemented with working relationships.

## Verification Results

✅ All migrations run successfully
✅ 5 departments seeded correctly
✅ Models accessible via tinker
✅ Relationships working correctly:
  - $user->hotel returns Hotel
  - $hotel->users returns Collection of Users
  - $user->departments returns Collection of Departments
  - $department->users returns Collection of Users
✅ UUID auto-generation working
✅ Foreign key constraints enforced

## Success Criteria Met

- ✅ Database schema supports multi-tenant hotel operations
- ✅ Users belong to hotels with role-based access (admin/manager/staff)
- ✅ Rooms are associated with hotels and have unique QR codes
- ✅ Departments are globally defined and users can be assigned to multiple departments
- ✅ All foreign key constraints enforce data integrity
- ✅ Eloquent models provide clean access to relationships

## Next Steps

This database schema provides the foundation for:
- **Plan 01-02:** Staff authentication endpoints with JWT
- **Plan 01-03:** Guest room-based sessions with QR code validation
- **Plan 01-04:** Hotel and room management APIs
- **Plan 01-05:** Department assignment management
- **Plan 01-06:** Authorization middleware for multi-tenancy

---

*Plan completed: 2026-03-28*
*Commits: 4f759bf, 0d79de0, ff52f82*

## Self-Check: PASSED

✅ All migrations created and verified
✅ All models created with relationships
✅ HasUuid trait working correctly
✅ DepartmentSeeder seeding 5 departments
✅ Foreign key constraints enforced
✅ Commits 4f759bf, 0d79de0, ff52f82 exist in git history
✅ SUMMARY.md created at correct location
✅ STATE.md updated with current position and metrics
✅ ROADMAP.md updated with plan progress
✅ Requirements marked complete (HOTEL-01, HOTEL-02, ROOM-01, AUTH-04, STAFF-01, STAFF-02, DEPT-01)
