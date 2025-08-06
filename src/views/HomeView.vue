<template>
  <div class="home-container">
    <div class="welcome-section">
      <div class="welcome-icon">
        <i class="fas fa-map-marked-alt fa-4x"></i>
      </div>
      <h1>Hoş Geldiniz!</h1>
      <p class="subtitle">İl ve İlçe Yönetim Sistemine Erişiminiz Var</p>
    </div>

    <div class="features-grid">
      <div class="feature-card" @click="$router.push('/add/cities')">
        <div class="feature-icon">
          <i class="fas fa-plus-circle"></i>
        </div>
        <h3>İl/İlçe Ekle</h3>
        <p>Yeni il ve ilçe kayıtları oluşturun</p>
      </div>

      <div class="feature-card" @click="$router.push('/cities')">
        <div class="feature-icon">
          <i class="fas fa-list-ul"></i>
        </div>
        <h3>İl/İlçe Listesi</h3>
        <p>Kayıtlı il ve ilçeleri görüntüleyin</p>
      </div>

      <div class="feature-card" @click="$router.push('/movies')">
        <div class="feature-icon">
          <i class="fas fa-chart-bar"></i>
        </div>
        <h3>Film Arayın</h3>
        <p>İstediğiniz filmi arayın ve bilgi edinin</p>
      </div>
    </div>

    <div class="quick-actions">
      <button class="action-btn" @click="$router.push('/add/cities')">
        <i class="fas fa-plus"></i> Hızlı Ekleme
      </button>
      <button class="action-btn outline" @click="$router.push('/cities')">
        <i class="fas fa-search"></i> Hızlı Arama
      </button>
    </div>
  </div>
</template>

<script>
export default {
  name: 'HomeView',
  mounted() {
    document.title = "Ana Sayfa | İl-İlçe Yönetimi";
  }
}
</script>

<style scoped>
.home-container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 20px;
}

.welcome-section {
  text-align: center;
  margin-bottom: 50px;
  padding: 30px;
  background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
  border-radius: 15px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.welcome-icon {
  color: #42b983;
  margin-bottom: 20px;
}

h1 {
  color: #2c3e50;
  font-size: 2.5rem;
  margin-bottom: 10px;
}

.subtitle {
  color: #7f8c8d;
  font-size: 1.2rem;
  margin-bottom: 0;
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 25px;
  margin-bottom: 40px;
}

.feature-card {
  background: white;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
  transition: all 0.3s ease;
  cursor: pointer;
  text-align: center;
  border: 1px solid #eee;
}

.feature-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
  border-color: #42b983;
}

.feature-icon {
  font-size: 2rem;
  color: #42b983;
  margin-bottom: 15px;
}

.feature-card h3 {
  color: #2c3e50;
  margin-bottom: 10px;
}

.feature-card p {
  color: #7f8c8d;
  margin-bottom: 0;
}

.quick-actions {
  display: flex;
  justify-content: center;
  gap: 15px;
  margin-top: 30px;
}

.action-btn {
  padding: 12px 25px;
  background-color: #42b983;
  color: white;
  border: none;
  border-radius: 50px;
  font-size: 1rem;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  gap: 8px;
}

.action-btn:hover {
  background-color: #3aa876;
  transform: translateY(-2px);
}

.action-btn.outline {
  background: transparent;
  color: #42b983;
  border: 2px solid #42b983;
}

.action-btn.outline:hover {
  background: rgba(66, 185, 131, 0.1);
}
</style>