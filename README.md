# JobsCR: Recruitment Platform (PHP + MySQL)

A recruitment web platform for Costa Rica: candidates create an account, complete their application (personal data, education and work experience), and follow the status of their process. Recruiters review applications, accept or reject candidates, schedule interviews, and track the funnel from a dashboard with hiring metrics.

Built as the final project of **Programming III** at Universidad Internacional de las Américas (Costa Rica), then reviewed and hardened for this portfolio.

![PHP](https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white)
![HTML/CSS](https://img.shields.io/badge/HTML%20%2F%20CSS-responsive-E34F26?logo=html5&logoColor=white)

![Admin dashboard](docs/screenshots/admin-dashboard.png)

## Features

**Candidates**
- Sign up and log in with their national ID; passwords are stored as bcrypt hashes (`password_hash` / `password_verify`).
- One application form per candidate, saved and editable: location, preferred work mode, schedule, education and last job.
- Status banner with the recruiter's decision and the message for the next round.

**Recruiters (admin area)**
- **Dashboard with hiring metrics:** registered candidates, completed applications, acceptance rate, rejected candidates, interviews (past and upcoming), plus breakdowns by province, preferred work mode, and education level with average years of experience. All of it is computed in SQL with `GROUP BY`, conditional `SUM` and `EXISTS`.
- Candidate catalog with detail view and accept/reject actions.
- Interview scheduling, only allowed for accepted candidates.
- User management: edit data, role and password; delete users. An admin can't delete their own account.

**Public site:** landing page, registration, login and a custom 404 page.

## Security

| Risk | How it's handled |
|---|---|
| SQL injection | Every query with user input uses prepared statements (`mysqli::prepare` + `bind_param`) |
| Stored passwords | bcrypt hashes, never plain text |
| XSS | All user data is escaped with `htmlspecialchars` before rendering |
| CSRF | Every form carries a per-session token checked with `hash_equals`; actions that change data (delete user, change status) only accept `POST` |
| Session fixation | `session_regenerate_id(true)` on login; logout clears the session and its cookie |
| Access control | Admin pages and actions check the role server-side, not only in the menu |
| Credentials in code | Database settings come from environment variables (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`) |

## Screenshots

| Candidate application | Candidate status |
|---|---|
| ![Application form](docs/screenshots/application-form.png) | ![Candidate status](docs/screenshots/candidate-status.png) |

| Candidate catalog | Candidate detail |
|---|---|
| ![Candidates](docs/screenshots/admin-candidates.png) | ![Candidate detail](docs/screenshots/candidate-detail.png) |

| Interview scheduling | Landing page |
|---|---|
| ![Interviews](docs/screenshots/admin-interviews.png) | ![Home](docs/screenshots/home.png) |

## Data model

```mermaid
erDiagram
    usuarios ||--o| reclutamiento : "applies with"
    usuarios ||--o{ entrevistas : "is interviewed in"
    usuarios {
        varchar identificacion PK
        varchar contrasena "bcrypt hash"
        varchar tipo_usuario "candidato | admin"
        varchar estado_candidato "Pendiente | Aceptado | Descartado"
        varchar siguiente_ronda
    }
    reclutamiento {
        int id PK
        varchar identificacion_usuario FK "unique"
        varchar provincia
        varchar modalidad_trabajo
        varchar nivel_academico
        int anios_experiencia
    }
    entrevistas {
        int id PK
        varchar identificacion_usuario FK
        date fecha_entrevista
        time hora_entrevista
        varchar modalidad
    }
```

Foreign keys use `ON DELETE CASCADE`, so deleting a user also removes their application and interviews. `CHECK` constraints restrict roles, candidate status and years of experience.

## Run it locally

Requirements: PHP 8 with `mysqli`, and MySQL 8 or MariaDB 10.4+ (XAMPP works out of the box).

```bash
# 1. Create the database with demo data
mysql -u root -p < database/jobscr.sql

# 2. Start the app (or copy src/ into htdocs/ when using XAMPP)
DB_USER=root DB_PASS=yourpassword php -S localhost:8000 -t src
```

Open `http://localhost:8000`. Demo accounts (all data is fictitious):

| Role | ID | Password |
|---|---|---|
| Admin | `admin01` | `Admin123!` (admin login at `/admin_login.php`) |
| Candidate | `101110001` | `Demo123!` |

## Project structure

```
src/
  seguridad.php            Session, CSRF token and login helpers
  conexion.php             MySQL connection from environment variables
  index.php, 404.php       Public site
  registro.php, login.php  Candidate sign-up and login (+ procesar_*.php handlers)
  reclutamiento.php        Candidate application form and status
  admin_*.php              Admin login, dashboard, users, candidates, interviews
  ver_candidato.php        Candidate detail
  guardar_*.php, cambiar_estado_candidato.php, eliminar_usuario.php   POST handlers
database/jobscr.sql        Schema, constraints and demo data
docs/screenshots/
```

## What I changed after the course

- Replaced the original database dump, which held real personal data, with a script of fictitious demo data and documented demo accounts.
- Added CSRF protection to every form and moved delete and status-change actions from links (`GET`) to `POST`.
- Added session-ID regeneration on login and a complete logout.
- Moved database credentials to environment variables and removed the connection test page.
- Added the hiring-metrics section to the admin dashboard.
- Added `CHECK` constraints and indexes to the schema.

## Author

José Daniel Alvarado Reyes · Information Systems Engineering, Universidad Internacional de las Américas (Costa Rica).
