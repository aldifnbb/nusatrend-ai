import { useState } from 'react'
import { Link, useOutletContext } from 'react-router-dom'
import { Copy, Check, ArrowRight } from 'lucide-react'
import { date } from '../lib/utils'
import { useData } from '../hooks/useData'
import { Loading, Retry, Empty, Origin, Notice } from '../components/Common'
import { Pager } from '../components/Insight'
import { Button } from '../components/ui/button'

function Campaign({ item }) {
  const [copy, setCopy] = useState('')
  const tags = item.hashtags.join(' ')
  async function duplicate() {
    try {
      await navigator.clipboard.writeText(item.caption + '\n\n' + tags)
      setCopy('ok')
    } catch {
      setCopy('failed')
    }
  }
  return (
    <article className="card campaign">
      <div className="row">
        <Origin item={item} />
        <p>{date(item.created_at)}</p>
      </div>
      <h2>{item.opportunity.insight.keyword}</h2>
      <div className="caption">
        <p>{item.caption}</p>
        <p className="accent">{tags}</p>
      </div>
      <div className="actions">
        <Button variant="soft" onClick={duplicate}>
          {copy === 'ok' ? (
            <>
              <Check />
              Tersalin
            </>
          ) : (
            <>
              <Copy />
              Salin caption dan tagar
            </>
          )}
        </Button>
        <Link className="text-link" to={'/app/peluang/' + item.opportunity_id}>
          Lihat analisis
          <ArrowRight />
        </Link>
      </div>
      {copy === 'failed' && (
        <Notice
          error
          message="Browser menolak akses salin. Pilih teks di atas lalu salin secara manual."
        />
      )}
      <div className="ideas">
        <div>
          <h3>Ide promo</h3>
          <p>{item.promotion}</p>
        </div>
        <div>
          <h3>Konsep poster</h3>
          <p>{item.poster}</p>
        </div>
      </div>
    </article>
  )
}
export default function Campaigns() {
  const [page, setPage] = useState(1)
  const {
    home: { latestOpportunity },
  } = useOutletContext()
  const { data, error, loading, reload } = useData('/campaigns?page=' + page)
  if (loading) return <Loading />
  if (error) return <Retry message={error} again={reload} />
  return (
    <>
      <h1>Studio Kampanye</h1>
      <p className="lead">
        Setiap kampanye tersimpan otomatis. Periksa isi promosi sebelum membagikannya.
      </p>
      <div className="card row mb-5 campaign-head">
        <h3>
          {latestOpportunity
            ? 'Buat kampanye dari hasil analisis'
            : 'Mulai dari tren yang sesuai usahamu'}
        </h3>
        <Button asChild>
          <Link to={latestOpportunity ? '/app/peluang' : '/app/tren'}>
            {latestOpportunity ? 'Pilih peluang' : 'Pilih tren'}
            <ArrowRight />
          </Link>
        </Button>
      </div>
      {data.data.length ? (
        <div className="space-y-5">
          {data.data.map((item) => (
            <Campaign item={item} key={item.id} />
          ))}
        </div>
      ) : (
        <Empty title="Belum ada kampanye">
          <p>Buka hasil analisis, lalu pilih “Buat kampanye”.</p>
        </Empty>
      )}
      <Pager page={page} setPage={setPage} next={data.next_page_url} />
    </>
  )
}
