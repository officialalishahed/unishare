const ApiClient = {
  csrf: '',
  async req(url, { method = 'GET', body = null } = {}) {
    const headers = { 'Accept': 'application/json' };
    if (body) {
      headers['Content-Type'] = 'application/json';
      if (this.csrf) headers['X-CSRF-Token'] = this.csrf;
    }
    const res = await fetch(url, {
      method,
      credentials: 'same-origin',
      headers,
      body: body ? JSON.stringify(body) : null
    });
    const data = await res.json();
    if (data.csrf) this.csrf = data.csrf;
    if (!res.ok) throw data;
    return data;
  },
  me() { return this.req('api/auth.php?action=me'); },
  login(email, password, remember) { return this.req('api/auth.php?action=login', { method: 'POST', body: { email, password, remember } }); },
  register(payload) { return this.req('api/auth.php?action=register', { method: 'POST', body: payload }); },
  logout() { return this.req('api/auth.php?action=logout', { method: 'POST', body: {} }); },
  list(params = '') { return this.req(`api/listings.php${params ? '?' + params : ''}`); },
  getItem(id) { return this.req(`api/listing.php?id=${id}`); },
  createItem(payload) { return this.req('api/listings.php', { method: 'POST', body: payload }); },
  patchItem(id, payload) { return this.req(`api/listing.php?id=${id}`, { method: 'PATCH', body: payload }); },
  deleteItem(id) { return this.req(`api/listing.php?id=${id}`, { method: 'DELETE', body: {} }); }
};
