import * as Dialog from '@radix-ui/react-dialog'
import { useEffect, useState } from 'react'
import { Link, NavLink, Navigate, Outlet, useLocation, useNavigate } from 'react-router-dom'
import {
  LayoutDashboard,
  MapPinned,
  MessagesSquare,
  ChartNoAxesCombined,
  Lightbulb,
  Megaphone,
  History,
  Store,
  LogOut,
  Menu,
  X,
  ChevronRight,
  Sparkles,
} from 'lucide-react'
import { Loading, Logo, Notice, Retry } from '../components/Common'
import { Button } from '../components/ui/button'
import { useAction, useData } from '../hooks/useData'
import api, { session } from '../services/api'
import '../workspace.css'

const links = [
  ['', LayoutDashboard, 'Dashboard'],
  ['tren', ChartNoAxesCombined, 'Tren pasar'],
  ['peta', MapPinned, 'Peta usaha'],
  ['peluang', Lightbulb, 'Peluang usaha'],
  ['chat', MessagesSquare, 'Chat usaha'],
  ['kampanye', Megaphone, 'Studio Kampanye'],
  ['riwayat', History, 'Riwayat'],
  ['profil', Store, 'Profil usaha'],
]

export default function DashboardLayout() {
  const { pathname } = useLocation()
  const navigate = useNavigate()
  const [open, setOpen] = useState(false)
  const user = useData('/profile')
  const dashboard = useData('/dashboard')
  const { busy, error, run } = useAction()
  const [toast, setToast] = useState('')
  const title = links.find(([slug]) => slug === (pathname.split('/')[2] || ''))?.[2]
  useEffect(() => {
    document.title = title + ' • NusaTrend AI'
    window.scrollTo(0, 0)
    return () => {
      document.title = 'NusaTrend AI'
    }
  }, [pathname, title])
  useEffect(() => {
    if (!toast) return
    const timer = setTimeout(() => setToast(''), 3200)
    return () => clearTimeout(timer)
  }, [toast])
  function logout() {
    run(async () => {
      await api.post('/logout')
      session.end()
      navigate('/masuk', { replace: true })
    })
  }
  if (user.error || dashboard.error)
    return (
      <div className="wrap">
        <Retry
          message={user.error || dashboard.error}
          again={() => {
            user.reload()
            dashboard.reload()
          }}
        />
      </div>
    )
  if (user.loading || dashboard.loading)
    return (
      <div className="wrap">
        <Loading />
      </div>
    )
  const { business, options } = dashboard.data
  if (!business && pathname != '/app/profil') return <Navigate to="/app/profil" replace />
  const side = (
    <>
      <Logo />
      <nav aria-label="Navigasi aplikasi">
        {links.map(([slug, Icon, label]) => (
          <NavLink
            key={label}
            end={!slug}
            to={slug ? '/app/' + slug : '/app'}
            onClick={() => setOpen(false)}
          >
            <Icon />
            {label}
          </NavLink>
        ))}
      </nav>
      <div className="side-footer">
        <div className="mode">
          <Sparkles />
          <span>{options.gemini ? 'Gemini dikonfigurasi' : 'Aturan lokal'}</span>
        </div>
        <Notice error message={error} />
        <Button variant="ghost" busy={busy} onClick={logout}>
          <LogOut />
          Keluar
        </Button>
      </div>
    </>
  )
  return (
    <div className="workspace">
      <aside className="side">{side}</aside>
      <div className="desk">
        <header className="row">
          <div className="flex items-center gap-2">
            <Dialog.Root open={open} onOpenChange={setOpen}>
              <Dialog.Trigger className="drawer-trigger" aria-label="Buka menu">
                <Menu />
              </Dialog.Trigger>
              <Dialog.Portal>
                <Dialog.Overlay className="overlay" />
                <Dialog.Content aria-describedby={undefined} className="drawer side">
                  <Dialog.Title className="sr-only">Menu utama</Dialog.Title>
                  <Dialog.Close className="absolute top-6 right-3 p-2" aria-label="Tutup menu">
                    <X />
                  </Dialog.Close>
                  {side}
                </Dialog.Content>
              </Dialog.Portal>
            </Dialog.Root>
            <span className="crumb">{title}</span>
          </div>
          <div className="actions">
            {options.mode === 'demo' && <span className="badge amber">Data simulasi</span>}
            <Link className="identity" to="/app/profil">
              <i>{user.data.name.slice(0, 1).toUpperCase()}</i>
              <span>{user.data.name}</span>
              <ChevronRight />
            </Link>
          </div>
        </header>
        <main>
          <Outlet
            context={{
              user: user.data,
              home: dashboard.data,
              notify: setToast,
              refresh: dashboard.reload,
              refreshUser: user.reload,
            }}
          />
        </main>
      </div>
      {toast && (
        <div className="toast">
          <Notice message={toast} />
        </div>
      )}
    </div>
  )
}
