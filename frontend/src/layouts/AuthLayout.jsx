import { useState } from 'react'
import { Link, Navigate, useLocation, useNavigate, useSearchParams } from 'react-router-dom'
import { Eye, EyeOff, ArrowRight } from 'lucide-react'
import { Logo, Notice } from '../components/Common'
import { Button } from '../components/ui/button'
import { useAction } from '../hooks/useData'
import { formValues } from '../lib/utils'
import api, { session } from '../services/api'

export default function AuthLayout({ register = false }) {
  const [show, setShow] = useState(false)
  const [query] = useSearchParams()
  const navigate = useNavigate()
  const { state } = useLocation()
  const { run, busy, error } = useAction()
  if (session.get()) return <Navigate to="/app" replace />
  function submit(e) {
    e.preventDefault()
    const fields = formValues(e)
    run(async () => {
      if (register) {
        await api.post('/register', fields)
        navigate('/masuk?baru=1', { replace: true, state: { email: fields.email } })
      } else {
        const result = await api.post('/login', fields)
        session.start(result.token)
        navigate('/app', { replace: true })
      }
    })
  }
  return (
    <main className="auth">
      <div className="auth-panel">
        <Logo />
        <form onSubmit={submit}>
          <h1>{register ? 'Buat akun' : 'Selamat datang kembali'}</h1>
          <p>
            {register
              ? 'Daftar untuk mulai mencari peluang usaha.'
              : 'Masuk untuk melanjutkan analisis usahamu.'}
          </p>
          {query.has('baru') && <Notice message="Akun berhasil dibuat. Silakan masuk." />}
          {query.has('expired') && <Notice error message="Sesimu berakhir. Silakan masuk lagi." />}
          <Notice message={error} error />
          {register && (
            <label>
              Nama lengkap
              <input required name="name" maxLength={100} autoComplete="name" placeholder="Nama kamu" />
            </label>
          )}
          <label>
            Email
            <input
              required
              type="email"
              name="email"
              defaultValue={state?.email || ''}
              autoComplete="email"
              maxLength={255}
              placeholder="nama@email.com"
            />
          </label>
          <label>
            Kata sandi
            <span className="password">
              <input
                required
                name="password"
                autoComplete={register ? 'new-password' : 'current-password'}
                type={show ? 'text' : 'password'}
                minLength={register ? 8 : undefined}
                maxLength={255}
                placeholder={register ? 'Minimal 8 karakter' : 'Masukkan kata sandi'}
              />
              <button
                aria-label={show ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'}
                type="button"
                onClick={() => setShow(!show)}
              >
                {show ? <EyeOff /> : <Eye />}
              </button>
            </span>
          </label>
          {register && (
            <label>
              Konfirmasi kata sandi
              <input
                required
                name="password_confirmation"
                autoComplete="new-password"
                type={show ? 'text' : 'password'}
                minLength={8}
                placeholder="Ulangi kata sandi"
              />
            </label>
          )}
          <Button busy={busy} type="submit" className="w-full">
            {register ? 'Daftar' : 'Masuk'}
            <ArrowRight />
          </Button>
          <p className="text-center">
            {register ? 'Sudah punya akun?' : 'Belum punya akun?'}{' '}
            <Link className="accent" to={register ? '/masuk' : '/daftar'}>
              {register ? 'Masuk' : 'Daftar gratis'}
            </Link>
          </p>
        </form>
      </div>
      <div className="auth-photo">
        <img src="/umkm.webp" alt="Pemilik kedai memeriksa tren dari tablet" />
      </div>
    </main>
  )
}
