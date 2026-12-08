import { useEffect } from 'react'
import { Navigate, Route, Routes, useLocation } from 'react-router-dom'
import HomePage from './pages/HomePage.jsx'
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
<<<<<<< HEAD
import ToTInfoPage from './pages/ToT/ToTInfoPage.jsx'
import TrainingVideoCollectionPage from './pages/ToT/TrainingVideoCollectionPage.jsx'
import TrainingVideoCoursePage from './pages/ToT/TrainingVideoCoursePage.jsx'
import TrainingVideoLessonPage from './pages/ToT/TrainingVideoLessonPage.jsx'
=======
<<<<<<< Updated upstream
=======
import ToTInfoPage from './pages/ToT/ToTInfoPage.jsx'
import TrainingVideoCollectionPage from './pages/ToT/TrainingVideoCollectionPage.jsx'
import TrainingVideoLessonPage from './pages/ToT/TrainingVideoLessonPage.jsx'
>>>>>>> Stashed changes
>>>>>>> dc6be67 (Change: changes in courses)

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
      [/^\/training\/tot$/, 'ToT Information'],
      [/^\/training\/student-videos(?:\/.*)?$/, 'Student Teaching Videos'],
      [/^\/training\/teacher-videos(?:\/.*)?$/, 'Teacher Training Videos'],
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
<<<<<<< HEAD
      {/* Training */}
      <Route path="/training/tot" element={<ToTInfoPage />} />
      <Route path="/training/student-videos" element={<TrainingVideoCollectionPage collectionId="student" />} />
      <Route path="/training/student-videos/:courseId" element={<TrainingVideoCoursePage collectionId="student" />} />
      <Route path="/training/student-videos/:courseId/lessons/:lessonId" element={<TrainingVideoLessonPage collectionId="student" />} />
      <Route path="/training/teacher-videos" element={<TrainingVideoCollectionPage collectionId="teacher" />} />
      <Route path="/training/teacher-videos/:courseId" element={<TrainingVideoCoursePage collectionId="teacher" />} />
      <Route path="/training/teacher-videos/:courseId/lessons/:lessonId" element={<TrainingVideoLessonPage collectionId="teacher" />} />
      <Route path="/tot/totprimary" element={<Navigate to="/training/student-videos?category=primary" replace />} />
      <Route path="/tot/totmiddle" element={<Navigate to="/training/student-videos?category=middle" replace />} />
      <Route path="/tot/tothigh" element={<Navigate to="/training/student-videos?category=high" replace />} />
=======
<<<<<<< Updated upstream
      {/* ToT */}
      <Route path="/tot/totprimary" element={<ToTPrimaryPage />} />
      <Route path="/tot/totmiddle" element={<ToTMiddlePage />} />
      <Route path="/tot/tothigh" element={<ToTHighPage />} />
=======
      {/* Training */}
      <Route path="/training/tot" element={<ToTInfoPage />} />
      <Route path="/training/student-videos" element={<TrainingVideoCollectionPage collectionId="student" />} />
      <Route path="/training/student-videos/:courseId/lessons/:lessonId?" element={<TrainingVideoLessonPage collectionId="student" />} />
      <Route path="/training/teacher-videos" element={<TrainingVideoCollectionPage collectionId="teacher" />} />
      <Route path="/training/teacher-videos/:courseId/lessons/:lessonId?" element={<TrainingVideoLessonPage collectionId="teacher" />} />
      <Route path="/tot/totprimary" element={<Navigate to="/training/student-videos?category=primary" replace />} />
      <Route path="/tot/totmiddle" element={<Navigate to="/training/student-videos?category=middle" replace />} />
      <Route path="/tot/tothigh" element={<Navigate to="/training/student-videos?category=high" replace />} />
>>>>>>> Stashed changes
>>>>>>> dc6be67 (Change: changes in courses)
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
