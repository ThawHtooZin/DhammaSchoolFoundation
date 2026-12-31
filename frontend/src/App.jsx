import { useEffect, useLayoutEffect } from 'react'
import { Navigate, Route, Routes, useLocation } from 'react-router-dom'
import HomePage from './pages/HomePage.jsx'
import VideosSermonsPage from './pages/Media/VideosSermonsPage.jsx'
import PublicationsPage from './pages/Media/PublicationsPage.jsx'
import MagazinesJournalsPage from './pages/Media/MagazinesJournalsPage.jsx'
import SongsByGradePage from './pages/Media/SongsByGradePage.jsx'
import DhammaSchoolSongsPage from './pages/Media/DhammaSchoolSongsPage.jsx'
import ShopPage from './pages/ShopPage.jsx'
import ActivitiesPage from './pages/ActivitiesPage.jsx'
import AnnouncementPage from './pages/AnnouncementPage.jsx'
import AnnouncementDetailPage from './pages/AnnouncementDetailPage.jsx'
import ActivityDetailPage from './pages/ActivityDetailPage.jsx'
import GuidePage from './pages/GuidePage.jsx'
import OrganizationChartPage from './pages/OrganizationChartPage.jsx'
import NotFoundPage from './pages/NotFoundPage.jsx'
import AuthPage from './pages/AuthPage.jsx'
import CartPage from './pages/CartPage.jsx'
import PaymentPage from './pages/PaymentPage.jsx'
import DonatePage from './pages/DonatePage.jsx'
import ProfilePage from './pages/ProfilePage.jsx'
import OrdersPage from './pages/OrdersPage.jsx'
import PolicyPage from './pages/PolicyPage.jsx'
import DeleteAccountPage from './pages/DeleteAccountPage.jsx'
import ContactPage from './pages/ContactPage.jsx'
import RequireAuth from './auth/RequireAuth.jsx'
import ToTGradeDetailPage from './pages/ToT/ToTGradeDetailPage.jsx'
import ToTLessonDetailPage from './pages/ToT/ToTLessonDetailPage.jsx'
import ToTInfoPage from './pages/ToT/ToTInfoPage.jsx'
import TrainingVideoCollectionPage from './pages/ToT/TrainingVideoCollectionPage.jsx'
import TrainingVideoLessonPage from './pages/ToT/TrainingVideoLessonPage.jsx'
import SchoolRegisterPage from './pages/ToT/SchoolRegisterPage.jsx'
import { useLanguage } from './i18n/useLanguage.js'

function App() {
  const { pathname } = useLocation()
  const { t } = useLanguage()

  useLayoutEffect(() => {
    window.scrollTo(0, 0)
  }, [pathname])

  useEffect(() => {
    const titles = [
      [/^\/$/, 'Home'],
      [/^\/login$/, 'Login'],
      [/^\/register$/, 'Register'],
      [/^\/cart$/, 'Cart'],
      [/^\/payment$/, 'Payment'],
      [/^\/donate$/, 'Donate'],
      [/^\/profile$/, 'Profile'],
      [/^\/orders$/, 'Orders'],
      [/^\/training\/tot$/, 'ToT Information'],
      [/^\/training\/school-register$/, 'School Register'],
      [/^\/training\/student-videos(?:\/.*)?$/, 'Student Teaching Videos'],
      [/^\/training\/teacher-videos(?:\/.*)?$/, 'Teacher Training Videos'],
      [/^\/tot\/totprimary$/, 'Primary School'],
      [/^\/tot\/totmiddle$/, 'Middle School'],
      [/^\/tot\/tothigh$/, 'High School'],
      [/^\/tot\/grade\/[^/]+$/, 'Grade Lessons'],
      [/^\/tot\/grade\/[^/]+\/lesson\/[^/]+$/, 'Lesson'],
      [/^\/media\/videos$/, 'Videos & Sermons'],
      [/^\/media\/publications$/, 'Publications'],
      [/^\/media\/magazines-journals$/, 'Magazines & Journals'],
      [/^\/media\/(?:magazines|journals)$/, 'Magazines & Journals'],
      [/^\/media\/songsbygrade$/, 'Songs by Grade'],
      [/^\/media\/dhammaschoolsongs$/, 'Dhamma School Songs'],
      [/^\/shop$/, 'Shop'],
      [/^\/activities\/[^/]+$/, 'Activity Details'],
      [/^\/activities$/, 'Activities'],
      [/^\/announcement\/[^/]+$/, 'Announcement Details'],
      [/^\/announcement$/, 'Announcements'],
      [/^\/guide$/, 'Management Guide Book'],
      [/^\/organization-chart\/?$/, 'Organization Chart'],
      [/^\/privacy-policy\/?$/, 'Privacy Policy'],
      [/^\/contact-us\/?$/, 'Contact us'],
      [/^\/delete-account\/?$/, 'Delete account'],
    ]
    const match = titles.find(([pattern]) => pattern.test(pathname))
    const pageTitle = match?.[1] || 'Page Not Found'
    const localizableTitles = ['Magazines & Journals', 'Songs by Grade', 'Dhamma School Songs', 'Donate', 'Organization Chart', 'Privacy Policy', 'Delete account', 'Contact us']
    const displayTitle = localizableTitles.includes(pageTitle) ? t(pageTitle) : pageTitle
    document.title = pathname === '/'
      ? 'Dhamma School Foundation'
      : `${displayTitle} | Dhamma School Foundation`
  }, [pathname, t])

  return (
    <Routes>
      <Route path="/" element={<HomePage />} />
      <Route path="/login" element={<AuthPage key="login" mode="login" />} />
      <Route path="/register" element={<AuthPage key="register" mode="register" />} />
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
      {/* Training */}
      <Route path="/training/tot" element={<ToTInfoPage />} />
      <Route
        path="/training/school-register"
        element={
          <RequireAuth>
            <SchoolRegisterPage />
          </RequireAuth>
        }
      />
      <Route path="/training/student-videos" element={<TrainingVideoCollectionPage collectionId="student" />} />
      <Route path="/training/student-videos/:courseId/lessons/:lessonId?" element={<TrainingVideoLessonPage collectionId="student" />} />
      <Route path="/training/teacher-videos" element={<TrainingVideoCollectionPage collectionId="teacher" />} />
      <Route path="/training/teacher-videos/:courseId/lessons/:lessonId?" element={<TrainingVideoLessonPage collectionId="teacher" />} />
      <Route path="/tot/totprimary" element={<Navigate to="/training/student-videos?category=primary" replace />} />
      <Route path="/tot/totmiddle" element={<Navigate to="/training/student-videos?category=middle" replace />} />
      <Route path="/tot/tothigh" element={<Navigate to="/training/student-videos?category=high" replace />} />
      <Route path="/tot/grade/:gradeId" element={<ToTGradeDetailPage />} />
      <Route path="/tot/grade/:gradeId/lesson/:lessonId" element={<ToTLessonDetailPage />} />

      {/* Media */}
      <Route path="/media/videos" element={<VideosSermonsPage />} />
      <Route path="/media/publications" element={<PublicationsPage />} />
      <Route path="/media/magazines-journals" element={<MagazinesJournalsPage />} />
      <Route path="/media/magazines" element={<Navigate to="/media/magazines-journals" replace />} />
      <Route path="/media/journals" element={<Navigate to="/media/magazines-journals" replace />} />
      <Route path="/media/songsbygrade" element={<SongsByGradePage />} />
      <Route path="/media/dhammaschoolsongs" element={<DhammaSchoolSongsPage />} />

      {/* Other navigation pages */}
      <Route path="/shop" element={<ShopPage />} />
      <Route path="/donate" element={<DonatePage />} />
      <Route path="/privacy-policy" element={<PolicyPage />} />
      <Route path="/contact-us" element={<ContactPage />} />
      <Route path="/delete-account" element={<DeleteAccountPage />} />
      <Route path="/activities" element={<ActivitiesPage />} />
      <Route path="/activities/:id" element={<ActivityDetailPage />} />
      <Route path="/announcement" element={<AnnouncementPage />} />
      <Route path="/announcement/:id" element={<AnnouncementDetailPage />} />
      <Route path="/guide" element={<GuidePage />} />
      <Route path="/organization-chart" element={<OrganizationChartPage />} />

      <Route path="*" element={<NotFoundPage />} />
    </Routes>
  )
}

export default App
