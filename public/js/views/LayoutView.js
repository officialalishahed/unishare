const LayoutView = {
  render(user) {
    const auth = user
      ? `<a href="#" id="logoutLink">Logout (${Helpers.esc(user.full_name.split(' ')[0])})</a>`
      : `<span><a href="login.html">Login</a> / <a href="register.html">Register</a></span>`;

    document.getElementById('site-header').innerHTML = `
      <nav class="navbar"><div class="nav-inner">
        <a class="logo" href="index.html">Uni<span>Share</span></a>
        <button class="menu-btn" id="menuBtn">☰</button>
        <div class="nav-links" id="navLinks">
          <a href="index.html">Home</a>
          <a href="explore.html">Explore</a>
          <a href="explore.html?type=Donate">Donate</a>
          <a href="explore.html?type=Rent">Rent</a>
          <a href="explore.html?type=Sell">Sell</a>
          <a href="add-item.html">Add Item</a>
          ${auth}
          <a href="dashboard.html">My Dashboard</a>
        </div>
      </div></nav>`;

    document.getElementById('site-footer').innerHTML = `
      <div class="container footer-grid">
        <div><h3 class="logo">Uni<span>Share</span></h3><p>Donate, rent and sell unused academic items on campus.</p></div>
        <div><h4>Quick Links</h4><a href="index.html">Home</a><a href="explore.html">Explore</a><a href="add-item.html">Add Item</a><a href="about.html">About</a></div>
        <div><h4>Contact</h4><p>unishare@example.edu</p><p>PHP + MySQL MVC Project</p></div>
      </div>
      <p class="copy">© 2026 UniShare</p>`;
  },
  msg(id, text, type = 'error') {
    const el = document.getElementById(id);
    if (!el) return;
    el.textContent = text;
    el.className = `msg ${type}`;
  },
  card(it) {
    return `
      <a class="card" href="item.html?id=${it.id}">
        <div class="card-img"><span class="emoji-img">${Helpers.esc(it.emoji || '📦')}</span></div>
        <div class="card-body">
          ${Helpers.badge(it.type)}
          <span class="status ${it.availability === 'Available' ? 'available' : ''}">${Helpers.esc(it.availability)}</span>
          <h3>${Helpers.esc(it.title)}</h3>
          <p class="price">${Helpers.price(it)}</p>
          <p class="muted small">${Helpers.esc(it.category)} • ${Helpers.esc(it.condition_state)}</p>
        </div>
      </a>`;
  }
};
