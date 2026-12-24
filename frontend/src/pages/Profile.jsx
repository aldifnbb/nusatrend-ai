import { useNavigate, useOutletContext } from 'react-router-dom'
import { Save, ArrowRight } from 'lucide-react'
import api from '../services/api'
import { formValues } from '../lib/utils'
import { useAction } from '../hooks/useData'
import { Notice } from '../components/Common'
import { Button } from '../components/ui/button'

export default function Profile() {
  const {
    home: { business: b, options },
    refresh,
    user,
    refreshUser,
    notify,
  } = useOutletContext()
  const navigate = useNavigate()
  const profile = useAction()
  const account = useAction()
  function submit(e) {
    e.preventDefault()
    const fields = formValues(e)
    profile.run(async () => {
      if (b) await api.put('/business', fields)
      else await api.post('/business', fields)
      notify('Profil usaha tersimpan.')
      refresh()
      navigate('/app', { replace: true })
    })
  }
  function editAccount(e) {
    e.preventDefault()
    const fields = formValues(e)
    account.run(async () => {
      await api.put('/profile', fields)
      notify('Akun berhasil diperbarui.')
      refreshUser()
    })
  }
  return (
    <>
      <h1>{b ? 'Profil usaha' : 'Kenalkan usahamu'}</h1>
      <p className="lead">
        {b
          ? 'Perbarui informasi yang dipakai untuk analisis berikutnya.'
          : 'Lengkapi profil agar rekomendasi sesuai dengan jenis usaha dan calon pelangganmu.'}
      </p>
      <form className="card field-grid" onSubmit={submit}>
        <label>
          Nama usaha
          <input
            required
            name="business_name"
            maxLength="255"
            defaultValue={b?.business_name}
            placeholder="Contoh, Kopi Toba"
          />
        </label>
        <label>
          Kategori usaha
          <select required name="category" defaultValue={b?.category || ''}>
            <option disabled value="">
              Pilih kategori
            </option>
            {[...new Set([...options.categories, b?.category].filter(Boolean))].map((x) => (
              <option key={x}>{x}</option>
            ))}
          </select>
        </label>
        <label>
          Provinsi
          <select required name="province" defaultValue={b?.province || ''}>
            <option value="" disabled>
              Pilih provinsi
            </option>
            {[...new Set([...options.provinces, b?.province].filter(Boolean))].map((x) => (
              <option key={x}>{x}</option>
            ))}
          </select>
        </label>
        <label>
          Kota atau kabupaten
          <input
            required
            name="city"
            maxLength="100"
            defaultValue={b?.city}
            placeholder="Contoh, Medan"
          />
        </label>
        <label className="full">
          Alamat usaha
          <input
            required
            name="address"
            maxLength="500"
            defaultValue={b?.address}
            placeholder="Jalan dan nomor tempat usaha"
          />
        </label>
        <label>
          Skala usaha
          <select name="business_scale" defaultValue={b?.business_scale || 'micro'}>
            <option value="micro">Mikro</option>
            <option value="small">Kecil</option>
            <option value="medium">Menengah</option>
          </select>
        </label>
        <label>
          Target pasar
          <input
            required
            name="target_market"
            maxLength="255"
            defaultValue={b?.target_market}
            placeholder="Contoh, mahasiswa dan pekerja"
          />
        </label>
        <label className="full">
          Deskripsi usaha
          <textarea
            required
            rows={3}
            name="description"
            maxLength="1200"
            defaultValue={b?.description}
            placeholder="Apa yang kamu tawarkan dan apa keunikannya?"
          />
        </label>
        <p className="full">
          {options.gemini
            ? 'Saat membuat analisis atau kampanye, informasi usaha termasuk deskripsi dan target pasar dikirim ke Gemini. Alamat lengkap dan email tidak disertakan.'
            : 'Saat ini, rekomendasi dibuat dengan aturan lokal.'}{' '}
          Hindari memasukkan data pribadi dalam deskripsi.
        </p>
        <div className="full">
          <Notice error message={profile.error} />
          <Button busy={profile.busy} type="submit">
            {b ? (
              <>
                <Save />
                Simpan perubahan
              </>
            ) : (
              <>
                Simpan dan lanjutkan
                <ArrowRight />
              </>
            )}
          </Button>
        </div>
      </form>
      <form className="card field-grid mt-6" onSubmit={editAccount}>
        <h2 className="full">Akun saya</h2>
        <label>
          Nama lengkap
          <input name="name" required maxLength="100" defaultValue={user.name} />
        </label>
        <label>
          Email
          <input required type="email" name="email" maxLength="255" defaultValue={user.email} />
        </label>
        <div className="full">
          <Notice error message={account.error} />
          <Button variant="outline" busy={account.busy} type="submit">
            <Save />
            Simpan akun
          </Button>
        </div>
      </form>
    </>
  )
}
