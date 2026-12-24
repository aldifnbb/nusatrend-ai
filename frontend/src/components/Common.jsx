import { Link } from 'react-router-dom'
import { AlertCircle, CircleCheck, Inbox, RefreshCw } from 'lucide-react'
import { Button } from './ui/button'
export function Logo() {
  return (
    <Link className="brand" to="/">
      <img src="/favicon.svg" width="38" height="38" alt="" />
      <span>
        NusaTrend <em>AI</em>
      </span>
    </Link>
  )
}
export function Notice({ message, error = false }) {
  if (!message) return null
  return (
    <div role={error ? 'alert' : 'status'} className={error ? 'notice error' : 'notice'}>
      {error ? <AlertCircle /> : <CircleCheck />}
      {message}
    </div>
  )
}
export function Loading() {
  return (
    <div className="space-y-4 py-8" role="status">
      <span className="sr-only">Memuat data…</span>
      {[1, 2, 3].map((x) => (
        <div key={x} className="h-24 rounded-xl bg-slate-100 animate-pulse" />
      ))}
    </div>
  )
}
export function Empty({ title, children }) {
  return (
    <div className="empty">
      <Inbox />
      <h3>{title}</h3>
      {children}
    </div>
  )
}
export function Retry({ message, again }) {
  return (
    <div className="card my-6">
      <Notice error message={message} />
      <Button variant="outline" onClick={again}>
        <RefreshCw />
        Coba lagi
      </Button>
    </div>
  )
}
export function Score({ score }) {
  return (
    <div
      aria-label={'Skor ' + score + ' dari 100'}
      className="score"
      style={{ '--score': score * 3.6 + 'deg' }}
    >
      <strong>{score}</strong>
      <span>/ 100</span>
    </div>
  )
}
export function Origin({ item }) {
  const source = item.insight?.source || item.opportunity?.insight?.source
  return (
    <span className="badge">
      {source} · {item.engine}
    </span>
  )
}
