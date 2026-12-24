import { clsx } from 'clsx'
import { twMerge } from 'tailwind-merge'
export const cn = (...args) => twMerge(clsx(args))
export function date(value, short = false) {
  return new Date(value).toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'short',
    year: short ? undefined : 'numeric',
    timeZone: 'Asia/Jakarta',
  })
}
export function formValues(event) {
  return Object.fromEntries(new FormData(event.currentTarget))
}
