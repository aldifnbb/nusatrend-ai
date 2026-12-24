import { useState } from 'react'
import { Link } from 'react-router-dom'
import { ChevronRight, Lightbulb, Megaphone } from 'lucide-react'
import { useData } from '../hooks/useData'
import { date } from '../lib/utils'
import { Loading, Empty, Retry } from '../components/Common'
import { Pager } from '../components/Insight'

export default function History() {
  const [page, setPage] = useState(1)
  const { data, error, loading, reload } = useData('/history?page=' + page)
  if (loading) return <Loading />
  if (error) return <Retry message={error} again={reload} />
  return (
    <>
      <h1>Riwayat</h1>
      <p className="lead">Lihat kembali skor dan rekomendasi saat analisis dibuat.</p>
      {data.data.length ? (
        <div className="card entries">
          {data.data.map(({ id, opportunity: o, activity, created_at }) => (
            <Link key={id} to={'/app/peluang/' + o.id}>
              <i className="tile">{activity === 'analysis' ? <Lightbulb /> : <Megaphone />}</i>
              <div className="grow">
                <b>{o.insight.keyword}</b>
                <p>
                  {activity === 'analysis' ? 'Analisis peluang' : 'Kampanye dibuat'} · {o.insight.source}{' '}
                  · {date(created_at)}
                </p>
              </div>
              <strong>{o.opportunity_score}/100</strong>
              <ChevronRight />
            </Link>
          ))}
        </div>
      ) : (
        <Empty title="Belum ada aktivitas">
          <Link className="text-link" to="/app/tren">
            Mulai dari tren pasar
            <ChevronRight />
          </Link>
        </Empty>
      )}
      <Pager page={page} setPage={setPage} next={data.next_page_url} />
    </>
  )
}
