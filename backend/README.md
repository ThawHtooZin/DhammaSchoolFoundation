<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Admin Dashboard Setup

The dashboard uses separate management accounts. Seed the management-guard permissions and
Administrator role without assigning that role to any account:

```powershell
php artisan db:seed --class=AdminAccessSeeder
```

Create a new dashboard administrator only through the explicit interactive command:

```powershell
php artisan management:create-admin
```

This command creates a new record in `management_accounts`; it never promotes a public user from
`users`. Public login, registration, and API authentication remain unchanged.

## ToT Grades and Lessons

### Dashboard

The management dashboard provides grade and lesson management at:

- `/admin/tot/grades`
- `/admin/tot/lessons`

Routes require the management guard and the matching `tot-grades.*` or `tot-lessons.*`
permissions. Update, publication, and ordering are separate actions: `*.update` edits content,
`*.publish` controls public visibility, and `*.reorder` changes display order. Assign each action
permission independently when creating roles.

Grades use their section, title, and optional description; there is no numeric grade-number field.
Use `sort_order` to control grade display order.

### Lesson media

Each lesson must use exactly one media source:

- **Uploaded video**: MP4 or WebM, stored on Laravel's `public` disk in `tot-lessons/`.
- **YouTube**: a supported YouTube watch, short, or embed URL; the application normalizes it to a
  trusted embed URL and rejects other hosts.

The upload limit is controlled by `TOT_VIDEO_MAX_KB` and defaults to `102400` KB. Set up the public
storage symlink with `php artisan storage:link`. When editing an uploaded lesson, no replacement
file is required unless changing to uploaded-video media without an existing video.

### Public API

All endpoints are unauthenticated and expose published content only:

| Method | Endpoint | Purpose |
|---|---|---|
| `GET` | `/api/tot/sections` | Fixed Primary, Middle, and High sections |
| `GET` | `/api/tot/grades` | Published grades; supports `section`, `search`, `page`, and `per_page` |
| `GET` | `/api/tot/grades/{grade}` | Published grade details and ordered published lessons |
| `GET` | `/api/tot/grades/{grade}/lessons` | Published lessons for a published grade |
| `GET` | `/api/tot/lessons/{lesson}` | Published lesson, media URL, parent grade, and previous/next lessons |

Collections follow the existing `data`, `links`, and `meta` response convention. Unpublished
grades and lessons return 404 on detail routes and are excluded from public collections.

## Account deletion

The public website page is available at `/delete-account/`. Users enter their account email,
verify the six digit code sent to it, review the data, and confirm permanent deletion. The page
can be used without signing in. Use its public HTTPS URL as the Google Play account deletion URL.

### Deployment

- Run `php artisan migrate --force` to create the file cleanup table and link new school
  registrations to their submitting accounts.
- Configure `RESEND_API_KEY` and run a queue worker to deliver verification emails.
- For accounts linked to Google, set `FIREBASE_PROJECT_ID` to the project ID and
  `GOOGLE_APPLICATION_CREDENTIALS` to the absolute path of a service account JSON file.
  The service account needs `firebaseauth.users.delete` permission in that project. Keep the file outside the repository
  and web root. Firebase deletion uses the
  [Identity Platform API](https://docs.cloud.google.com/identity-platform/docs/reference/rest/v1/projects.accounts/delete).
- Run the Laravel scheduler every minute. It retries deletion of uploaded files that could not
  be removed immediately. The web process and scheduler need access to the same private storage.
- Rebuild and deploy the frontend and refresh the Laravel configuration cache if used.

Deletion removes account records and linked orders, payments, donations, school registrations,
and uploads. Older school submissions and records already detached from accounts have no reliable
account link and require a separate request. Backups and records held by payment providers follow
their own retention schedules. Firebase linked accounts remain intact locally if the Firebase
deletion request cannot be completed.

### Verification

From the backend directory, run `php artisan test`. From the frontend directory, run `npm test`,
`npm run lint`, and `npm run build`. For the complete dashboard-to-public and responsive browser
checklist, see [`specs/006-tot-course-lessons/quickstart.md`](../../specs/006-tot-course-lessons/quickstart.md).
