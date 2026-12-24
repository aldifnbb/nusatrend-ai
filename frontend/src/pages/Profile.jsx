import { useState } from 'react'
import Select from 'react-select'
import { useNavigate, useOutletContext } from 'react-router-dom'
import { ArrowRight, PencilLine, Search, Store, MapPin, CircleCheck } from 'lucide-react'
import api from '../services/api'
import { formValues } from '../lib/utils'
import { useAction, useData } from '../hooks/useData'
import { Notice } from '../components/Common'
import { Button } from '../components/ui/button'

const scales = { micro: 'Mikro', small: 'Kecil', medium: 'Menengah' }

function Pick({ id, label, choices, value, onChange, placeholder, disabled = false, source }) {
  const options = choices || (source?.data || []).map((x) => ({ value: x.code, label: x.name }))
  return (
    <div className="pick">
      <label htmlFor={id}>{label}</label>
      <Select
        inputId={id}
        aria-label={label}
        classNamePrefix="pick"
        options={options}
        isDisabled={disabled}
        isLoading={source?.loading}
        isSearchable
        isClearable
        openMenuOnFocus
        maxMenuHeight={234}
        menuPlacement="auto"
        value={options.find((x) => x.value === value) || null}
        onChange={(x) => onChange(x?.value || '', x)}
        required
        placeholder={disabled ? 'Pilih wilayah di atas dahulu' : placeholder || 'Ketik atau pilih…'}
        loadingMessage={() => 'Memuat pilihan…'}
        noOptionsMessage={() => 'Pilihan tidak ditemukan'}
      />
      {source?.error && (
        <button className="text-link" type="button" onClick={source.reload}>
          Gagal memuat. Coba lagi
        </button>
      )}
    </div>
  )
}
function Editor({ b, options, close }) {
  const { notify, refresh } = useOutletContext()
  const navigate = useNavigate()
  const { run, busy, error } = useAction()
  const catalog = options.industries
  const [category, setCategory] = useState(catalog[b?.category] ? b.category : '')
  const [sub, setSub] = useState(catalog[b?.category]?.includes(b?.sub_category) ? b.sub_category : '')
  const [path, setPath] = useState(b?.area_code || '')
  const province = path.slice(0, 2),
    city = path.slice(0, 5),
    district = path.slice(0, 8)
  const areas = useData('/areas')
  const cities = useData(province ? '/areas/' + province : null)
  const districts = useData(city.length === 5 ? '/areas/' + city : null)
  const villages = useData(district.length === 8 ? '/areas/' + district : null)
  const [query, setQuery] = useState('')
  const results = Object.entries(catalog)
    .flatMap(([group, list]) => list.map((title) => ({ group, title })))
    .filter((x) => (x.group + ' ' + x.title).toLowerCase().includes(query.trim().toLowerCase()))
  function submit(e) {
    e.preventDefault()
    const fields = { ...formValues(e), category, sub_category: sub, area_code: path }
    run(async () => {
      if (b) await api.put('/business', fields)
      else await api.post('/business', fields)
      notify('Profil usaha tersimpan.')
      refresh()
      if (!b) navigate('/app', { replace: true })
      else close()
    })
  }
  return (
    <form className="card field-grid profile-edit" onSubmit={submit}>
      <h2 className="full section-caption">
        <Store /> Tentang usaha
      </h2>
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
        Skala usaha
        <select name="business_scale" defaultValue={b?.business_scale || 'micro'}>
          {Object.entries(scales).map(([v, t]) => (
            <option key={v} value={v}>
              {t}
            </option>
          ))}
        </select>
      </label>
      <div className="full quick-find">
        <label htmlFor="lookup">
          <Search />
          Cari jenis usaha
        </label>
        <input
          type="search"
          id="lookup"
          value={query}
          placeholder="Misalnya kopi, ulos, atau bengkel"
          onChange={(e) => setQuery(e.target.value)}
          onKeyDown={(e) => {
            if (e.key === 'Enter') {
              e.preventDefault()
              e.currentTarget.parentElement.querySelector('button')?.click()
            }
          }}
        />
        {query.trim() && (
          <div className="matches">
            {results.map((x) => (
              <button
                key={x.group + x.title}
                type="button"
                onClick={() => {
                  setCategory(x.group)
                  setSub(x.title)
                  setQuery('')
                }}
              >
                {x.title}
                <small>{x.group}</small>
              </button>
            ))}
            {!results.length && <p>Coba kata yang lebih singkat, misalnya “kopi”.</p>}
          </div>
        )}
        {!query && (
          <small>Pilih hasil pencarian untuk mengisi kedua kolom di bawah secara otomatis.</small>
        )}
      </div>
      <Pick
        id="category"
        label="Kategori usaha"
        choices={Object.keys(catalog).map((x) => ({ value: x, label: x }))}
        value={category}
        onChange={(v) => {
          setCategory(v)
          setSub('')
        }}
      />
      <Pick
        id="sub_category"
        label="Subkategori usaha"
        choices={(catalog[category] || Object.values(catalog).flat()).map((x) => ({
          value: x,
          label: x,
        }))}
        value={sub}
        onChange={(v) => {
          setSub(v)
          if (v) setCategory(Object.keys(catalog).find((g) => catalog[g].includes(v)))
        }}
      />
      <label>
        Target pasar
        <input
          required
          name="target_market"
          maxLength="255"
          defaultValue={b?.target_market}
          placeholder="Mahasiswa dan pekerja"
        />
      </label>
      <label>
        Kisaran harga (opsional)
        <input
          name="price_range"
          maxLength="100"
          defaultValue={b?.price_range}
          placeholder="Rp15.000–Rp30.000"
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
      <h2 className="full section-caption">
        <MapPin /> Lokasi usaha
      </h2>
      {b && !b.area_code && (
        <p className="full">
          Wilayah sebelumnya {[b.district, b.city, b.province].filter(Boolean).join(', ')}. Pilih kembali
          wilayah hingga desa atau kelurahan untuk mengaktifkan peta kecamatan.
        </p>
      )}
      <Pick
        label="Provinsi"
        id="province"
        source={areas}
        value={province}
        onChange={(v) => setPath(v)}
      />
      <Pick
        label="Kabupaten/Kota"
        id="city"
        source={cities}
        disabled={!province}
        value={city}
        onChange={(v) => setPath(v || province)}
      />
      <Pick
        label="Kecamatan"
        id="district"
        source={districts}
        disabled={city.length !== 5}
        value={district}
        onChange={(v) => setPath(v || city)}
      />
      <Pick
        label="Desa/Kelurahan"
        id="village"
        source={villages}
        disabled={district.length !== 8}
        value={path}
        onChange={(v) => setPath(v || district)}
      />
      <label className="full">
        Detail alamat
        <textarea
          required
          name="address"
          rows={2}
          maxLength="500"
          defaultValue={b?.address}
          placeholder="Jl. Merdeka No. 5, di simpang dekat pasar"
        />
      </label>
      <p className="full">
        {options.gemini
          ? 'Analisis, chat, dan kampanye mengirim ringkasan usaha ke Gemini. Kolom email dan detail alamat tidak disertakan.'
          : 'Rekomendasi saat ini memakai aturan lokal.'}{' '}
        Hindari memasukkan data pribadi dalam deskripsi.
      </p>
      <div className="full">
        <Notice error message={error} />
        <div className="actions">
          <Button
            busy={busy}
            type="submit"
            disabled={
              !sub ||
              path.length !== 13 ||
              !villages.data ||
              !areas.data ||
              !cities.data ||
              !districts.data
            }
          >
            {b ? 'Simpan perubahan' : 'Simpan dan lanjutkan'}
            <ArrowRight />
          </Button>
          {b && (
            <Button variant="outline" type="button" disabled={busy} onClick={close}>
              Batal
            </Button>
          )}
        </div>
      </div>
    </form>
  )
}
function Details({ fields }) {
  return (
    <dl className="field-grid info-grid">
      {fields.map(([k, v]) => (
        <div key={k}>
          <dt>{k}</dt>
          <dd>{v || 'Belum diisi'}</dd>
        </div>
      ))}
    </dl>
  )
}
function Account({ user }) {
  const { notify, refreshUser } = useOutletContext()
  const [edit, setEdit] = useState(false)
  const { run, busy, error } = useAction()
  function save(e) {
    e.preventDefault()
    const fields = formValues(e)
    run(async () => {
      await api.put('/profile', fields)
      notify('Akun berhasil diperbarui.')
      setEdit(false)
      refreshUser()
    })
  }
  return (
    <section className="card mt-6">
      <div className="row">
        <h2>Akun saya</h2>
        {!edit && (
          <Button variant="outline" onClick={() => setEdit(true)}>
            <PencilLine />
            Edit akun
          </Button>
        )}
      </div>
      {edit ? (
        <form onSubmit={save} className="field-grid mt-5">
          <label>
            Nama lengkap
            <input name="name" required maxLength="100" defaultValue={user.name} />
          </label>
          <label>
            Email
            <input required type="email" name="email" maxLength="255" defaultValue={user.email} />
          </label>
          <div className="full">
            <Notice error message={error} />
            <div className="actions">
              <Button busy={busy} type="submit">
                Simpan akun
              </Button>
              <Button type="button" variant="outline" disabled={busy} onClick={() => setEdit(false)}>
                Batal
              </Button>
            </div>
          </div>
        </form>
      ) : (
        <Details
          fields={[
            ['Nama lengkap', user.name],
            ['Email', user.email],
          ]}
        />
      )}
    </section>
  )
}
export default function Profile() {
  const {
    home: { business: b, options },
    user,
  } = useOutletContext()
  const [edit, setEdit] = useState(!b)
  const toggle = (value) => {
    setEdit(value)
    window.scrollTo({ top: 0 })
  }
  return (
    <>
      <h1>{!b ? 'Kenalkan usahamu' : edit ? 'Edit profil usaha' : 'Profil usaha'}</h1>
      <p className="lead">
        {edit
          ? 'Lengkapi profil agar rekomendasi sesuai dengan jenis usaha dan calon pelangganmu.'
          : 'Informasi ini dipakai untuk peta, analisis, dan kampanye berikutnya.'}
      </p>
      {edit ? (
        <Editor b={b} options={options} close={() => toggle(false)} />
      ) : (
        <section className="card">
          <div className="row">
            <div>
              <span className="saved">
                <CircleCheck /> Profil tersimpan
              </span>
              <h2>{b.business_name}</h2>
            </div>
            <Button onClick={() => toggle(true)}>
              <PencilLine />
              Edit profil usaha
            </Button>
          </div>
          <Details
            fields={[
              ['Kategori', b.category],
              ['Subkategori', b.sub_category],
              ['Skala usaha', scales[b.business_scale]],
              ['Target pasar', b.target_market],
              ['Kisaran harga', b.price_range],
              ['Deskripsi', b.description],
              ['Provinsi', b.province],
              ['Kabupaten/Kota', b.city],
              ['Kecamatan', b.district],
              ['Desa/Kelurahan', b.village],
              ['Detail alamat', b.address],
            ]}
          />
        </section>
      )}
      <Account user={user} />
    </>
  )
}
