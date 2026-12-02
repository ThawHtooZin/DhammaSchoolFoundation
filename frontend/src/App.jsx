import { Route, Routes } from 'react-router-dom'
import HomePage from './pages/HomePage.jsx'
import ToTPrimaryPage from './pages/ToT/ToTPrimaryPage.jsx'
import ToTMiddlePage from './pages/ToT/ToTMiddlePage.jsx'
import ToTHighPage from './pages/ToT/ToTHighPage.jsx'
import PhotoGalleryPage from './pages/Media/PhotoGalleryPage.jsx'
import VideosSermonsPage from './pages/Media/VideosSermonsPage.jsx'
import PublicationsPage from './pages/Media/PublicationsPage.jsx'
import SalesPage from './pages/SalesPage.jsx'
import ActivitiesPage from './pages/ActivitiesPage.jsx'
import AnnouncementPage from './pages/AnnouncementPage.jsx'
import GuidePage from './pages/GuidePage.jsx'
import NotFoundPage from './pages/NotFoundPage.jsx'
import AuthPage from './pages/AuthPage.jsx'

function App() {
  return (
    <Routes>
      <Route path="/" element={<HomePage />} />
      <Route path="/login" element={<AuthPage mode="login" />} />
      <Route path="/register" element={<AuthPage mode="register" />} />
      {/* ToT */}
      <Route path="/tot/totprimary" element={<ToTPrimaryPage />} />
      <Route path="/tot/totmiddle" element={<ToTMiddlePage />} />
      <Route path="/tot/tothigh" element={<ToTHighPage />} />

      {/* Media */}
      <Route path="/media/photos" element={<PhotoGalleryPage />} />
      <Route path="/media/videos" element={<VideosSermonsPage />} />
      <Route path="/media/publications" element={<PublicationsPage />} />

      {/* Other navigation pages */}
      <Route path="/sales" element={<SalesPage />} />
      <Route path="/activities" element={<ActivitiesPage />} />
      <Route path="/announcement" element={<AnnouncementPage />} />
      <Route path="/guide" element={<GuidePage />} />

      <Route path="*" element={<NotFoundPage />} />
    </Routes>
  )
}

export default App
