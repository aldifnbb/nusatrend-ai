import { ExternalLink } from 'lucide-react'
export default function Basis({ item }) {
  if (item.source === 'Simulasi') return null
  const wiki = item.source === 'Wikimedia'
  const link = wiki
    ? 'https://id.wikipedia.org/wiki/' + encodeURIComponent(item.keyword.replaceAll(' ', '_'))
    : 'https://trends.google.com/trending/rss?geo=' + encodeURIComponent(item.geo || 'ID')
  return (
    <div className="basis">
      <div className="row">
        <h3>Dasar indeks</h3>
        <a className="text-link" href={link} target="_blank" rel="noopener">
          {wiki ? 'Artikel Wikipedia' : 'RSS Google Trends'}
          <ExternalLink />
        </a>
      </div>
      {item.reference_volume == null ? (
        <p>
          Indeks versi lama memakai skala logaritmik. Angka pembanding belum tersimpan untuk tanggal ini.
        </p>
      ) : (
        <>
          <b>
            {item.reference_volume === 0
              ? 'Tidak ada tayangan'
              : item.volume.toLocaleString('id-ID') +
                ' ÷ ' +
                item.reference_volume.toLocaleString('id-ID') +
                ' × 100 ≈ ' +
                item.popularity_score}
          </b>
          <p>
            {wiki
              ? 'Pembanding adalah tayangan harian tertinggi artikel ini dalam 28 hari hingga tanggal data. Tersedia ' +
                item.sample_size +
                ' hari pengamatan.'
              : 'Pembanding adalah perkiraan volume terbesar dari ' +
                item.sample_size +
                ' topik di wilayah ini dalam satu pengambilan RSS. Volume memakai batas bawah yang dilaporkan Google.'}
          </p>
          {item.sample_size < 2 && (
            <p className="amber">
              Hanya satu pengamatan. Indeks belum cukup untuk menilai perubahan minat.
            </p>
          )}
        </>
      )}
      <small>
        Indeks dihitung NusaTrend. Pembanding bisa berubah setiap hari. Bandingkan volume dalam sumber
        dan wilayah yang sama.
      </small>
      {item.updated_at && (
        <small>
          Diimpor {new Date(item.updated_at).toLocaleString('id-ID', { timeZone: 'Asia/Jakarta' })} WIB
        </small>
      )}
    </div>
  )
}
