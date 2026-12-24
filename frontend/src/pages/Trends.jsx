import Basis from '../components/Basis'
import { useState } from 'react'
import { Link, useOutletContext, useSearchParams } from 'react-router-dom'
import { ResponsiveContainer, AreaChart, Area, XAxis, YAxis, Tooltip, CartesianGrid } from 'recharts'
import { Bookmark, BookmarkCheck, RefreshCw, MapPinned } from 'lucide-react'
import { Button } from '../components/ui/button'
import { Empty, Loading, Notice, Retry } from '../components/Common'
import { Generate } from '../components/Insight'
import { useAction, useData } from '../hooks/useData'
import { date } from '../lib/utils'
import api from '../services/api'

function TrendDetail({ item, onUpdate }) {
  const { data, error, reload, loading } = useData('/trends/' + item.id)
  const action = useAction()
  const { notify } = useOutletContext()
  function follow() {
    action.run(async () => {
      const path = '/trends/' + item.id + '/follow'
      if (item.followed) await api.delete(path)
      else await api.put(path)
      onUpdate()
      notify(item.followed ? 'Berhenti mengikuti tren.' : 'Tren ditambahkan ke Diikuti.')
    })
  }
  return (
    <section className="card trend-detail">
      <div className="row">
        <span className="badge">{item.category}</span>
        <Button size="compact" variant="soft" busy={action.busy} onClick={follow}>
          {item.followed ? (
            <>
              <BookmarkCheck />
              Diikuti
            </>
          ) : (
            <>
              <Bookmark />
              Ikuti
            </>
          )}
        </Button>
      </div>
      <Notice error message={action.error} />
      <h2>{item.keyword}</h2>
      <p>
        {item.region} · {item.source}
      </p>
      <div className="row mt-5">
        <h3>Indeks popularitas</h3>
        <b className="accent">{item.popularity_score}/100</b>
      </div>
      {loading ? (
        <Loading />
      ) : error ? (
        <Retry message={error} again={reload} />
      ) : data.series.length < 2 ? (
        <p className="my-6">
          Baru ada satu pengamatan. Grafik akan muncul setelah ada data dari hari berikutnya.
        </p>
      ) : (
        <div className="chart">
          <ResponsiveContainer width="100%" height="100%" minWidth={0}>
            <AreaChart data={data.series} margin={{ top: 16, right: 14, left: -17, bottom: 4 }}>
              <defs>
                <linearGradient id="area" x1="0" x2="0" y1="0" y2="1">
                  <stop offset="0%" stopColor="#10b981" stopOpacity=".29" />
                  <stop offset="100%" stopColor="#10b981" stopOpacity=".02" />
                </linearGradient>
              </defs>
              <CartesianGrid vertical={false} strokeDasharray="4 4" stroke="#dae6e4" />
              <XAxis
                dataKey="insight_date"
                minTickGap={24}
                tickLine={false}
                axisLine={false}
                tickFormatter={(x) => date(x, true)}
              />
              <YAxis domain={[0, 100]} axisLine={false} tickLine={false} />
              <Tooltip labelFormatter={(x) => date(x)} formatter={(v) => [v, 'Indeks']} />
              <Area
                isAnimationActive={false}
                type="monotone"
                dataKey="popularity_score"
                stroke="#009266"
                strokeWidth={3}
                fill="url(#area)"
                dot={{ r: 3, fill: 'white' }}
              />
            </AreaChart>
          </ResponsiveContainer>
        </div>
      )}
      <p>
        Data {date(item.insight_date)}
        {item.volume !== null
          ? ' · ' +
            item.volume.toLocaleString('id-ID') +
            (item.source === 'Wikimedia' ? ' tayangan artikel' : '+ pencarian')
          : ''}
      </p>
      <p className="mt-2">
        {item.source === 'Simulasi'
          ? 'Contoh untuk latihan. Nilai ini dibuat secara sintetis.'
          : item.source === 'Wikimedia'
            ? 'Minat baca di Wikipedia bahasa Indonesia. Lokasi pembaca tidak diketahui.'
            : 'Perkiraan volume pencarian di Google Trends.'}{' '}
        Indeks ini tidak mengukur penjualan.
      </p>
      {data?.trend && <Basis item={data.trend} />}
      <Link className="text-link mt-4" to="/app/peta">
        <MapPinned />
        Lihat peta sesuai profil usaha
      </Link>
      {data?.series.length > 1 && (
        <details className="data-points">
          <summary>Lihat data harian</summary>
          {data.series.map((point) => (
            <div className="row" key={point.insight_date}>
              <span>{date(point.insight_date)}</span>
              <b>{point.popularity_score}</b>
            </div>
          ))}
        </details>
      )}
      {item.legacy ? (
        <p className="mt-4">
          Arsip indeks lama. Analisis kembali tersedia saat sumber memberikan pengamatan baru.
        </p>
      ) : item.stale ? (
        <p className="mt-5">
          Data sudah lebih dari tiga hari. Analisis tersedia lagi setelah pembaruan.
        </p>
      ) : (
        <Generate key={item.id} trend={item} />
      )}
    </section>
  )
}
export default function Trends() {
  const {
    home: { options, business },
  } = useOutletContext()
  const [params, setParams] = useSearchParams()
  const [source, setSource] = useState('')
  const [region, setRegion] = useState('')
  const [category, setCategory] = useState('')
  const [following, setFollowing] = useState(false)
  const [limit, setLimit] = useState(10)
  const { data, error, loading, reload } = useData(
    '/trends?' + new URLSearchParams({ category, region, source, followed: Number(following) }),
  )
  const item = data?.find((t) => t.id === Number(params.get('topik'))) || data?.[0]
  function change(set, value) {
    set(value)
    setLimit(10)
    setParams({}, { replace: true })
  }
  return (
    <>
      <h1>Tren pasar</h1>
      <p className="lead">
        Kami mengutamakan {business.category} dan {business.province}. Pilih topik untuk melihat
        perkembangannya.
      </p>
      <div className="filters">
        <select
          aria-label="Sumber tren"
          value={source}
          onChange={(e) => change(setSource, e.target.value)}
        >
          <option value="">Semua sumber</option>
          {options.mode === 'live' ? (
            <>
              <option>Google Trends</option>
              <option>Wikimedia</option>
            </>
          ) : (
            <option>Simulasi</option>
          )}
        </select>
        <select
          aria-label="Kategori tren"
          value={category}
          onChange={(e) => change(setCategory, e.target.value)}
        >
          <option value="">Semua kategori</option>
          {[...options.categories, 'Umum'].map((x) => (
            <option key={x}>{x}</option>
          ))}
        </select>
        <select
          aria-label="Wilayah tren"
          value={region}
          onChange={(e) => change(setRegion, e.target.value)}
        >
          <option value="">Semua wilayah</option>
          {[
            'Indonesia',
            ...(options.mode === 'live' ? ['Wikipedia Indonesia'] : []),
            ...options.provinces,
          ].map((x) => (
            <option key={x}>{x}</option>
          ))}
        </select>
        <Button
          variant={following ? 'primary' : 'outline'}
          aria-pressed={following}
          onClick={() => change(setFollowing, !following)}
        >
          <Bookmark />
          Diikuti
        </Button>
        <Button size="icon" variant="outline" aria-label="Muat ulang tren" onClick={reload}>
          <RefreshCw />
        </Button>
      </div>
      {loading ? (
        <Loading />
      ) : error ? (
        <Retry message={error} again={reload} />
      ) : item ? (
        <div className="trend-layout">
          <div className="trend-list">
            {data.slice(0, limit).map((t) => (
              <button
                key={t.id}
                aria-pressed={t.id === item.id}
                onClick={() => {
                  setParams({ topik: t.id }, { replace: true })
                  if (window.innerWidth < 950) document.querySelector('.trend-detail')?.scrollIntoView()
                }}
              >
                <div>
                  <b>
                    {t.keyword} {t.followed && <BookmarkCheck className="inline text-emerald-700" />}
                  </b>
                  <p>
                    {t.region} · {t.category} · {t.source}
                  </p>
                </div>
                <strong>{t.popularity_score}</strong>
              </button>
            ))}
            {data.length > limit && (
              <Button variant="outline" onClick={() => setLimit(limit + 10)}>
                Tampilkan lainnya
              </Button>
            )}
          </div>
          <TrendDetail key={item.id} item={item} onUpdate={reload} />
        </div>
      ) : (
        <Empty
          title={
            following
              ? 'Belum ada tren yang diikuti untuk filter ini'
              : 'Belum ada data untuk pilihan ini'
          }
        >
          <p>
            {region || category || source || following
              ? 'Coba wilayah lain atau pilih semua kategori.'
              : 'Sumber sedang diperbarui atau belum menyediakan data terbaru. Tekan Muat ulang tren beberapa saat lagi.'}
          </p>
          <Button
            variant="outline"
            onClick={() => {
              setSource('')
              setCategory('')
              setRegion('')
              change(setFollowing, false)
            }}
          >
            Atur ulang filter
          </Button>
        </Empty>
      )}
    </>
  )
}
