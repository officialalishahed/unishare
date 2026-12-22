const AppController = {
  currentUser: null,
  async init() {
    try {
      const res = await ApiClient.me();
      this.currentUser = res.user;
    } catch {
      this.currentUser = null;
    }
    LayoutView.render(this.currentUser);

    document.getElementById('menuBtn')?.addEventListener('click', () => {
      document.getElementById('navLinks')?.classList.toggle('open');
    });
    document.getElementById('logoutLink')?.addEventListener('click', async (e) => {
      e.preventDefault();
      await ApiClient.logout();
      location.href = 'index.html';
    });
  }
};
