import { useEffect, useRef } from 'react'
import { ArrowUp } from 'lucide-react'

export default function Atmosphere() {
  const background = useRef(null)
  const progress = useRef(null)
  const back = useRef(null)
  useEffect(() => {
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)')
    let frame = 0,
      x = 0.5,
      y = 0.5
    const seen = new WeakSet()
    const reveal = new IntersectionObserver(
      (entries) =>
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return
          const el = entry.target
          reveal.unobserve(el)
          if (!motion.matches)
            el.animate(
              [
                { opacity: 0.65, translate: '0 12px' },
                { opacity: 1, translate: '0 0' },
              ],
              { duration: 400, easing: 'ease-out' },
            )
        }),
      { rootMargin: '20px' },
    )
    function scan() {
      document.querySelectorAll('main .card,.landing section,.guide,.auth-panel form').forEach((el) => {
        if (!seen.has(el)) {
          seen.add(el)
          reveal.observe(el)
        }
      })
    }
    function tick() {
      frame = 0
      const max = document.documentElement.scrollHeight - innerHeight
      const pct = max > 0 ? Math.min(1, Math.max(0, scrollY / max)) : 0
      progress.current.style.transform = 'scaleX(' + pct + ')'
      back.current.hidden = scrollY < 520
      if (!motion.matches)
        background.current.style.transform =
          'translate3d(' + (x - 0.5) * 7 + 'vw,' + ((y - 0.5) * 6 - pct * 5) + 'vh,0)'
    }
    function schedule() {
      if (!frame) frame = requestAnimationFrame(tick)
    }
    function move(e) {
      if (e.pointerType === 'mouse' && !motion.matches) {
        x = e.clientX / innerWidth
        y = e.clientY / innerHeight
        schedule()
      }
    }
    function press(e) {
      if (motion.matches) return
      const button = e.target.closest('button,a.btn,.side a,.entries a,.text-link,summary')
      if (!button || button.disabled) return
      button.animate([{ scale: '1' }, { scale: '.965' }, { scale: '1' }], {
        duration: 240,
        easing: 'ease-out',
      })
      if (!e.detail) return
      const effect = document.createElement('i')
      effect.className = 'click-wave'
      effect.style.left = e.clientX + 'px'
      effect.style.top = e.clientY + 'px'
      document.body.appendChild(effect)
      effect.animate(
        [
          { transform: 'scale(.15)', opacity: 0.65 },
          { transform: 'scale(1.25)', opacity: 0 },
        ],
        { duration: 375, easing: 'ease-out' },
      ).onfinish = () => effect.remove()
    }
    const mutations = new MutationObserver((records) => {
      if (
        records.some((r) =>
          [...r.addedNodes].some((n) => n.nodeType === 1 && n.matches('main,div,section,form,article')),
        )
      )
        scan()
    })
    const resizer = new ResizeObserver(schedule)
    mutations.observe(document.getElementById('root'), { childList: true, subtree: true })
    resizer.observe(document.body)
    scan()
    schedule()
    window.addEventListener('pointermove', move, { passive: true })
    window.addEventListener('scroll', schedule, { passive: true })
    document.addEventListener('click', press, true)
    return () => {
      mutations.disconnect()
      resizer.disconnect()
      reveal.disconnect()
      cancelAnimationFrame(frame)
      window.removeEventListener('pointermove', move)
      window.removeEventListener('scroll', schedule)
      document.removeEventListener('click', press, true)
    }
  }, [])
  return (
    <>
      <div className="atmosphere" ref={background} aria-hidden="true" />
      <div className="read-progress" ref={progress} aria-hidden="true" />
      <button
        hidden
        className="back-to-top"
        ref={back}
        aria-label="Kembali ke atas"
        onClick={() => window.scrollTo({ top: 0 })}
      >
        <ArrowUp />
      </button>
    </>
  )
}
