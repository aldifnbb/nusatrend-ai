import { useState } from 'react'
import { Link } from 'react-router-dom'
import {
  ArrowUpRight,
  ArrowLeft,
  ArrowRight,
  BookOpen,
  Check,
  ChevronUp,
  Store,
  ChartNoAxesCombined,
  Bookmark,
  MapPinned,
  Lightbulb,
  MessagesSquare,
  Megaphone,
  History,
} from 'lucide-react'
const steps = [
  [
    Store,
    'Periksa profil usahamu',
    'Pilih Edit profil usaha untuk melengkapi jenis usaha, target pasar, dan alamat sampai desa. Tekan Simpan perubahan. Peta memakai titik tengah kecamatan sebagai lokasi awal.',
    'Periksa profil',
    'profil',
  ],
  [
    ChartNoAxesCombined,
    'Pilih tren yang relevan',
    'Buka Tren pasar. Saring menurut kategori, wilayah, atau sumber. Pilih satu topik untuk melihat grafiknya. Jika data daerah kosong, pilih Semua wilayah dan periksa cakupan sumber.',
    'Cari topik',
    'tren',
  ],
  [
    Bookmark,
    'Baca indeks dan simpan tren',
    'Lihat tanggal, volume, dan pembanding di bawah grafik. Pada data aktual, 100 berarti puncak pada pembanding itu. Bandingkan topik dari sumber yang sama. Tekan Ikuti, lalu buka filter Diikuti untuk memantaunya.',
    'Lihat indeks',
    'tren',
  ],
  [
    MapPinned,
    'Survei usaha di sekitar',
    'Buka Peta usaha dan ketuk lokasi yang ingin diperiksa. Atur radius dan jenis usaha. Titik hijau menandai usaha serupa, lingkaran oranye menandai area survei. Cek jumlah pengunjung secara langsung.',
    'Buka peta',
    'peta',
  ],
  [
    Lightbulb,
    'Uji peluang dari sebuah tren',
    'Di rincian tren, tekan Analisis peluang. Baca skor, alasan, risiko, dan prospek. Pilih satu rekomendasi untuk diuji dalam jumlah kecil. Hasilnya tersimpan di Peluang usaha.',
    'Pilih bahan analisis',
    'tren',
  ],
  [
    MessagesSquare,
    'Diskusikan hasilnya',
    'Di Peluang usaha, pilih hasil lalu tekan Bahas di chat. Tanyakan biaya, promosi, atau risiko. Periksa label jawaban untuk melihat apakah Gemini atau panduan lokal yang menjawab.',
    'Buka peluang',
    'peluang',
  ],
  [
    Megaphone,
    'Siapkan materi promosi',
    'Pilih hasil analisis dan tekan Buat kampanye. Buka Studio Kampanye untuk menyalin caption dan tagar. Sesuaikan harga, stok, dan tanggal sebelum mengunggahnya sendiri.',
    'Pilih peluang',
    'peluang',
  ],
  [
    History,
    'Evaluasi dan ulangi',
    'Buka Riwayat untuk meninjau analisis dan kampanye terdahulu. Bandingkan dengan catatan pesananmu, lalu sesuaikan target atau uji satu tren lain. Panduan ini bisa dibuka kembali kapan saja.',
    'Buka riwayat',
    'riwayat',
  ],
]
export default function Guide({ id }) {
  const key = 'nusatrend.guide.v2.' + id
  const [index, setIndex] = useState(() => Number(localStorage.getItem(key)) || 0)
  const [open, setOpen] = useState(() => localStorage.getItem(key + '.hidden') !== '1')
  function go(n) {
    setIndex(n)
    localStorage.setItem(key, String(n))
  }
  function toggle() {
    localStorage.setItem(key + '.hidden', open ? '1' : '0')
    setOpen(!open)
  }
  const [Icon, title, text, action, path] = steps[index] || steps[0]
  if (!open)
    return (
      <button className="text-link reopen" onClick={toggle}>
        <BookOpen />
        Buka panduan penggunaan
      </button>
    )
  return (
    <section className="guide" aria-label="Panduan penggunaan">
      <div className="row">
        <span>
          <BookOpen /> Panduan penggunaan · {index + 1}/{steps.length}
        </span>
        <button onClick={toggle} aria-label="Sembunyikan panduan">
          <ChevronUp />
        </button>
      </div>
      <div className="step-track">
        {steps.map(([, name], i) => (
          <button
            aria-label={'Langkah ' + (i + 1) + ' · ' + name}
            aria-current={index === i ? 'step' : undefined}
            className={index >= i ? 'lit' : ''}
            title={name}
            onClick={() => go(i)}
            key={name}
          />
        ))}
      </div>
      <div className="step-body" aria-live="polite" key={title}>
        <div className="guide-icon">
          <Icon />
        </div>
        <div>
          <h2>{title}</h2>
          <p>{text}</p>
        </div>
      </div>
      <div className="row guide-actions">
        <Link to={'/app/' + path}>
          {action}
          <ArrowUpRight />
        </Link>
        <div className="actions">
          <button onClick={() => go(index - 1)} disabled={!index} aria-label="Langkah sebelumnya">
            <ArrowLeft />
          </button>
          <button
            onClick={() => {
              if (index === steps.length - 1) {
                toggle()
                go(0)
              } else go(index + 1)
            }}
          >
            {index === steps.length - 1 ? (
              <>
                Selesai
                <Check />
              </>
            ) : (
              <>
                Lanjut
                <ArrowRight />
              </>
            )}
          </button>
        </div>
      </div>
    </section>
  )
}
