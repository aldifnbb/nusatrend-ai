import { useState } from 'react'
import { Link } from 'react-router-dom'
import {
  ArrowRight,
  ArrowUpRight,
  CirclePlay,
  Sparkles,
  Menu,
  X,
  Plus,
  Store,
  Lightbulb,
  Megaphone,
  TrendingUp,
  Check,
} from 'lucide-react'
import { Button } from '../components/ui/button'
import { Logo, Score } from '../components/Common'
import { session } from '../services/api'

const examples = [
  [
    'Kuliner',
    'Matcha latte',
    87,
    'Uji dua varian matcha dengan sistem prapesan saat jam makan siang.',
    'Tim matcha klasik atau stroberi? Pilih favoritmu dan pesan untuk besok!',
  ],
  [
    'Fashion',
    'Batik modern',
    79,
    'Tawarkan satu motif dalam dua potongan. Buka daftar tunggu sebelum menambah produksi.',
    'Satu motif, dua gaya. Kamu pilih kemeja santai atau luaran untuk ke kantor?',
  ],
  [
    'Kerajinan',
    'Tas anyaman',
    82,
    'Tunjukkan proses menganyam dan buka pesanan tas dengan pilihan warna tali.',
    'Pilih warna talimu, kami anyam tasnya. Kirim pilihanmu lewat pesan!',
  ],
  [
    'Ritel',
    'Parfum lokal',
    74,
    'Sediakan paket sampel agar pelanggan bisa membandingkan aroma sebelum membeli.',
    'Cari aroma yang paling kamu suka? Coba tiga sampel dalam satu paket.',
  ],
  [
    'Jasa',
    'Foto produk',
    85,
    'Uji paket foto tiga produk untuk pemilik toko yang baru membuka etalase online.',
    'Buka toko online? Mulai dengan tiga foto produk berlatar sederhana.',
  ],
]
const steps = [
  [
    Store,
    'Ceritakan usahamu',
    'Isi kategori, lokasi, dan calon pelanggan agar analisis sesuai dengan usahamu.',
  ],
  [
    Lightbulb,
    'Pilih tren yang relevan',
    'Baca grafik, skor peluang, dan risiko sebelum memutuskan ide yang mau kamu uji.',
  ],
  [
    Megaphone,
    'Siapkan promosi',
    'Ubah hasil analisis menjadi caption, tagar, dan ide poster yang bisa kamu sesuaikan.',
  ],
]
const faq = [
  [
    'Dari mana data tren berasal?',
    'Mode aktual memakai Google Trends dan jumlah tayangan artikel Wikipedia bahasa Indonesia. Mode simulasi memakai data contoh yang diberi label. Setiap tren mencantumkan sumber dan tanggalnya.',
  ],
  [
    'Apa arti skor peluang?',
    'Skor 0 sampai 100 menggabungkan indeks popularitas (60%) dan kecocokan dengan profil usaha (40%). Gunakan untuk memilih ide yang layak diuji. Skor tinggi tidak menjamin penjualan.',
  ],
  [
    'Apakah semua rekomendasi dibuat oleh AI?',
    'Gemini dipakai jika pengelola sudah mengaktifkannya dan responsnya valid. Jika tidak, aplikasi menggunakan aturan lokal. Kamu bisa melihat metode yang dipakai pada setiap hasil.',
  ],
  [
    'Di mana saya bisa melihat hasil yang lalu?',
    'Buka Riwayat untuk melihat kembali analisis dan skor terdahulu. Semua materi yang sudah dibuat tersedia di Studio Kampanye.',
  ],
]
export default function Landing() {
  const [open, setOpen] = useState(false)
  const [active, setActive] = useState(0)
  const [, name, score, idea, caption] = examples[active]
  const member = !!session.get()
  const start = member ? '/app' : '/daftar'
  return (
    <div id="beranda" className="landing">
      <header>
        <div className="wrap topbar">
          <Logo />
          <nav className={open ? 'open' : ''} aria-label="Utama">
            {['Beranda', 'Fitur', 'Cara kerja', 'FAQ'].map((item, i) => (
              <a
                key={item}
                className={!i ? 'accent' : ''}
                href={'#' + item.toLowerCase().replace(' ', '-')}
                onClick={() => setOpen(false)}
              >
                {item}
              </a>
            ))}
          </nav>
          <div className="flex items-center gap-3 sm:gap-7">
            {!member && (
              <Link to="/masuk" className="font-medium">
                Masuk
              </Link>
            )}
            <Button size="compact" asChild>
              <Link to={start}>
                {member ? 'Dashboard' : 'Daftar gratis'}
                <ArrowUpRight />
              </Link>
            </Button>
            <button
              className="menu-btn"
              aria-label="Menu"
              aria-expanded={open}
              onClick={() => setOpen(!open)}
            >
              {open ? <X /> : <Menu />}
            </button>
          </div>
        </div>
      </header>
      <main>
        <section className="wrap hero">
          <div className="hero-copy">
            <span className="eyebrow">
              <Sparkles /> Analisis tren untuk UMKM
            </span>
            <h1>
              Ubah tren pasar
              <br />
              jadi{' '}
              <em>
                peluang
                <br />
                usaha.
              </em>
            </h1>
            <p>
              Temukan produk yang sedang diminati, nilai peluangnya untuk usahamu, dan buat materi
              promosi dengan bantuan AI.
            </p>
            <div className="actions">
              <Button size="large" asChild>
                <Link to={start}>
                  {member ? 'Buka dashboard' : 'Mulai gratis'}
                  <ArrowRight />
                </Link>
              </Button>
              <Button size="large" variant="outline" asChild>
                <a href="#fitur">
                  <CirclePlay />
                  Lihat contoh
                </a>
              </Button>
            </div>
          </div>
          <div className="hero-visual">
            <img
              className="hero-photo"
              width="1254"
              height="1254"
              src="/umkm.webp"
              fetchPriority="high"
              alt="Pemilik kedai matcha melihat tablet di meja kasir"
            />
            <div className="float metric">
              <Score score={87} />
              <div>
                <span>Skor peluang</span>
                <b>Potensi tinggi</b>
              </div>
            </div>
            <div className="float spark">
              <span className="flex items-center gap-2">
                <TrendingUp /> Contoh tren
              </span>
              <div className="row">
                <b>Matcha latte</b>
                <strong>+32%</strong>
              </div>
              <svg viewBox="0 0 210 50" role="img" aria-label="Contoh tren matcha yang meningkat">
                <defs>
                  <linearGradient id="tint" x1="0" x2="0" y1="0" y2="1">
                    <stop offset="0%" stopColor="#10b981" stopOpacity=".26" />
                    <stop offset="100%" stopColor="#10b981" stopOpacity="0" />
                  </linearGradient>
                </defs>
                <path
                  d="M1 43L20 35 38 39 60 25 78 30 102 17 120 22 138 12 158 19 180 9 195 12 207 3 V50 H1Z"
                  fill="url(#tint)"
                />
                <path
                  d="M1 43L20 35 38 39 60 25 78 30 102 17 120 22 138 12 158 19 180 9 195 12 207 3"
                  fill="none"
                  stroke="#00ab77"
                  strokeWidth="3"
                  strokeLinejoin="round"
                />
              </svg>
            </div>
          </div>
        </section>
        <section id="fitur" className="tinted section">
          <div className="wrap">
            <div className="intro">
              <small>Contoh analisis</small>
              <h2>Apa peluang untuk usahamu?</h2>
            </div>
            <div className="chips">
              {examples.map(([label], i) => (
                <button key={label} aria-pressed={active === i} onClick={() => setActive(i)}>
                  {label}
                </button>
              ))}
            </div>
            <div className="sample card" aria-live="polite">
              <div>
                <Score score={score} />
                <div>
                  <p>Contoh tren</p>
                  <h3>{name}</h3>
                </div>
              </div>
              <div>
                <h3>
                  <Lightbulb /> Ide usaha
                </h3>
                <p>{idea}</p>
              </div>
              <div>
                <h3>
                  <Megaphone /> Contoh caption
                </h3>
                <p>{caption}</p>
              </div>
            </div>
          </div>
        </section>
        <section className="section wrap" id="cara-kerja">
          <div className="intro">
            <small>Cara kerja</small>
            <h2>Dari ide sampai siap promosi</h2>
          </div>
          <div className="steps">
            {steps.map(([Icon, title, copy], i) => (
              <div key={title}>
                <div className="row">
                  <i>
                    <Icon />
                  </i>
                  <span>0{i + 1}</span>
                </div>
                <h3>{title}</h3>
                <p>{copy}</p>
              </div>
            ))}
          </div>
        </section>
        <section className="section wrap faq" id="faq">
          <div>
            <small>FAQ</small>
            <h2>Pertanyaan umum</h2>
          </div>
          <div>
            {faq.map(([q, a]) => (
              <details key={q}>
                <summary>
                  {q}
                  <Plus />
                </summary>
                <p>{a}</p>
              </details>
            ))}
          </div>
        </section>
        <section className="cta">
          <div className="wrap row">
            <h2>Temukan peluang pertamamu.</h2>
            <Button asChild size="large">
              <Link to={start}>
                {member ? 'Buka dashboard' : 'Mulai gratis'}
                <ArrowRight />
              </Link>
            </Button>
          </div>
        </section>
      </main>
      <footer className="wrap row">
        <Logo />
        <span className="flex items-center gap-2">
          <Check /> Untuk UMKM Indonesia
        </span>
      </footer>
    </div>
  )
}
