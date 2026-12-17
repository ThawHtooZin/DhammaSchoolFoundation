# Website feature inventory

React website for visitors and public accounts. Routes live in `src/App.jsx`. The Laravel dashboard is a separate interface described in the backend inventory.

## Navigation and account

| Feature | Actions and cases |
| --- | --- |
| Home `/` | View hero slides, move previous/next or select a slide, browse testimonials and Foundation information. Open recent activities and announcements or their full lists. |
| Navigation | Open desktop menus or the mobile-width menu, follow links, open cart/account, switch English/Burmese where translated. Language preference is stored in the browser. |
| Register `/register` | Enter name, email and confirmed password. Submit to create and sign into an account. Show validation errors for invalid or duplicate details. |
| Login `/login` | Sign in with email/password. Protected pages redirect guests to login and can return them to the requested page. |
| Profile `/profile` | View the signed-in name and email. No profile editing form is exposed. |
| Logout | End the session from the account menu. Protected pages require sign-in again. |

## Public information

| Feature | Actions and cases |
| --- | --- |
| Announcements `/announcement` | Browse, search and page through active posts. Open a detail page, view content and attached media, return to the list. Loading, empty, error and missing-record states are shown. |
| Activities `/activities` | Browse, search and paginate active activities. Open details and view images or supported videos in the media gallery. Return to the list or retry a failed request. |
| Organization chart `/organization-chart` | Read the Foundation’s static organization chart. |
| Management Guide Book `/guide` | Navigation opens the page shell. No guide reader is connected. |
| Videos & Sermons and Publications `/media/videos`, `/media/publications` | Routes exist as page shells. No content browser is connected on these routes. |

## Training

| Feature | Actions and cases |
| --- | --- |
| ToT information `/training/tot` | Browse the information and profile carousels. Navigate to student teaching or teacher training collections. |
| Student and teacher videos `/training/student-videos`, `/training/teacher-videos` | Select Primary, Middle or High. Browse published courses, open a course and select a lesson. Collection and section remain in the route context. |
| Lesson player | Play supported YouTube or uploaded video, choose a lesson from the list and use previous/next when available. Missing content and failed loads have fallback states. |
| School Register `/training/school-register` | Complete school and representative details, choose a signature image, continue to class records, add/remove rows and submit. Validation, receipt, retry and idempotency are supported. The form uses Burmese labels. |

## Media library

| Feature | Actions and cases |
| --- | --- |
| Magazines & Journals `/media/magazines-journals` | Browse separate magazine/journal sections, open a PDF reader, close it and download the file. Missing covers use a placeholder. Legacy magazine/journal URLs redirect here. |
| Songs by Grade `/media/songsbygrade` | Expand a grade, browse its tracks and play/pause audio. Switch grades, load additional tracks and retry failed loads. |
| Dhamma School Songs `/media/dhammaschoolsongs` | Browse published songs with valid YouTube links and play the selected video. Invalid links are excluded. |

## Shopping and donations

| Feature | Actions and cases |
| --- | --- |
| Shop `/shop` | Browse active products, search and filter by category. Open product details, choose option buttons, inspect images/price/stock and add an available variant to the cart. Guests receive a sign-in message when adding. |
| Cart `/cart` | View server totals, change quantity, remove a line or clear the cart. Stock conflicts and unavailable items are surfaced. Variant quantity updates currently need a contract fix. |
| Checkout `/payment` | Enter delivery name, phone, address and township. Create an order from the cart, then choose a payment method and upload a slip. Order creation and payment submission are separate steps. |
| Orders `/orders` | Search/filter orders by status or category, open payment details, cancel eligible orders and resubmit rejected payments. Only the signed-in user’s orders are returned. |
| Donate `/donate` | View transfer details, copy account information, enter donor details and amount, choose a method and attach a JPG/PNG slip. Sign in if needed, then submit. A successful submission awaits review. Drafts and request keys support retry. |

## Boundaries and verification

- Website account, cart, orders and payment actions depend on the API session and CSRF cookies.
- Donation review and certificates are handled by the backend. A notification service module exists, but the website has no routed notification inbox.
- School registration currently posts to a relative `/api` URL. Check it on the deployed site when the API uses a different origin.
- Some media and training lists request only the first page. Check large catalogs for missing entries.
- Run `npm test`, `npm run lint` and `npm run build` here. See [Manual testing](MANUAL_TESTING.md) for browser checks.

## Customer data actions

| Data | Website actions |
| --- | --- |
| Account | Create an account, read profile, sign in and out. No profile update or delete form. |
| Cart | Create lines, read totals, update quantities, delete lines or clear. |
| Orders and payments | Create an order and submit payment, read history, cancel eligible orders and replace rejected payments. No order deletion. |
| Donations and school records | Submit and receive confirmation. No customer edit/delete after submission. |
| Published content | Read, search where available, play or download supported media. Editing belongs to the management dashboard. |
