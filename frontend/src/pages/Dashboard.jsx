import Guide from '../components/Guide'
import { Link, useOutletContext } from 'react-router-dom'
import { ArrowRight, MapPin, TrendingUp, ChevronRight, Lightbulb, Store } from 'lucide-react'
import { Empty } from '../components/Common'
import { Button } from '../components/ui/button'
import { Generate, OpportunitySummary } from '../components/Insight'
import { date } from '../lib/utils'

export default function Dashboard() {
  const {
    home: { business, latestOpportunity, trends, history },
    user,
    refresh,
  } = useOutletContext()
  return (
    <>
      <div className="page-head row">
        <div>
          <h1>Halo, {user.name.split(' ')[0]}!</h1>
          <p className="business">
            <Store />
            {business.business_name}
            <MapPin />
            {business.city}
          </p>
        </div>
        <Button asChild>
          <Link to="/app/tren">
            Jelajahi tren
            <ArrowRight />
          </Link>
        </Button>
      </div>
      <Guide id={user.id} />
      <div className="split">
        {latestOpportunity ? (
          <OpportunitySummary item={latestOpportunity} />
        ) : trends.length ? (
          <div className="card welcome">
            <i className="tile">
              <Lightbulb />
            </i>
            <h2>Mulai analisis pertamamu</h2>
            <p>
              Coba topik <b>{trends[0].keyword}</b> dari {trends[0].region}. Lihat seberapa cocok topik
              ini untuk {business.business_name}, lengkap dengan risiko dan ide uji coba.
            </p>
            <Generate trend={trends[0]} />
          </div>
        ) : (
          <Empty title="Belum ada topik terbaru">
            <p>Data sedang diperbarui atau sumber belum tersedia. Coba lagi dalam beberapa saat.</p>
            <Button variant="outline" onClick={refresh}>
              Muat ulang tren
            </Button>
          </Empty>
        )}
        <div className="card">
          <div className="row">
            <h2>Tren pilihan</h2>
            <TrendingUp className="text-emerald-700" />
          </div>
          <p className="mt-2">Indeks popularitas dari 100</p>
          <div className="entries">
            {trends.map((t, i) => (
              <Link to={'/app/tren?topik=' + t.id} key={t.id}>
                <span className="rank">{i + 1}</span>
                <div className="grow">
                  <b>{t.keyword}</b>
                  <p>
                    {t.source} · {t.region} · {date(t.insight_date, true)}
                  </p>
                </div>
                <strong>{t.popularity_score}</strong>
                <ChevronRight />
              </Link>
            ))}
          </div>
          {!trends.length && <p className="py-6">Belum tersedia.</p>}
          <Link className="text-link" to="/app/tren">
            Semua tren
            <ArrowRight />
          </Link>
        </div>
      </div>
      <div className="card mt-6">
        <div className="row">
          <h2>Aktivitas terbaru</h2>
          <Link className="text-link" to="/app/riwayat">
            Riwayat
            <ArrowRight />
          </Link>
        </div>
        {!history.length ? (
          <p className="mt-4">Hasil analisis dan kampanye yang kamu buat akan muncul di sini.</p>
        ) : (
          <div className="entries">
            {history.map((h) => (
              <Link
                key={h.id}
                to={h.activity === 'analysis' ? '/app/peluang/' + h.opportunity_id : '/app/kampanye'}
              >
                <div className="grow">
                  <b>{h.opportunity.insight.keyword}</b>
                  <p>{h.activity === 'analysis' ? 'Analisis peluang' : 'Materi kampanye'}</p>
                </div>
                <p>{date(h.created_at)}</p>
                <ChevronRight />
              </Link>
            ))}
          </div>
        )}
      </div>
    </>
  )
}
