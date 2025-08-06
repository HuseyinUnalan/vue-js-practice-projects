<template>
  <div id="app">
    <nav class="navigation">
      <router-link to="/">Ana Sayfa</router-link> |
      <router-link to="/add/cities">İl-İlçe Ekle</router-link> |
      <router-link to="/cities">İl-İlçe Listesi</router-link> |
      <router-link to="/movies">Film Ara</router-link>
    </nav>
    <main class="main-content">
      <router-view />
    </main>
  </div>
</template>

<script>
export default {
  name: "App",
  mounted() {
    document.title = "İl-İlçe Yönetim Sistemi";
  },
};
</script>

<style>
#app {
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
  min-height: 100vh;
}

.navigation {
  padding: 20px 0;
  border-bottom: 1px solid #eee;
  margin-bottom: 30px;
  display: flex;
  justify-content: center;
  gap: 20px;
}

.navigation a {
  color: #2c3e50;
  text-decoration: none;
  font-size: 1.1rem;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  gap: 5px;
}

.navigation a:hover {
  color: #42b983;
  transform: translateY(-2px);
}

.navigation a.router-link-exact-active {
  color: #42b983;
  font-weight: bold;
  border-bottom: 2px solid #42b983;
}

.main-content {
  padding: 20px 0;
}

/* Font Awesome ikonları için */
.icon {
  font-size: 1.2rem;
}
</style>