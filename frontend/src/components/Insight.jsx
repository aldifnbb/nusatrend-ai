import { Link, useNavigate, useOutletContext } from 'react-router-dom'
import { ArrowRight, Sparkles, Megaphone, ArrowLeft } from 'lucide-react'
import { Button } from './ui/button'
import { Notice, Origin, Score } from './Common'
import { date } from '../lib/utils'
import api from '../services/api'
import { useAction } from '../hooks/useData'

export function Generate({ trend, opportunity }) {
  const {
    home: { business, options },
    refresh,
    notify,
  } = useOutletContext()
  const navigate = useNavigate()
  const { run, error, busy } = useAction()
  const campaign = Boolean(opportunity)
  function generate() {
    run(async () => {
      const data = campaign
        ? await api.post('/campaigns/generate', { opportunity_id: opportunity.id })
        : await api.post('/opportunities/generate', { business_id: business.id, insight_id: trend.id })
      refresh()
      notify(campaign ? 'Kampanye tersimpan.' : 'Analisis tersimpan.')
      navigate(campaign ? '/app/kampanye' : '/app/peluang/' + data.id)
    })
  }
  return (
    <div className="generate">
      <Notice error message={error} />
      <Button busy={busy} onClick={generate}>
        {campaign ? (
          <>
            <Megaphone />
            Buat kampanye
          </>
        ) : (
          <>
            <Sparkles />
            Analisis peluang
          </>
        )}
      </Button>
      {busy && (
        <p role="status">
          {campaign ? 'Menyiapkan materi promosi…' : 'Menilai kecocokan dengan usahamu…'}
        </p>
      )}
      {options.gemini && <p>Data profil usaha dan topik akan diproses oleh Gemini.</p>}
    </div>
  )
}
export function OpportunitySummary({ item, detail = false }) {
  return (
    <div className="card opportunity">
      <div className="row">
        <Origin item={item} />
        <span>{date(item.created_at)}</span>
      </div>
      <div className="score-row">
        <Score score={item.opportunity_score} />
        <div>
          <p>Skor peluang</p>
          <h2>{item.insight.keyword}</h2>
          <strong>
            {item.opportunity_score >= 80
              ? 'Potensi tinggi'
              : item.opportunity_score >= 60
                ? 'Layak diuji'
                : 'Tinjau kembali'}
          </strong>
        </div>
      </div>
      <h3>Rekomendasi</h3>
      <p>{item.recommendation}</p>
      {!detail && (
        <Link className="text-link" to={'/app/peluang/' + item.id}>
          Baca analisis
          <ArrowRight />
        </Link>
      )}
    </div>
  )
}
export function Pager({ page, setPage, next }) {
  if (page === 1 && !next) return null
  return (
    <div className="row mt-5">
      <Button variant="outline" disabled={page <= 1} onClick={() => setPage(page - 1)}>
        <ArrowLeft />
        Kembali
      </Button>
      <span>{page}</span>
      <Button variant="outline" disabled={!next} onClick={() => setPage(page + 1)}>
        Lanjut
        <ArrowRight />
      </Button>
    </div>
  )
}
