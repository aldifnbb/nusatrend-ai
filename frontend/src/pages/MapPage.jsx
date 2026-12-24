import { useState, useRef, useEffect } from 'react'
import { Link, useOutletContext } from 'react-router-dom'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'
import { ExternalLink, LocateFixed, MapPin, Store, Radar } from 'lucide-react'
import { Button } from '../components/ui/button'
import { Loading, Retry } from '../components/Common'
import { useData } from '../hooks/useData'
import api from '../services/api'
import { date } from '../lib/utils'

const coords = (p) => [p.lat, p.lng]
const title = (p) => p.name || p.type || 'Usaha tanpa nama'
const meters = (n) =>
  n < 1000 ? n + ' m' : (n / 1000).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' km'
const link = (p) => 'https://www.openstreetmap.org/' + p.id
function GeoView({ data, move, select, focus }) {
  const node = useRef(null)
  const map = useRef(null)
  const [missing, setMissing] = useState(false)
  useEffect(() => {
    const view = L.map(node.current, {
      scrollWheelZoom: false,
      zoomControl: true,
      maxZoom: 19,
      minZoom: 5,
      maxBounds: [
        [-14, 92],
        [9, 144],
      ],
      attributionControl: false,
    })
    L.control.attribution({ prefix: false }).addTo(view)
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution:
        '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap contributors</a>',
      maxZoom: 19,
    })
      .on('tileerror', () => setMissing(true))
      .addTo(view)
    L.circle(coords(data.center), {
      radius: data.radius * 1000,
      color: '#3350ae',
      weight: 1.6,
      fillOpacity: 0.045,
      dashArray: '6 6',
      interactive: false,
    }).addTo(view)
    view.fitBounds(L.latLng(coords(data.center)).toBounds(data.radius * 2000), {
      padding: [10, 10],
      animate: false,
    })
    // Keep a lightweight administrative map visible while external tiles load or fail.
    const local = view.createPane('districts')
    local.style.zIndex = '150'
    local.style.pointerEvents = 'none'
    const labels = []
    for (const district of data.districts) {
      for (const ring of district.rings)
        L.polygon(ring, {
          pane: 'districts',
          color: '#92afa5',
          weight: 1,
          fillColor: '#f6fbf6',
          fillOpacity: 0.7,
          interactive: false,
        }).addTo(view)
      const pos = view.latLngToLayerPoint(coords(district))
      if (labels.some((p) => Math.abs(p.x - pos.x) < 105 && Math.abs(p.y - pos.y) < 38)) continue
      labels.push(pos)
      const label = document.createElement('span')
      label.textContent = district.name
      L.marker(coords(district), {
        pane: 'districts',
        keyboard: false,
        interactive: false,
        icon: L.divIcon({
          className: 'district-label',
          html: label,
          iconSize: [100, 36],
          iconAnchor: [50, 37],
        }),
      }).addTo(view)
    }
    view.on('click', ({ latlng: { lat, lng } }) => {
      if (lat >= -12 && lat <= 7 && lng >= 94 && lng <= 142)
        move({ lat: lat.toFixed(5), lng: lng.toFixed(5) })
    })
    const points = new Map()
    function marker(p, color, size, kind) {
      const text = document.createElement('span')
      text.textContent =
        title(p) +
        ' · ' +
        (kind === 'survey' ? p.nearby + ' tempat sekitar' : p.tag) +
        ' · ' +
        meters(p.meters)
      const dot = L.circleMarker(coords(p), {
        radius: size,
        color: 'white',
        weight: 2,
        fillColor: color,
        fillOpacity: 0.96,
        bubblingMouseEvents: false,
      })
        .addTo(view)
        .bindTooltip(text, { direction: 'top' })
        .on('click', () => select({ ...p, kind }))
      points.set(kind + p.id, dot)
    }
    data.places.forEach((p) => marker(p, '#04785b', 6, 'place'))
    data.survey.forEach((p) => {
      L.circle(coords(p), {
        radius: 350,
        interactive: false,
        weight: 1,
        color: '#db6713',
        fillOpacity: 0.19,
      }).addTo(view)
      marker(p, '#d75c00', 9, 'survey')
    })
    L.circleMarker(coords(data.center), {
      color: 'white',
      fillColor: '#3449ae',
      radius: 8,
      weight: 3,
      fillOpacity: 1,
      bubblingMouseEvents: false,
    })
      .bindTooltip('Pusat pencarian')
      .addTo(view)
    map.current = { view, points }
    const resize = new ResizeObserver(() => view.invalidateSize())
    resize.observe(node.current)
    return () => {
      resize.disconnect()
      view.remove()
      map.current = null
    }
  }, [data, move, select])
  useEffect(() => {
    if (!focus || !map.current) return
    const { view, points } = map.current
    view.setView(coords(focus), Math.max(view.getZoom(), 15), { animate: false })
    points.get(focus.kind + focus.id)?.openTooltip()
  }, [focus])
  return (
    <>
      <div className="map-surface" ref={node} aria-label="Peta interaktif usaha dan area survei" />
      {missing && (
        <p className="map-warning">
          Sebagian jalan belum termuat. Batas kecamatan dan titik sekitar pusat pencarian tersedia dari
          data lokal.
        </p>
      )}
    </>
  )
}
function Result({ data, move }) {
  const [focus, select] = useState(null)
  const [tab, setTab] = useState('place')
  const [limit, setLimit] = useState(12)
  const list = tab === 'place' ? data.places : data.survey
  function choose(p) {
    select({ ...p, kind: tab })
    if (window.innerWidth < 1000)
      document.querySelector('.map-surface')?.scrollIntoView({ block: 'center' })
  }
  if (!data.center)
    return (
      <div className="card">
        <p>Lengkapi wilayah di profil usaha untuk menentukan pusat peta.</p>
        <Link className="text-link mt-3" to="/app/profil">
          Buka profil usaha
        </Link>
      </div>
    )
  return (
    <>
      <section className="map-grid">
        <div className="card map-card">
          <div className="row">
            <h2>{data.center.label}</h2>
            <span className="badge">{data.radius} km</span>
          </div>
          <p>
            {data.center.label === 'Titik pilihan'
              ? 'Pusat sementara, profil tidak berubah.'
              : 'Perkiraan pusat wilayah. Ketuk peta untuk memindahkan pusat.'}
          </p>
          <GeoView data={data} move={move} select={select} focus={focus} />
          <div className="legend" aria-label="Keterangan warna">
            <span>Pusat</span>
            <span>Usaha serupa</span>
            <span>Area survei</span>
          </div>
          {focus && (
            <div className="focus-place">
              <div>
                <strong>{title(focus)}</strong>
                <p>
                  {focus.type || focus.tag} · {meters(focus.meters)} dari pusat{' '}
                  {focus.nearby ? ' · ' + focus.nearby + ' tempat dalam 350 m' : ''}
                </p>
              </div>
              <a className="text-link" href={link(focus)} target="_blank" rel="noopener">
                Lihat di OSM
                <ExternalLink />
              </a>
            </div>
          )}
        </div>
        <div className="card map-list">
          <div className="map-tabs">
            <button aria-pressed={tab === 'place'} onClick={() => setTab('place')}>
              <Store />
              Usaha ({data.total})
            </button>
            <button aria-pressed={tab === 'survey'} onClick={() => setTab('survey')}>
              <Radar />
              Survei ({data.survey.length})
            </button>
          </div>
          <h3>{tab === 'place' ? data.label : 'Area untuk disurvei'}</h3>
          <p>
            {tab === 'place'
              ? 'Diurutkan dari yang terdekat. Kecocokan memakai jenis tempat di OSM.'
              : 'Diurutkan menurut jumlah tempat lain dalam radius 350 meter.'}
          </p>
          <div className="places">
            {list.slice(0, limit).map((p) => (
              <button
                key={p.id}
                aria-pressed={focus?.id === p.id && focus.kind === tab}
                onClick={() => choose(p)}
              >
                <MapPin />
                <span>
                  <b>{title(p)}</b>
                  <small>{p.nearby ? p.type + ' · ' + p.nearby + ' tempat' : p.tag}</small>
                </span>
                <small>{meters(p.meters)}</small>
              </button>
            ))}
            {list.length > limit && (
              <Button variant="outline" onClick={() => setLimit((n) => n + 12)}>
                Tampilkan lainnya
              </Button>
            )}
            {tab === 'place' && data.total > data.places.length && (
              <p>Peta dibatasi pada 200 titik terdekat.</p>
            )}
            {!list.length && (
              <p>
                Belum cukup titik tercatat. Coba perluas radius, ubah cakupan, atau pindahkan pusat peta.
                Lokasi ini mungkin belum dipetakan.
              </p>
            )}
          </div>
        </div>
      </section>
      <section className="card mt-6 methods">
        <h3>Bagaimana membaca peta ini?</h3>
        <p>
          Hijau menunjukkan tempat dengan penanda {data.tags.join(', ') || 'yang belum tersedia'}. Produk
          yang dijual bisa berbeda. Peta hanya mencakup tempat yang dipetakan sebagai titik di
          OpenStreetMap.
        </p>
        <p>
          Oranye menandai hingga empat area di dekat pasar, pusat belanja, kampus, tempat wisata,
          pujasera, atau terminal dengan sejumlah tempat lain di sekitarnya. Area ini layak disurvei.
          Kepadatan titik tidak mengukur jumlah pembeli. Cek arus pengunjung dan transaksi langsung pada
          beberapa jam berbeda.
        </p>
        <p>
          Garis batas cadangan memakai data kecamatan dari{' '}
          <a href="https://github.com/cahyadsn/wilayah_boundaries" target="_blank" rel="noopener">
            Cahya DSN
          </a>
          . Gunakan sebagai orientasi awal.
        </p>
        <p>
          Data titik per {date(data.snapshot)} ·{' '}
          <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">
            © OpenStreetMap contributors
          </a>{' '}
          melalui HOT/HDX ·{' '}
          <a href="https://opendatacommons.org/licenses/odbl/1-0/" target="_blank" rel="noopener">
            ODbL 1.0
          </a>{' '}
          · <a href={api.defaults.baseURL + '/map/dataset'}>Unduh data titik (.gz)</a>
        </p>
      </section>
    </>
  )
}
export default function MapPage() {
  const {
    home: { business },
  } = useOutletContext()
  const [radius, setRadius] = useState('3')
  const [scope, setScope] = useState(business.sub_category ? 'sub' : 'category')
  const [center, move] = useState(null)
  const query = new URLSearchParams({ radius, scope, ...center }).toString()
  const { data, error, loading, reload } = useData('/map?' + query)
  return (
    <>
      <h1>Peta usaha</h1>
      <p className="lead">
        Temukan usaha serupa dan tentukan lokasi survei untuk {business.business_name}. Perkiraan ini
        berdasarkan tempat yang tercatat, tanpa data jumlah pembeli.
      </p>
      <div className="map-filter">
        <label>
          Radius
          <select aria-label="Radius" value={radius} onChange={(e) => setRadius(e.target.value)}>
            {[1, 2, 3, 5].map((r) => (
              <option value={r} key={r}>
                {r} km
              </option>
            ))}
          </select>
        </label>
        <label>
          Cakupan
          <select aria-label="Cakupan" value={scope} onChange={(e) => setScope(e.target.value)}>
            {business.sub_category && <option value="sub">Subkategori serupa</option>}
            <option value="category">Seluruh kategori</option>
          </select>
        </label>
        <Button
          variant="outline"
          onClick={() => {
            move(null)
            if (!center) reload()
          }}
        >
          <LocateFixed />
          Pusat wilayah
        </Button>
      </div>
      {loading ? (
        <Loading />
      ) : error ? (
        <Retry message={error} again={reload} />
      ) : (
        <Result key={query} data={data} move={move} />
      )}
    </>
  )
}
