document.addEventListener('DOMContentLoaded', function () {
  'use strict'

  const tabs = Array.from(document.querySelectorAll('.tally-search-results [role="tab"]'))

  const select = function (selected) {
    tabs.forEach(function (tab) {
      const active = tab === selected
      tab.classList.toggle('active', active)
      tab.setAttribute('aria-selected', String(active))
      tab.tabIndex = active ? 0 : -1
      document.getElementById(tab.getAttribute('aria-controls')).style.display = active ? '' : 'none'
    })
  }

  tabs.forEach(function (tab, index) {
    tab.addEventListener('click', function () {
      select(tab)
    })
    tab.addEventListener('keydown', function (event) {
      if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') {
        return
      }
      event.preventDefault()
      const next = tabs[(index + (event.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length]
      select(next)
      next.focus()
    })
  })
})
