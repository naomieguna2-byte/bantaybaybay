document.addEventListener('DOMContentLoaded', () => {
  // Mobile sidebar toggle
  const menu = document.querySelector('[data-menu]');
  const sidebar = document.querySelector('.sidebar');
  if (menu && sidebar) menu.addEventListener('click', () => sidebar.classList.toggle('open'));

  // Page filter (My Reports): search box + status dropdown
  const search = document.querySelector('[data-filter]');
  const status = document.querySelector('[data-status-filter]');
  const topSearch = document.querySelector('.topbar .top-search input');
  const items = [...document.querySelectorAll(
    'tbody tr, [data-report-row], .alert-card, .notification-item'
  )];

  function filterRows() {
    const q = (search?.value || '').trim().toLowerCase();
    const t = (topSearch?.value || '').trim().toLowerCase();
    const s = (status?.value || '').toLowerCase().replace(' ', '-');
    items.forEach(row => {
      const text = row.textContent.toLowerCase();
      const matchesText = text.includes(q) && text.includes(t);
      const matchesStatus = !s || row.querySelector('.status')?.classList.contains(s);
      row.hidden = !(matchesText && matchesStatus);
    });
  }
  search?.addEventListener('input', filterRows);
  status?.addEventListener('change', filterRows);
  topSearch?.addEventListener('input', filterRows);

  // Confirm dialogs
  document.querySelectorAll('[data-confirm]').forEach(button => {
    button.addEventListener('click', event => {
      if (!confirm(button.dataset.confirm || 'Are you sure?')) event.preventDefault();
    });
  });
});