import { test, expect } from '@playwright/test'
import process from 'node:process'

for (const mobile of [false, true]) {
  test(mobile ? 'Ponsel' : 'Desktop', async ({ page, context }) => {
    const errors = []
    page.on('pageerror', (e) => errors.push(e.message))
    await page.setViewportSize(mobile ? { width: 390, height: 844 } : { width: 1440, height: 960 })
    await context.grantPermissions(['clipboard-read', 'clipboard-write'])
    const shot = async (label) => {
      await page.evaluate(() => document.fonts.ready)
      expect(
        await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth),
      ).toBeTruthy()
      if (process.env.CAPTURE_DIR)
        await page.screenshot({
          path: process.env.CAPTURE_DIR + '/' + label + (mobile ? '-mobile' : '') + '.png',
        })
    }
    const navigate = async (label) => {
      if (mobile) await page.getByRole('button', { name: 'Buka menu' }).click()
      await page.getByRole('link', { name: label, exact: true }).click()
    }
    const email = 'demo' + Date.now() + '@example.com'
    const fill = (name, value) => page.locator('form [name="' + name + '"]').fill(value)
    await page.goto('/')
    await page.locator('.hero-photo').evaluate((img) => img.decode())
    await shot('landing')
    await page.getByRole('button', { name: 'Fashion' }).click()
    await expect(page.getByText('Batik modern')).toBeVisible()
    await page.getByRole('link', { name: 'Mulai gratis' }).first().click()
    await fill('name', 'Pemilik Kedai')
    await fill('email', email)
    await fill('password', 'password-demo-2026')
    await fill('password_confirmation', 'password-demo-2026')
    await page.getByRole('button', { name: 'Daftar', exact: true }).click()
    await expect(page.getByText('Akun berhasil dibuat.', { exact: false })).toBeVisible()
    await fill('email', email)
    await fill('password', 'password-demo-2026')
    await page.getByRole('button', { name: 'Masuk', exact: true }).click()
    await fill('business_name', 'Kopi Toba')
    await page.locator('[name=category]').selectOption('Kuliner')
    await page.locator('[name=province]').selectOption('Sumatera Utara')
    await fill('city', 'Medan')
    await fill('address', 'Jalan Contoh 1')
    await fill('target_market', 'mahasiswa')
    await fill('description', 'Kedai kopi dan minuman teh')
    await shot('profile')
    await page.getByRole('button', { name: 'Simpan dan lanjutkan' }).click()
    await page.getByRole('link', { name: 'Jelajahi tren' }).click()
    await page.getByLabel('Wilayah tren').selectOption('Sumatera Utara')
    await page.getByLabel('Kategori tren').selectOption('Kuliner')
    await page.locator('.trend-list button').filter({ hasText: 'Matcha' }).click()
    await page.getByRole('button', { name: 'Ikuti', exact: true }).click()
    await expect(page.locator('.trend-detail h2')).toHaveText('Matcha')
    await page.locator('.filters button').first().click()
    await expect(page.locator('.trend-list button')).toHaveCount(1)
    await expect(page.locator('.recharts-surface').first()).toBeVisible()
    await shot('trends')
    await page.getByRole('button', { name: 'Analisis peluang' }).click()
    await expect(page.getByRole('heading', { name: 'Hasil analisis' })).toBeVisible()
    await shot('analysis')
    await page.getByRole('button', { name: 'Buat kampanye' }).click()
    await page.getByRole('button', { name: 'Salin caption dan tagar' }).click()
    await expect(page.getByText('Tersalin')).toBeVisible()
    expect(await page.evaluate(() => navigator.clipboard.readText())).toContain('#Matcha')
    await shot('campaign')
    await navigate('Riwayat')
    await expect(page.locator('.entries a')).toHaveCount(2)
    await navigate('Dashboard')
    await expect(page.getByText('Baca analisis')).toBeVisible()
    await shot('dashboard')
    await page.reload()
    await expect(page.getByText('Baca analisis')).toBeVisible()
    if (mobile) await page.getByRole('button', { name: 'Buka menu' }).click()
    await page.getByRole('button', { name: 'Keluar' }).click()
    await expect(page).toHaveURL(/masuk/)
    expect(errors).toEqual([])
  })
}
