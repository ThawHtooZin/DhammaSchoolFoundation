# Website manual testing

Use a staging API and test accounts. Do not transfer real money. Run each case in desktop and narrow mobile-width browsers where applicable.

## Setup

- Start Laravel and Vite using the project setup. Configure `VITE_API_BASE_URL` or the Vite proxy and confirm the API and CSRF cookie work.
- Prepare two public users and a management account. Seed active/inactive posts, image/video attachments, published/unpublished courses and lessons, PDF issues, grade audio, YouTube songs, categories and products with multiple variants. Include an out-of-stock variant.
- Prepare active payment methods with and without account details, orders in different states, and valid JPG/PNG slips plus invalid/oversized files. Use the dashboard for review actions.
- Record case ID, browser, result and evidence. Mark unavailable fixtures as blocked. For network cases use browser developer tools to simulate offline or failed requests, then restore the connection.

## Navigation and accounts

| ID | Steps | Expected |
| --- | --- | --- |
| W01 | Open Home. Use slide arrows and dots, then wait for autoplay. | Correct slide and counter change; no broken images. |
| W02 | Browse testimonials and home activity/announcement previews. Open a card and return. | Carousel and links work; detail matches the selected record. |
| W03 | Open each header menu at desktop and narrow width. Follow Training, Media, Shop, Donate, Activities, Announcements, Organization Chart and account links. | Correct route opens; menu and content remain usable without horizontal overflow. |
| W04 | Switch English/Burmese, visit translated pages and reload. | Translated labels update where supported and preference persists. Record untranslated labels. |
| W05 | Register with missing fields, invalid email, mismatched passwords and an existing email. | Validation appears; no account is created for invalid input. |
| W06 | Register a new test user with valid details. Open Profile. | Account is created and signed in. Name and email match. |
| W07 | Log out. Open `/cart` or `/orders` directly, then sign in. | Guest is sent to login and can return to the requested page. |
| W08 | Try an incorrect password, then valid credentials. Reload and log out. | Invalid login stays on form. Session survives reload and ends on logout. |
| W09 | Open Organization Chart, Guide, Videos & Sermons and Publications. | Chart renders. Guide and the last two routes currently show page shells. Record missing content as a gap. |

## Announcements and activities

| ID | Steps | Expected |
| --- | --- | --- |
| W10 | Open Announcements and Activities. Search for a known title, then a nonexistent title. Clear search. | Matching results, empty state and restored list are clear. |
| W11 | With more than one page, use Next and Previous on each list. | Page changes without duplicate or inactive records. |
| W12 | Open a post with several images/videos. Use gallery controls and return. | Correct media opens and navigation returns to the list. |
| W13 | Open a missing/inactive record URL, then simulate a failed list request and retry. | Not-found or error state is clear. Retry succeeds after restoring the API. |

## Training and registration

| ID | Steps | Expected |
| --- | --- | --- |
| W14 | Open ToT information and move through profile carousels. Open student and teacher collections. | Profiles and both destinations are accessible. |
| W15 | In each collection select Primary, Middle and High. Open a published course. | Only the selected collection and section appear. Empty sections have a clear state. |
| W16 | Select first, middle and last lessons. Use previous/next and reload a lesson URL. | Correct lesson and course remain selected. Boundary controls are disabled as appropriate. |
| W17 | Play a YouTube lesson and an uploaded video. Open an invalid lesson URL. | Valid media plays; missing/failed media and invalid routes show a recoverable state. |
| W18 | Open School Register as a guest. Leave required fields blank, then fill school/representative details and attach a valid signature. Continue. | Validation blocks incomplete details. Completed details carry to the register table. |
| W19 | Add class rows, edit counts and teacher details, remove a row, go back and continue. | Remaining rows and school details retain their values and order. |
| W20 | Submit a valid registration once. Check the receipt in the dashboard. Retry after a simulated interrupted response with unchanged data. | One stored submission for the same request key. Receipt shown on success. |
| W21 | Try an invalid signature file and submit with API unavailable. Check deployment with a separate API origin. | Invalid file is rejected, draft remains usable. Relative `/api/school-registers` may fail on a static host. Record the result. |

## Media library

| ID | Steps | Expected |
| --- | --- | --- |
| W22 | Open Magazines & Journals. Inspect each section, including an issue without a cover. | Issues are grouped correctly and a placeholder replaces the missing cover. |
| W23 | Read an issue, close with the close button and Escape, then download. Try an unavailable PDF. | Reader opens, focus returns on close, and download is available. Failed preview shows fallback guidance. |
| W24 | Expand a grade, play/pause a track, then play another and switch grades. | Audio controls work and only one track plays at a time. |
| W25 | Open Dhamma School Songs and play a valid video. Test an invalid link and failed request. | Valid video opens. Invalid sources are excluded and request failure offers retry. |

## Shop and orders

| ID | Steps | Expected |
| --- | --- | --- |
| W26 | Search Shop, filter categories and clear the filters. Open a product with multiple options and images, and switch gallery images. | Results and variant image, price and stock follow the selection. |
| W27 | Try an out-of-stock variant and a quantity above stock. Try adding as a guest, then sign in and add. | Invalid purchases are blocked. Signed-in add updates the cart. |
| W28 | Add two variants of one product. Open Cart and change each quantity. | Each line and total update independently. Known risk is a failed/wrong update because the variant ID is sent in the query. Record any mismatch. |
| W29 | Remove one line, clear the cart and reopen it. | Server-confirmed cart is empty after clearing. |
| W30 | Add items again. Start checkout with missing delivery fields, then complete them. | Invalid fields are reported. Valid checkout creates one pending-payment order and clears the cart. |
| W31 | Choose a payment method. Try an invalid slip, then a valid one. Submit and open Orders. | Validation prevents invalid upload. Payment becomes submitted and appears in order history. |
| W32 | Search/filter Orders by status and category. Open payment details. Use a second account. | Filters match the displayed orders. The second user cannot access the first user’s orders. |
| W33 | Cancel an eligible order. Attempt cancellation on an ineligible order. | Eligible order becomes cancelled and stock is restored. Ineligible cancellation is unavailable or rejected. |
| W34 | Have a reviewer reject a test payment. Open the order, read the reason and submit a replacement. | New payment is pending review; previous attempt remains in history. |
| W35 | Disconnect during cart or checkout requests, then reconnect and refresh before retrying. | Error is visible. Reconcile server state before another checkout to avoid duplicate orders. |

## Donations and recovery

| ID | Steps | Expected |
| --- | --- | --- |
| W36 | Open Donate as a guest. View methods, copy account details, fill the form and select a slip. Sign in when prompted. | Transfer details are visible. Draft and slip survive the sign-in flow. |
| W37 | Enter zero, fractional or missing amount, invalid phone or an oversized/non-JPG/PNG slip. | Relevant validation is shown and no valid submission is claimed. |
| W38 | Submit a valid donation with an available method. Review it in the dashboard. | Submission is acknowledged as received for review. Approval is handled by management. |
| W39 | Retry an interrupted unchanged submission. Test unavailable methods and rate limiting. | No duplicate for the same key. Errors remain actionable and data is retained where supported. |
| W40 | Navigate to an unknown URL, use keyboard Tab/Enter on menus and dialogs, and test narrow widths. | Not-found page is clear, focus is visible and controls remain usable. |

## Reporting

Record actual versus expected results, URL, account role, browser size and screenshots with personal details removed. Check server records for duplicate submissions and stock changes using the test environment.
