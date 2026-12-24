import { useEffect, useRef, useState } from 'react'
import { Link, useOutletContext, useSearchParams } from 'react-router-dom'
import { Send, Trash2, MessagesSquare, ArrowUpRight } from 'lucide-react'
import { Loading, Notice, Retry } from '../components/Common'
import { Button } from '../components/ui/button'
import { useAction, useData } from '../hooks/useData'
import api from '../services/api'

const prompts = [
  'Apa langkah pertama saya?',
  'Bagaimana mengurangi risiko?',
  'Beri ide promosi',
  'Cara survei lokasi?',
]

function Conversation({ id }) {
  const {
    home: { business, options, latestOpportunity },
  } = useOutletContext()
  const url = '/chat' + (id ? '?opportunity_id=' + encodeURIComponent(id) : '')
  const { data, loading, error, reload } = useData(url)
  const [message, setMessage] = useState('')
  const [extra, setExtra] = useState([])
  const [pending, setPending] = useState('')
  const [confirm, setConfirm] = useState(false)
  const box = useRef(null)
  const input = useRef(null)
  const action = useAction()
  useEffect(() => {
    if (box.current) box.current.scrollTop = box.current.scrollHeight
  }, [data, extra, pending])
  function send(value) {
    const question = value.trim()
    if (!question || action.busy) return
    setConfirm(false)
    setPending(question)
    action.run(async () => {
      try {
        const reply = await api.post(url, { message: question })
        setExtra((prev) => [...prev, reply])
        setMessage('')
        input.current?.focus()
      } finally {
        setPending('')
      }
    })
  }
  function clear() {
    action.run(async () => {
      await api.delete(url)
      setExtra([])
      setConfirm(false)
      reload()
    })
  }
  if (loading) return <Loading />
  if (error) return <Retry message={error} again={reload} />
  const turns = [...data.turns, ...extra].slice(-30)
  return (
    <>
      <div className="row">
        <h1>Chat usaha</h1>
        {id ? (
          <Link className="text-link" to="/app/chat">
            Chat umum
            <ArrowUpRight />
          </Link>
        ) : (
          latestOpportunity && (
            <Link className="text-link" to={'/app/chat?peluang=' + latestOpportunity.id}>
              Bahas analisis terakhir
              <ArrowUpRight />
            </Link>
          )
        )}
      </div>
      <p className="lead">
        {options.gemini
          ? 'Pesan, enam percakapan terakhir, ringkasan usaha, dan analisis yang dipilih dikirim ke Gemini. Hindari data pribadi. Jika layanan gagal, panduan lokal akan menjawab.'
          : 'Panduan lokal menjawab topik di bawah berdasarkan kata kunci. Gemini belum dikonfigurasi.'}
      </p>
      <section className="card chat">
        <div className="row">
          <div>
            <span className="saved">
              <MessagesSquare />
              {business.business_name}
            </span>
            <h2>{data.topic || 'Percakapan umum'}</h2>
          </div>
          {!!turns.length && (
            <Button
              variant="outline"
              size="compact"
              disabled={action.busy}
              onClick={() => setConfirm(true)}
            >
              <Trash2 />
              Hapus chat
            </Button>
          )}
        </div>
        {confirm && (
          <div className="row confirm">
            <p>Hapus seluruh percakapan ini dari NusaTrend?</p>
            <div className="actions">
              <Button disabled={action.busy} variant="outline" onClick={() => setConfirm(false)}>
                Batal
              </Button>
              <Button busy={action.busy} onClick={clear}>
                Ya, hapus
              </Button>
            </div>
          </div>
        )}
        {id && (
          <Link to={'/app/peluang/' + id} className="text-link">
            Kembali ke analisis
            <ArrowUpRight />
          </Link>
        )}
        <div className="messages" ref={box} role="log" aria-live="polite">
          {!turns.length && !pending && (
            <div className="chat-empty">
              <div className="guide-icon">
                <MessagesSquare />
              </div>
              <h3>Apa yang ingin kamu bahas?</h3>
              <p>
                {data.topic
                  ? 'Tanyakan cara menguji peluang ' + data.topic + '.'
                  : 'Mulai dari target pasar, risiko, atau ide promosi.'}
              </p>
            </div>
          )}
          {turns.map((t) => (
            <div key={t.id}>
              <p className="mine">{t.question}</p>
              <div className="response">
                <b>{t.engine}</b>
                <p>{t.answer}</p>
              </div>
            </div>
          ))}
          {pending && (
            <div>
              <p className="mine">{pending}</p>
              <p role="status">Menyiapkan jawaban…</p>
            </div>
          )}
        </div>
        <Notice error message={action.error} />
        <div className="prompts">
          {prompts.map((q) => (
            <button key={q} disabled={action.busy} onClick={() => send(q)}>
              {q}
            </button>
          ))}
        </div>
        <form
          onSubmit={(e) => {
            e.preventDefault()
            send(message)
          }}
        >
          <textarea
            ref={input}
            rows="2"
            value={message}
            readOnly={action.busy}
            maxLength="1000"
            aria-label="Pesan"
            placeholder="Tulis pertanyaanmu…"
            onChange={(e) => setMessage(e.target.value)}
            onKeyDown={(e) => {
              if (e.key === 'Enter' && !e.shiftKey && !e.nativeEvent.isComposing) {
                e.preventDefault()
                send(message)
              }
            }}
          />
          <Button
            type="submit"
            size="icon"
            aria-label="Kirim pesan"
            disabled={action.busy || !message.trim()}
          >
            <Send />
          </Button>
        </form>
        <small>Menampilkan 30 tanya jawab terakhir. Periksa saran sebelum mengambil keputusan.</small>
      </section>
    </>
  )
}
export default function Chat() {
  const [params] = useSearchParams()
  const id = params.get('peluang')
  return <Conversation id={id} key={id || 'general'} />
}
