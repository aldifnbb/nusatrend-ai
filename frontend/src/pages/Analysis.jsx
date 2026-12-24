import { Link, useParams } from 'react-router-dom'
import { useState } from 'react'
import { ArrowLeft, ArrowRight, ChevronRight } from 'lucide-react'
import { useData } from '../hooks/useData'
import { Loading, Retry, Empty } from '../components/Common'
import { Button } from '../components/ui/button'
import { OpportunitySummary, Generate, Pager } from '../components/Insight'
import { date } from '../lib/utils'

export default function Analysis() {
  const { id } = useParams()
  const [page, setPage] = useState(1)
  const {
    data: item,
    error,
    loading,
    reload,
  } = useData(id ? '/opportunities/' + id : '/opportunities?page=' + page)
  if (loading) return <Loading />
  if (error) return <Retry message={error} again={reload} />
  if (!id)
    return (
      <>
        <div className="page-head row">
          <h1>Peluang usaha</h1>
          <Button asChild>
            <Link to="/app/tren">
              Pilih tren
              <ArrowRight />
            </Link>
          </Button>
        </div>
        {!item.data.length ? (
          <Empty title="Belum ada analisis peluang">
            <p>Pilih tren yang ingin kamu uji untuk membuat analisis pertama.</p>
          </Empty>
        ) : (
          <div className="card entries">
            {item.data.map((o) => (
              <Link to={'/app/peluang/' + o.id} key={o.id}>
                <div className="grow">
                  <b>{o.insight.keyword}</b>
                  <p>
                    {o.insight.region} · {o.insight.source} · {date(o.created_at)}
                  </p>
                </div>
                <strong>{o.opportunity_score}/100</strong>
                <ChevronRight />
              </Link>
            ))}
          </div>
        )}
        <Pager page={page} setPage={setPage} next={item.next_page_url} />
      </>
    )
  return (
    <>
      <Link className="text-link mb-5" to="/app/peluang">
        <ArrowLeft />
        Semua peluang
      </Link>
      <h1>Hasil analisis</h1>
      <p className="lead">
        {item.insight.category} · {item.insight.region} · Data {date(item.insight.insight_date)}
      </p>
      <div className="split">
        <div className="space-y-5">
          <OpportunitySummary detail item={item} />
          <div className="card space-y-3">
            <h3>Cara membaca skor</h3>
            <p>
              Popularitas {item.popularity}/100 berbobot 60%. Kecocokan dengan usahamu {item.fit}/100
              berbobot 40%. Skor dibulatkan ke bilangan terdekat.
            </p>
            <p>
              Gunakan sebagai panduan uji coba. Permintaan dan tingkat persaingan perlu diperiksa
              langsung.
            </p>
          </div>
        </div>
        <div className="card rationale">
          <div className="levels">
            <div>
              <p>Risiko</p>
              <b>{item.risk}</b>
            </div>
            <div>
              <p>Persaingan</p>
              <b>{item.competition}</b>
            </div>
          </div>
          <h3>Alasan rekomendasi</h3>
          <p>{item.reason}</p>
          <h3>Prospek</h3>
          <p>{item.forecast}</p>
          <Button variant="outline" asChild>
            <Link to={'/app/chat?peluang=' + item.id}>
              Bahas di chat
              <ArrowRight />
            </Link>
          </Button>
          <Generate opportunity={item} />
          <p>Materi akan tersimpan di Studio Kampanye.</p>
        </div>
      </div>
    </>
  )
}
