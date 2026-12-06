import { useEffect } from 'react'
import { Route, Routes, useLocation } from 'react-router-dom'
import HomePage from './pages/HomePage.jsx'
import ToTPrimaryPage from './pages/ToT/ToTPrimaryPage.jsx'
import ToTMiddlePage from './pages/ToT/ToTMiddlePage.jsx'
import ToTHighPage from './pages/ToT/ToTHighPage.jsx'
import PhotoGalleryPage from './pages/Media/PhotoGalleryPage.jsx'
import VideosSermonsPage from './pages/Media/VideosSermonsPage.jsx'
import PublicationsPage from './pages/Media/PublicationsPage.jsx'
import ShopPage from './pages/ShopPage.jsx'
import ActivitiesPage from './pages/ActivitiesPage.jsx'
import AnnouncementPage from './pages/AnnouncementPage.jsx'
import AnnouncementDetailPage from './pages/AnnouncementDetailPage.jsx'
import ActivityDetailPage from './pages/ActivityDetailPage.jsx'
import GuidePage from './pages/GuidePage.jsx'
import NotFoundPage from './pages/NotFoundPage.jsx'
import AuthPage from './pages/AuthPage.jsx'
import CartPage from './pages/CartPage.jsx'
import PaymentPage from './pages/PaymentPage.jsx'
import ProfilePage from './pages/ProfilePage.jsx'
import OrdersPage from './pages/OrdersPage.jsx'
import RequireAuth from './auth/RequireAuth.jsx'
import ToTGradeDetailPage from './pages/ToT/ToTGradeDetailPage.jsx'
import ToTLessonDetailPage from './pages/ToT/ToTLessonDetailPage.jsx'

function App() {
  const { pathname } = useLocation()

  useEffect(() => {
    const titles = [
      [/^\/$/, 'Home'],
      [/^\/login$/, 'Login'],
      [/^\/register$/, 'Register'],
      [/^\/cart$/, 'Cart'],
      [/^\/payment$/, 'Payment'],
      [/^\/profile$/, 'Profile'],
      [/^\/orders$/, 'Orders'],
      [/^\/tot\/totprimary$/, 'Primary School'],
      [/^\/tot\/totmiddle$/, 'Middle School'],
      [/^\/tot\/tothigh$/, 'High School'],
      [/^\/tot\/grade\/[^/]+$/, 'Grade Lessons'],
      [/^\/tot\/grade\/[^/]+\/lesson\/[^/]+$/, 'Lesson'],
      [/^\/media\/photos$/, 'Photo Gallery'],
      [/^\/media\/videos$/, 'Videos & Sermons'],
      [/^\/media\/publications$/, 'Publications'],
      [/^\/shop$/, 'Shop'],
      [/^\/activities\/[^/]+$/, 'Activity Details'],
      [/^\/activities$/, 'Activities'],
      [/^\/announcement\/[^/]+$/, 'Announcement Details'],
      [/^\/announcement$/, 'Announcements'],
      [/^\/guide$/, 'Management Guide Book'],
    ]
    const match = titles.find(([pattern]) => pattern.test(pathname))
    const pageTitle = match?.[1] || 'Page Not Found'
    document.title = pathname === '/'
      ? 'Dhamma School Foundation'
      : `${pageTitle} | Dhamma School Foundation`
  }, [pathname])

  return (
    <Routes>
      <Route path="/" element={<HomePage />} />
      <Route path="/login" element={<AuthPage mode="login" />} />
      <Route path="/register" element={<AuthPage mode="register" />} />
      <Route
        path="/cart"
        element={
          <RequireAuth>
            <CartPage />
          </RequireAuth>
        }
      />
      <Route
        path="/payment"
        element={
          <RequireAuth>
            <PaymentPage />
          </RequireAuth>
        }
      />
      <Route
        path="/profile"
        element={
          <RequireAuth>
            <ProfilePage />
          </RequireAuth>
        }
      />
      <Route
        path="/orders"
        element={
          <RequireAuth>
            <OrdersPage />
          </RequireAuth>
        }
      />
      {/* ToT */}
      <Route path="/tot/totprimary" element={<ToTPrimaryPage />} />
      <Route path="/tot/totmiddle" element={<ToTMiddlePage />} />
      <Route path="/tot/tothigh" element={<ToTHighPage />} />
      <Route path="/tot/grade/:gradeId" element={<ToTGradeDetailPage />} />
      <Route path="/tot/grade/:gradeId/lesson/:lessonId" element={<ToTLessonDetailPage />} />

      {/* Media */}
      <Route path="/media/photos" element={<PhotoGalleryPage />} />
      <Route path="/media/videos" element={<VideosSermonsPage />} />
      <Route path="/media/publications" element={<PublicationsPage />} />

      {/* Other navigation pages */}
      <Route path="/shop" element={<ShopPage />} />
      <Route path="/activities" element={<ActivitiesPage />} />
      <Route path="/activities/:id" element={<ActivityDetailPage />} />
      <Route path="/announcement" element={<AnnouncementPage />} />
      <Route path="/announcement/:id" element={<AnnouncementDetailPage />} />
      <Route path="/guide" element={<GuidePage />} />

      <Route path="*" element={<NotFoundPage />} />
    </Routes>
  )
}

export default App
