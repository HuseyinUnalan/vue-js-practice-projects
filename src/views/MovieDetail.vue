<template>
  <div class="movie-detail-container">
    <div v-if="loading" class="loading">Yükleniyor...</div>

    <div v-else-if="movie" class="movie-content">
      <button @click="$router.back()" class="back-button">← Geri</button>

      <div class="movie-header">
        <h2>{{ movie.Title }} ({{ movie.Year }})</h2>
        <div class="imdb-rating">
          <span class="star">★</span> {{ movie.imdbRating }}/10
        </div>
      </div>

      <div class="movie-body">
        <div class="poster-container">
          <img
            :src="movie.Poster !== 'N/A' ? movie.Poster : '/default.png'"
            alt="poster"
            class="movie-poster"
          />
        </div>

        <div class="movie-info">
          <div class="info-row">
            <span class="info-label">Tür:</span>
            <span>{{ movie.Genre }}</span>
          </div>
          <div class="info-row">
            <span class="info-label">Yönetmen:</span>
            <span>{{ movie.Director }}</span>
          </div>
          <div class="info-row">
            <span class="info-label">Oyuncular:</span>
            <span>{{ movie.Actors }}</span>
          </div>
          <div class="info-row">
            <span class="info-label">Süre:</span>
            <span>{{ movie.Runtime }}</span>
          </div>
          <div class="info-row">
            <span class="info-label">Ülke:</span>
            <span>{{ movie.Country }}</span>
          </div>
          <div class="info-row">
            <span class="info-label">Dil:</span>
            <span>{{ movie.Language }}</span>
          </div>
        </div>
      </div>

      <div class="movie-plot">
        <h3>Konu</h3>
        <p>{{ movie.Plot }}</p>
      </div>

      <div v-if="movie.Ratings && movie.Ratings.length" class="ratings">
        <h3>Değerlendirmeler</h3>
        <div class="rating-grid">
          <div
            v-for="rating in movie.Ratings"
            :key="rating.Source"
            class="rating-item"
          >
            <div class="rating-source">{{ rating.Source }}</div>
            <div class="rating-value">{{ rating.Value }}</div>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="not-found">
      <p>Film bulunamadı.</p>
      <button @click="$router.back()" class="back-button">← Geri</button>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "MovieDetail",
  data() {
    return {
      movie: null,
      loading: true,
    };
  },
  async created() {
    await this.fetchMovie();
  },
  methods: {
    async fetchMovie() {
      this.loading = true;
      try {
        const API_KEY = "df62f309"; // API key'inizi kullanın
        const response = await axios.get(
          `https://www.omdbapi.com/?apikey=${API_KEY}&i=${this.$route.params.id}`
        );
        this.movie = response.data;

        // Sayfa başlığını film adıyla değiştir
        if (this.movie && this.movie.Title) {
          document.title = `${this.movie.Title} (${this.movie.Year}) - Film Detay`;
        }
      } catch (error) {
        console.error("Film bilgisi alınamadı:", error);
        document.title = "Film Bulunamadı";
      } finally {
        this.loading = false;
      }
    },
    goBack() {
      // Eğer arama sayfasından geldiyse
      if (this.$route.query.fromSearch) {
        this.$router.push("/search"); // Arama sayfasına direkt yönlendir
      } else {
        this.$router.back(); // Normal geri davranışı
      }
    },
  },
  watch: {
    "$route.params.id": {
      immediate: true, // Sayfa ilk açıldığında da çalışır
      handler(newId) {
        if (newId) {
          this.fetchMovie();
        }
      },
    },
  },
};
</script>

<style scoped>
.movie-detail-container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 20px;
}

.loading {
  text-align: center;
  padding: 50px;
  font-size: 1.2rem;
}

.back-button {
  background: none;
  border: none;
  color: #42b983;
  font-size: 1rem;
  cursor: pointer;
  margin-bottom: 20px;
  padding: 5px 10px;
}

.back-button:hover {
  text-decoration: underline;
}

.movie-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.movie-header h2 {
  margin: 0;
  color: #2c3e50;
}

.imdb-rating {
  background-color: #f5c518;
  color: #000;
  padding: 5px 10px;
  border-radius: 4px;
  font-weight: bold;
  display: flex;
  align-items: center;
  gap: 5px;
}

.star {
  color: #000;
}

.movie-body {
  display: flex;
  gap: 30px;
  margin-bottom: 30px;
}

.poster-container {
  flex: 0 0 300px;
}

.movie-poster {
  width: 100%;
  border-radius: 8px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.movie-info {
  flex: 1;
}

.info-row {
  margin-bottom: 10px;
  display: flex;
}

.info-label {
  font-weight: bold;
  min-width: 100px;
  color: #2c3e50;
}

.movie-plot {
  background-color: #f8f9fa;
  padding: 20px;
  border-radius: 8px;
  margin-bottom: 30px;
}

.movie-plot h3 {
  margin-top: 0;
  color: #2c3e50;
}

.ratings h3 {
  color: #2c3e50;
}

.rating-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 15px;
  margin-top: 15px;
}

.rating-item {
  background-color: #f8f9fa;
  padding: 15px;
  border-radius: 8px;
}

.rating-source {
  font-weight: bold;
  margin-bottom: 5px;
}

.not-found {
  text-align: center;
  padding: 50px;
}

.not-found p {
  font-size: 1.2rem;
  margin-bottom: 20px;
}

@media (max-width: 768px) {
  .movie-body {
    flex-direction: column;
  }

  .poster-container {
    margin-bottom: 20px;
  }
}
</style>