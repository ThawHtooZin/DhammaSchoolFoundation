# Frontend code map

This map follows the frontend from the browser entry point to routes, shared UI, state, and API requests. Paths below are relative to `frontend/`.

## Main connection map

```mermaid
flowchart TD
  index[ index.html ] --> main[src/main.jsx]
  main --> css[src/index.css]
  main --> providers[AuthProvider · ShopProvider · LanguageProvider]
  providers --> app[src/App.jsx]
  app --> routes{React Router routes}

  routes --> home[HomePage]
  routes --> general[General pages]
  routes --> media[Media pages]
  routes --> training[Training / ToT pages]
  routes --> commerce[Shop / cart / payment / account]

  home --> homeSections[HomePage components]
  homeSections --> publicServices[activitiesApi · announcementsApi]
  general --> PageLayout[PageLayout]
  media --> PageLayout
  training --> PageLayout
  commerce --> PageLayout
  PageLayout --> shell[Header · Banner · Footer]

  general --> publicServices
  media --> mediaApi[mediaApi]
  training --> totApi[totApi]
  commerce --> shopState[ShopProvider / useShop]
  commerce --> authState[AuthProvider / useAuth]
  shopState --> commerceServices[cartApi · ordersApi · paymentsApi · itemsApi]
  authState --> authApi[authApi]

  publicServices --> publicRequest[publicContentApi]
  mediaApi --> publicRequest
  totApi --> publicRequest
  commerceServices --> commerceRequest[commerceApi]
  authApi --> backend[(Laravel API)]
  publicRequest --> backend
  commerceRequest --> backend
```

## App startup and shared layers

| File | Role |
| --- | --- |
| `index.html` | HTML document and React mount element. |
| `src/main.jsx` | Mounts React, imports global CSS, enables browser routing, and wraps the app in auth, shop, and language providers. |
| `src/App.jsx` | Declares all URL routes, page components, auth gates, redirects, and document titles. Start here to find which page handles a URL. |
| `src/index.css` | Global styles and Tailwind entry point. |
| `src/components/PageLayout.jsx` | Shared page frame: `Header`, `Banner`, page content, and `Footer`. Home and auth pages compose some of these directly. |
| `src/components/Header.jsx` | Main navigation; reads auth and shop state and language. |
| `src/components/Banner.jsx`, `Footer.jsx` | Shared page banner and footer. |
| `src/auth/` | Auth context, hook, and `RequireAuth` route guard. |
| `src/shop/` | Shop context/provider, cart state, API-to-UI mappers, product helpers, and product artwork. |
| `src/i18n/` | Language context/provider, `useLanguage` hook, and translations. |
| `src/services/` | HTTP/API modules used by pages and providers. |
| `src/utils/`, `src/data/` | Reusable transformations, navigation helpers, and local training data. |

Provider flow in `main.jsx`:

```text
BrowserRouter
└─ AuthProvider       → authApi.js → Laravel session endpoints
   └─ ShopProvider    → cartApi.js → commerceApi.js
      └─ LanguageProvider → translations.js
         └─ App.jsx
```

## URL → page → main dependencies

| URL | Page file | Main connections |
| --- | --- | --- |
| `/` | `src/pages/HomePage.jsx` | `AboutSection`, `ActivitiesSection`, `AnnouncementSection`, `ImageSlider`; latest activities and announcements use their API services. |
| `/login`, `/register` | `src/pages/AuthPage.jsx` | `authApi.js`, `useAuth`, `Header`, `Footer`. |
| `/activities` | `src/pages/ActivitiesPage.jsx` | `activitiesApi.js`, `PageLayout`, public content media helpers. |
| `/activities/:id` | `src/pages/ActivityDetailPage.jsx` | `activitiesApi.js`, `ContentMediaGallery`, `PageLayout`. |
| `/announcement` | `src/pages/AnnouncementPage.jsx` | `announcementsApi.js`, `PageLayout`, public content media helpers. |
| `/announcement/:id` | `src/pages/AnnouncementDetailPage.jsx` | `announcementsApi.js`, `ContentMediaGallery`, `PageLayout`. |
| `/media/videos` | `src/pages/Media/VideosSermonsPage.jsx` | `PageLayout`. |
| `/media/publications` | `src/pages/Media/PublicationsPage.jsx` | `PageLayout`. |
| `/media/magazines-journals` | `src/pages/Media/MagazinesJournalsPage.jsx` | `mediaApi.js`, `MagazineJournalCard`, shared media UI. |
| `/media/songsbygrade` | `src/pages/Media/SongsByGradePage.jsx` | `mediaApi.js`, `AudioTrackPlayer`, shared media UI. |
| `/media/dhammaschoolsongs` | `src/pages/Media/DhammaSchoolSongsPage.jsx` | `mediaApi.js`, `AudioTrackPlayer`, shared media UI. |
| `/training/tot` | `src/pages/ToT/ToTInfoPage.jsx` | `totProfiles.js`, `TrainingContentContainer`, `PageLayout`. |
| `/training/student-videos` | `src/pages/ToT/TrainingVideoCollectionPage.jsx` | `totApi.js`, `TrainingCategoryTabs`, `TrainingContentContainer`. |
| `/training/student-videos/:courseId/lessons/:lessonId?` | `src/pages/ToT/TrainingVideoLessonPage.jsx` | `totApi.js`, `TotLessonMedia`, `Header`. |
| `/training/teacher-videos` | `src/pages/ToT/TrainingVideoCollectionPage.jsx` | Same collection page, configured for the teacher collection. |
| `/training/teacher-videos/:courseId/lessons/:lessonId?` | `src/pages/ToT/TrainingVideoLessonPage.jsx` | Same lesson page, configured for the teacher collection. |
| `/tot/grade/:gradeId` | `src/pages/ToT/ToTGradeDetailPage.jsx` | `totApi.js`, `PageLayout`; displays a grade and its lessons. |
| `/tot/grade/:gradeId/lesson/:lessonId` | `src/pages/ToT/ToTLessonDetailPage.jsx` | `totApi.js`, `totLessonNavigation.js`, `TotLessonMedia`. |
| `/shop` | `src/pages/ShopPage.jsx` | `itemsApi.js`, `useShop`, product mapping and `ItemImage`. |
| `/cart` | `src/pages/CartPage.jsx` | Auth-gated; `useShop`, `PageLayout`, `ItemImage`. |
| `/payment` | `src/pages/PaymentPage.jsx` | Auth-gated; cart checkout, payment method, and order services. |
| `/orders` | `src/pages/OrdersPage.jsx` | Auth-gated; `ordersApi.js`, commerce mappers. |
| `/profile` | `src/pages/ProfilePage.jsx` | Auth-gated; `useAuth`, `PageLayout`. |
| `*` | `src/pages/NotFoundPage.jsx` | Fallback for unmatched URLs. |

`App.jsx` also routes `/tot/totprimary`, `/tot/totmiddle`, and `/tot/tothigh` to category redirects, and redirects `/media/magazines` and `/media/journals` to `/media/magazines-journals`.

## API and data flow

```mermaid
flowchart LR
  page[Pages / UI] --> publicApis[activitiesApi · announcementsApi · mediaApi · totApi]
  publicApis --> pbase[publicContentApi]
  page --> itemApi[itemsApi]
  page --> authService[authApi]
  page --> commerceApis[cartApi · ordersApi · paymentsApi]
  shop[ShopProvider] --> commerceApis
  commerceApis --> cbase[commerceApi]
  pbase --> api[(Laravel API)]
  itemApi --> api
  authService --> api
  cbase --> api
  commerceApis --> mappers[commerceMappers.js]
  mappers --> shop
```

- `publicContentApi.js` supplies the shared public-content request and response checks. Activities, announcements, media, and ToT services build their endpoint calls on it.
- `commerceApi.js` supplies credentialed shop requests and CSRF handling. Cart, order, and payment services build on it.
- `authApi.js` handles login, registration, current-user, and logout requests using the Laravel session.
- `itemsApi.js` fetches paginated shop items. `shop/products.js` maps item data for display and formats MMK amounts; `commerceMappers.js` maps cart/order responses.
- In local development, `vite.config.js` proxies `/api` and `/sanctum` to the backend. `VITE_API_BASE_URL` can point to the deployed API.

## Not currently connected to routes

These page components exist in `src/pages/` but are not imported or routed by `src/App.jsx` at the time this map was written: `AboutPage.jsx`, `ContactPage.jsx`, `PolicyPage.jsx`, `ToT/ToTLandingPage.jsx`, and the `ToTPrimaryPage.jsx`, `ToTMiddlePage.jsx`, and `ToTHighPage.jsx` wrappers. The currently active ToT category URLs use redirects to the training video collection instead.

## Where to make common changes

| Change | Start with |
| --- | --- |
| Add or change a URL | `src/App.jsx` |
| Change a page's content or layout | The corresponding file in `src/pages/` |
| Change shared navigation or site frame | `src/components/Header.jsx`, `PageLayout.jsx`, `Banner.jsx`, or `Footer.jsx` |
| Change API URL/response handling | The relevant module in `src/services/` |
| Change shared cart behavior | `src/shop/ShopProvider.jsx` and the relevant commerce service |
| Change auth/session behavior | `src/auth/AuthContext.jsx` and `src/services/authApi.js` |
| Change translations/language behavior | `src/i18n/` |
| Change training category or lesson routing helpers | `src/data/trainingCategories.js` and `src/utils/totLessonNavigation.js` |
