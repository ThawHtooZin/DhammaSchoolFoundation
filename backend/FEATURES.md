# Backend feature inventory

Laravel API and management dashboard. The website and Flutter app share the public API. The Blade dashboard lives under `/admin`. Paths below are relative to `/api` unless stated otherwise.

## Access and accounts

| Area | Actions and cases |
| --- | --- |
| Public account | `POST /register` creates a user and signs in with name, email and confirmed password. Duplicate email and invalid fields return validation errors. `POST /login` checks credentials. `GET /user` returns the current user. `POST /logout` ends the session. Login and registration are rate limited. |
| Session | Sanctum supports stateful sessions and CSRF initialization at `/sanctum/csrf-cookie`. Protected endpoints require authentication. Browser origins must be configured for credentialed requests. |
| Management login | `/admin/login` signs into the separate management guard. Logout ends that session. Public users do not gain dashboard access through registration. |
| Public users | Dashboard list, search by name/email, filter by registration dates, view and edit account details. No dashboard create/delete route for public users. |
| Management accounts | List/search, create, view, edit name/email and optionally password, assign roles. Role assignment has its own permission. |
| Roles and permissions | List, create, edit, assign permissions and delete management roles. An assigned role cannot be deleted. Dashboard actions require their corresponding permissions. |

## Public content and training

| Area | API and management actions |
| --- | --- |
| Announcements | `GET /announcements` and `GET /announcements/{id}` list and show active records. Pagination and search are supported. Dashboard lists, searches, creates, views, edits and deletes posts. Edit text, status, publish date and attachments. Inactive details return 404. |
| Activities | `GET /activities` and `GET /activities/{id}` list and show active records. Pagination and search are supported. Dashboard creates, views, edits, activates/deactivates and deletes. Manage images, videos, order and thumbnail. Supported YouTube URLs are validated. |
| Training | `GET /tot/sections`, `/tot/grades`, `/tot/grades/{id}`, `/tot/grades/{id}/lessons` and `/tot/lessons/{id}`. Filter by student/teacher collection and Primary/Middle/High section. Grade listing supports search and pagination. Only published grades and lessons are public. Lesson detail includes adjacent lessons and media. |
| Training management | Create, list, view, edit and delete grades and lessons. Publish/unpublish and reorder separately. Lessons use one uploaded video or a validated YouTube URL. Lesson numbers must be unique within a grade. |
| Magazines and journals | `GET /media/magazines-journals` and legacy `/media/magazines` return published issues with PDFs. Dashboard list/create/view/edit/delete, publish/unpublish and reorder. Manage cover and PDF files. |
| Grade songs | `GET /media/grades` and `/media/grades/{id}/songs` return active grades and published tracks. Dashboard creates/edits/activates/reorders/deletes grades and creates/edits/deletes audio tracks. A grade with songs cannot be deleted until they are removed or reassigned. |
| Dhamma School songs | `GET /media/dhamma-songs` returns published tracks with YouTube URLs. Dashboard list/create/edit/delete, publish/unpublish and reorder. |
| Media files | `GET /media-files/{type}/{id}/{variant?}` serves published magazine, journal, cover and song assets. Missing/unpublished files return 404. Download is supported for issue files. |

## Catalog and commerce

| Area | API and management actions |
| --- | --- |
| Categories | `GET /categories` lists public categories. Dashboard list/create/edit/delete. Category activity affects product visibility. |
| Products | `GET /items` and `/items/{id}` return active, purchasable products with variants, options and images. Dashboard list/search/filter, create, view, edit, activate/deactivate and delete. Configure option groups, combinations, default variant, stock, price and multiple images. A product without options has a default variant. |
| Cart | Authenticated `GET /cart`, `POST /cart/items`, `PATCH /cart/items/{id}`, `DELETE /cart/items/{id}` and `DELETE /cart`. Add a variant, change quantity, remove a line or clear the cart. Variant-aware updates use a variant ID in the PATCH body and removals use the query parameter. Legacy item-based operations remain available. Stock and availability are checked. |
| Checkout | Authenticated `POST /checkout` creates an order from the cart and delivery name, phone, address and township. `POST /orders` also accepts explicit item lines. Server calculates prices and consumes stock in a transaction. Empty carts and unavailable quantities fail validation. |
| Orders | Authenticated `GET /orders`, `/orders/{id}` and `POST /orders/{id}/cancel`. Customers can access their own orders. Eligible cancellation restores inventory. Dashboard list/view, permission-controlled search/filter and status changes. |
| Payment methods | `GET /payment-methods` lists active methods and account details. Dashboard list/create/view/edit/activate/deactivate/delete. A method missing account details is marked unavailable to clients. |
| Order payments | Authenticated `POST /orders/{id}/payment` accepts method, exact amount and slip image. A rejected payment can be replaced. Duplicate pending payments are blocked. `GET /orders/{id}/payments/{payment}/slip` is protected. Management views slips and approves or rejects with a reason. |
| Order lifecycle | Pending payment → submitted → approved or rejected. Rejected payments can be resubmitted. Approved → processing → delivered. Eligible pending/submitted orders can be cancelled. Invalid transitions are rejected. |

## Donations and notifications

| Area | Actions and cases |
| --- | --- |
| Donation details | `GET /donation-details` returns active payment methods and their transfer details. |
| Donation submission | Authenticated `POST /donations` accepts donor details, whole MMK amount, active method, JPG/PNG slip, language and an Idempotency-Key header. Account email is used. New submissions are pending. Identical retries reuse the record; conflicting reuse returns 409. |
| Review and certificates | Dashboard list/view, view slip, approve, reject with reason and delete donations. Approval issues a certificate. Signed certificate preview/download routes support Burmese and English. Signed slip preview is also available. |
| Notifications | Authenticated `GET /notifications` returns the current user’s paginated notices. `PATCH /notifications/{id}` marks an owned notice read. Donation submission and review generate notices. Approved notices can include signed certificate links. Email notifications are attempted for donors. |

## School registration

| Area | Actions and cases |
| --- | --- |
| Submission | Public `POST /school-registers` accepts academic year, date, school details, representative, signature image and ordered class rows. It validates fields and requires an Idempotency-Key. Identical retries reuse the receipt, conflicting reuse returns 409. Submission is rate limited. |
| Management | List submissions, view school and class details, and view the signature with the school-registers.view permission. No edit/delete route is exposed. |

## Source and verification

- `routes/api.php` and `routes/web.php` define endpoints and access middleware.
- `app/Http/Requests` contains validation, `app/Http/Resources` defines response shapes, and `app/Services` contains transactions and workflow rules.
- `app/Support/PermissionCatalog.php` defines management permissions.
- Run `php artisan test` from this directory for automated coverage. Use a test database. Configure mail and storage before exercising real notifications or uploads.

## Management action matrix

C = create, R = list/view, U = update, D = delete. Actions require the matching management permission.

| Resource | CRUD | Additional actions and limits |
| --- | --- | --- |
| Public users | R, U | Search and filter by registration date. |
| Management accounts | C, R, U | Assign roles separately. Password change is optional on edit. |
| Roles | C, R, U, D | Assign permissions separately. Reassign accounts before deleting an in-use role. |
| Announcements | C, R, U, D | Set status and publish date. Add, remove and order media and select a thumbnail. |
| Activities | C, R, U, D | Activate/deactivate. Manage media and thumbnail. |
| ToT grades and lessons | C, R, U, D | Publish/unpublish and reorder separately. Validate collection, lesson number and media source. |
| Magazine/journal issues | C, R, U, D | Publish/unpublish, reorder, replace cover/PDF. |
| Media grades | C, R, U, D | Activate/deactivate and reorder. Remove or reassign songs before deleting a grade. |
| Grade songs | C, R, U, D | Manage audio from the grade/song screen. |
| Dhamma songs | C, R, U, D | Publish/unpublish, reorder and validate YouTube links. |
| Categories | C, R, U, D | Manage visibility, ordering and category images. |
| Products | C, R, U, D | Activate/deactivate. Edit option groups, generated variants, default, prices, stock and images. Deletion removes cart lines while preserving order history. |
| Payment methods | C, R, U, D | Activate/deactivate and manage provider/account details. |
| Orders and payments | R, U | Review slips, approve/reject payment, advance eligible order status. Filtering requires its own permission. |
| Donations | R, D | View slip, approve and issue certificate, or reject with reason. Only pending donations can be reviewed. |
| School registrations | R | View submitted school details, ordered rows and signature. |

## Response and failure cases

- Collections generally return data with pagination links and metadata where paginated. Detail resources return data. Some small lookup endpoints return unpaginated collections.
- Invalid input returns 422. Unauthenticated protected requests return 401. Unauthorized management actions return 403. Missing or unpublished public details return 404.
- Login, registration, donations and school submissions have rate limits. A repeated submission with the same key and changed content returns 409 for donations and school registration.
- Payment approval/rejection and order transitions validate current state. Use a test database and test storage for uploads and review actions.
