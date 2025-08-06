<template>
  <div class="movie-search-container">
    <h2>Film Arama</h2>

    <div class="search-controls">
      <input
        v-model="query"
        placeholder="Film adı girin..."
        @keyup.enter="searchMovies"
        class="search-input"
      />
      <button @click="searchMovies" class="search-button">Ara</button>
    </div>

    <div class="filters">
      <div class="filter-group">
        <label>Yıl:</label>
        <input
          v-model="year"
          type="number"
          placeholder="örn. 2005"
          class="search-input"
         />
      </div>
      <div class="filter-group">
        <label>Tür:</label>
        <select v-model="selectedGenre" class="search-input">
          <option value="">Tümü</option>
          <option>Action</option>
          <option>Drama</option>
          <option>Comedy</option>
          <option>Horror</option>
          <option>Sci-Fi</option>
        </select>
      </div>
    </div>

    <div v-if="loading" class="loading-indicator">
      <div class="spinner"></div>
      <span>Yükleniyor...</span>
    </div>

    <div v-if="movies.length === 0 && !loading" class="no-results">
      Sonuç bulunamadı
    </div>

    <div v-if="movies.length" class="movie-grid">
      <div v-for="movie in movies" :key="movie.imdbID" class="movie-card">
        <router-link
          :to="{ name: 'MovieDetail', params: { id: movie.imdbID } }"
          class="movie-link"
        >
          <img
            :src="movie.Poster !== 'N/A' ? movie.Poster : '/default.png'"
            alt="poster"
            class="movie-poster"
          />
          <div class="movie-info">
            <h3>{{ movie.Title }} ({{ movie.Year }})</h3>
            <p>{{ movie.Genre }}</p>
          </div>
        </router-link>
      </div>
    </div>

    <div v-if="movies.length" class="pagination">
      <button
        @click="prevPage"
        :disabled="currentPage === 1"
        class="page-button"
      >
        ◀ Önceki
      </button>
      <span class="page-info">Sayfa {{ currentPage }}</span>
      <button
        @click="nextPage"
        :disabled="currentPage * 20 >= totalResults"
        class="page-button"
      >
        Sonraki ▶
      </button>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "MovieSearch",
    mounted() {
    document.title = "Film Ara";
  },
  data() {
    return {
      query: "",
      year: "",
      selectedGenre: "",
      movies: [],
      loading: false,
      currentPage: 1,
      totalResults: 0,
    };
  },
  methods: {
    async searchMovies() {
      if (!this.query.trim() && !this.year && !this.selectedGenre) return;
      this.currentPage = 1;
      await this.fetchMovies();
    },
    async fetchMovies() {
      this.loading = true;
      this.movies = [];

      const API_KEY = "df62f309";
      const searchQuery = this.query.trim() || "the";
      const yearParam = this.year ? `&y=${this.year}` : "";
      const page1 = this.currentPage * 2 - 1;
      const page2 = page1 + 1;

      try {
        const [res1, res2] = await Promise.all([
          axios.get(
            `https://www.omdbapi.com/?apikey=${API_KEY}&s=${searchQuery}${yearParam}&page=${page1}`
          ),
          axios.get(
            `https://www.omdbapi.com/?apikey=${API_KEY}&s=${searchQuery}${yearParam}&page=${page2}`
          ),
        ]);

        let results = [];
        if (res1.data.Response === "True") results.push(...res1.data.Search);
        if (res2.data.Response === "True") results.push(...res2.data.Search);

        const detailed = await Promise.all(
          results.map((movie) =>
            axios.get(
              `https://www.omdbapi.com/?apikey=${API_KEY}&i=${movie.imdbID}`
            )
          )
        );

        const moviesWithGenres = detailed
          .filter((res) => res.data.Response === "True")
          .map((res) => res.data);

        const filtered = this.selectedGenre
          ? moviesWithGenres.filter((movie) =>
              movie.Genre.toLowerCase().includes(
                this.selectedGenre.toLowerCase()
              )
            )
          : moviesWithGenres;

        this.movies = filtered;
        this.totalResults = parseInt(res1.data.totalResults || "0");
      } catch (error) {
        console.error(error);
      } finally {
        this.loading = false;
      }
    },
    async nextPage() {
      this.currentPage++;
      await this.fetchMovies();
    },
    async prevPage() {
      if (this.currentPage > 1) {
        this.currentPage--;
        await this.fetchMovies();
      }
    },
  },
};
</script>

<style scoped>
.movie-search-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.search-controls {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
}

.search-input {
  flex: 1;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
}

.search-button {
  padding: 10px 20px;
  background-color: #42b983;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.filters {
  display: flex;
  gap: 20px;
  margin-bottom: 20px;
}

.filter-group {
  display: flex;
  align-items: center;
  gap: 5px;
}

.filter-group label {
  font-weight: bold;
}

.loading-indicator {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  gap: 10px;
}

.spinner {
  border: 3px solid rgba(0, 0, 0, 0.1);
  border-radius: 50%;
  border-top: 3px solid #42b983;
  width: 20px;
  height: 20px;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  0% {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(360deg);
  }
}

.movie-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 20px;
  margin-top: 20px;
}

.movie-card {
  border: 1px solid #eee;
  border-radius: 8px;
  overflow: hidden;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.movie-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.movie-link {
  text-decoration: none;
  color: inherit;
}

.movie-poster {
  width: 100%;
  height: 300px;
  object-fit: contain;
}

.movie-info {
  padding: 15px;
}

.movie-info h3 {
  margin: 0 0 5px 0;
  font-size: 1rem;
}

.movie-info p {
  margin: 0;
  color: #666;
  font-size: 0.9rem;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 20px;
  margin-top: 30px;
}

.page-button {
  padding: 8px 16px;
  background-color: #42b983;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.page-button:disabled {
  background-color: #ccc;
  cursor: not-allowed;
}

.page-info {
  font-weight: bold;
}
</style>