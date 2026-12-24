import Atmosphere from './components/Atmosphere'
import { lazy, Suspense } from 'react'
import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom'
import { Loading } from './components/Common'
import Landing from './pages/Landing'
import AuthLayout from './layouts/AuthLayout'
import { session } from './services/api'

const MapPage = lazy(() => import('./pages/MapPage'))
const Chat = lazy(() => import('./pages/Chat'))
const Shell = lazy(() => import('./layouts/DashboardLayout'))
const Dashboard = lazy(() => import('./pages/Dashboard'))
const Profile = lazy(() => import('./pages/Profile'))
const Trends = lazy(() => import('./pages/Trends'))
const Analysis = lazy(() => import('./pages/Analysis'))
const Campaigns = lazy(() => import('./pages/Campaigns'))
const History = lazy(() => import('./pages/History'))

function Private() {
  return session.get() ? <Shell /> : <Navigate to="/masuk" replace />
}
export default function App() {
  return (
    <BrowserRouter>
      <Atmosphere />
      <Suspense fallback={<Loading />}>
        <Routes>
          <Route path="/" element={<Landing />} />
          <Route path="/masuk" element={<AuthLayout key="login" />} />
          <Route path="/daftar" element={<AuthLayout key="register" register />} />
          <Route path="/app" element={<Private />}>
            <Route index element={<Dashboard />} />
            <Route path="profil" element={<Profile />} />
            <Route path="chat" element={<Chat />} />
            <Route path="peta" element={<MapPage />} />
            <Route path="tren" element={<Trends />} />
            <Route path="peluang/:id?" element={<Analysis />} />
            <Route path="kampanye" element={<Campaigns />} />
            <Route path="riwayat" element={<History />} />
          </Route>
          <Route path="*" element={<Navigate to="/" replace />} />
        </Routes>
      </Suspense>
    </BrowserRouter>
  )
}
