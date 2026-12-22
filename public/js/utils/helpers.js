const Helpers = {
  esc(v) {
    return String(v ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  },
  q(name) {
    return new URLSearchParams(window.location.search).get(name) || '';
  },
  badge(type) {
    const cls = type === 'Donate' ? 'badge-donate' : type === 'Rent' ? 'badge-rent' : 'badge-sell';
    return `<span class="badge ${cls}">${Helpers.esc(type)}</span>`;
  },
  price(it) {
    if (it.type === 'Donate') return 'Free';
    if (it.type === 'Rent') return `৳${Number(it.rental_rate)} / ${Helpers.esc(it.rental_unit || 'day')}`;
    return `৳${Number(it.price)}`;
  }
};
