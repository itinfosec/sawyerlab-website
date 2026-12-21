(() => {
  const root = document.documentElement
  const saved = localStorage.getItem('sawyerlab-theme')
  if (saved) root.dataset.theme = saved

  document.querySelector('.theme-toggle')?.addEventListener('click', () => {
    const next = root.dataset.theme === 'light' ? 'dark' : 'light'
    root.dataset.theme = next
    localStorage.setItem('sawyerlab-theme', next)
  })

  const menu = document.querySelector('.main-nav')
  document.querySelector('.menu-toggle')?.addEventListener('click', (event) => {
    const open = menu?.classList.toggle('open') ?? false
    event.currentTarget.setAttribute('aria-expanded', String(open))
  })
})()
