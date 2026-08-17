# Build a full-featured multi-tenant app with Laravel

A multi-tenant Laravel scaffold with tenant resolution, invitations, and policies.

## Stack
- Tenant-aware middleware and controller layout.
- Invitation and policy structures for membership control.
- A clean foundation for the seven-part tutorial series.

## Structure
```
app/Http/Middleware/IdentifyTenant.php
app/Models/Tenant.php
app/Models/Invitation.php
app/Policies/ProjectPolicy.php
```

## Run
Follow the tutorial for the framework-specific install steps. This repository keeps the project layout, starter code, and implementation notes in one place.
