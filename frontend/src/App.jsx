import { Route, Routes } from 'react-router-dom'
import HomePage from './pages/HomePage.jsx'
import ToTPrimaryPage from './pages/ToT/ToTPrimaryPage.jsx'
import ToTMiddlePage from './pages/ToT/ToTMiddlePage.jsx'
import ToTHighPage from './pages/ToT/ToTHighPage.jsx'
import NotFoundPage from './pages/NotFoundPage.jsx'

function App() {
  return (
    <Routes>
      <Route path="/" element={<HomePage />} />
      {/* ToT */}
      <Route path="/tot/totprimary" element={<ToTPrimaryPage />} />
      <Route path="/tot/totmiddle" element={<ToTMiddlePage />} />
      <Route path="/tot/tothigh" element={<ToTHighPage />} />

      <Route path="*" element={<NotFoundPage />} />
    </Routes>
  )
}

export default App
