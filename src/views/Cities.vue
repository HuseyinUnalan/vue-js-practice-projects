<template>
  <div class="city-district-container">
    <h2>İl ve İlçe Listeleme Sistemi</h2>

    <div class="selection-section">
      <div class="form-group">
        <label for="province-select">İl Seçin:</label>
        <select
          id="province-select"
          v-model="selectedProvince"
          @change="fetchDistricts"
          class="form-control"
        >
          <option value="">-- İl Seçin --</option>
          <option
            v-for="province in provinces"
            :value="province.id"
            :key="province.id"
          >
            {{ province.province_name }}
          </option>
        </select>
      </div>

      <div v-if="loading" class="loading-spinner">
        <div class="spinner"></div>
        <span>Yükleniyor...</span>
      </div>
    </div>

    <div v-if="districts.length > 0" class="district-list-section">
      <h3>{{ selectedProvinceName }} İlçeleri</h3>
      <div class="district-count">
        Toplam {{ districts.length }} ilçe bulundu
      </div>

      <div class="district-grid">
        <div
          v-for="district in districts"
          :key="district.id"
          class="district-card"
        >
          <div class="district-id">{{ district.id }}</div>
          <div class="district-name">{{ district.district_name }}</div>
        </div>
      </div>
    </div>

    <div v-else-if="selectedProvince && !loading" class="no-districts">
      Bu ile ait ilçe bulunamadı.
    </div>
  </div>
</template>

<script>
export default {
  name: "CitiesView",
  data() {
    return {
      provinces: [],
      districts: [],
      selectedProvince: "",
      selectedProvinceName: "",
      loading: false,
    };
  },
  async created() {
    await this.fetchProvinces();
  },
  methods: {
    async fetchProvinces() {
      const baseUrl = "http://localhost/vue-js-practice-projects/";
      try {
        const response = await fetch(`${baseUrl}/api/get_provinces.php`);
        this.provinces = await response.json();
      } catch (error) {
        console.error("İller yüklenirken hata:", error);
      }
    },
    async fetchDistricts() {
      if (!this.selectedProvince) {
        this.districts = [];
        return;
      }

      this.loading = true;
      this.districts = [];

      try {
        // Seçilen ilin adını bul
        const province = this.provinces.find(
          (p) => p.id == this.selectedProvince
        );
        this.selectedProvinceName = province ? province.province_name : "";
        const baseUrl = "http://localhost/vue-js-practice-projects/";
        const response = await fetch(
          `${baseUrl}/api/get_districts.php?province_id=${this.selectedProvince}`
        );

        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }

        this.districts = await response.json();
      } catch (error) {
        console.error("İlçeler yüklenirken hata:", error);
      } finally {
        this.loading = false;
      }
    },
  },
  mounted() {
    document.title = "İl İlçe Seç";
  },
};
</script>

<style scoped>
.city-district-container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 20px;
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

h2 {
  color: #2c3e50;
  text-align: center;
  margin-bottom: 30px;
}

.selection-section {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 8px;
  margin-bottom: 30px;
}

.form-group {
  margin-bottom: 15px;
}

label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #495057;
}

.form-control {
  width: 100%;
  padding: 10px 15px;
  font-size: 16px;
  border: 1px solid #ced4da;
  border-radius: 4px;
  transition: border-color 0.15s;
}

.form-control:focus {
  border-color: #80bdff;
  outline: 0;
  box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.loading-spinner {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 15px;
}

.spinner {
  border: 4px solid rgba(0, 0, 0, 0.1);
  border-radius: 50%;
  border-top: 4px solid #3498db;
  width: 30px;
  height: 30px;
  animation: spin 1s linear infinite;
  margin-right: 10px;
}

@keyframes spin {
  0% {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(360deg);
  }
}

.district-list-section {
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  padding: 20px;
}

h3 {
  color: #2c3e50;
  margin-top: 0;
}

.district-count {
  color: #6c757d;
  margin-bottom: 15px;
  font-size: 14px;
}

.district-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 15px;
}

.district-card {
  background: #f8f9fa;
  border: 1px solid #dee2e6;
  border-radius: 6px;
  padding: 15px;
  transition: transform 0.2s, box-shadow 0.2s;
}

.district-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.district-id {
  font-size: 12px;
  color: #6c757d;
  margin-bottom: 5px;
}

.district-name {
  font-weight: 600;
  color: #495057;
}

.no-districts {
  text-align: center;
  padding: 30px;
  background: #f8f9fa;
  border-radius: 8px;
  color: #6c757d;
}
</style>