<template>
  <div class="add-cities-view">
    <h1>İl ve İlçe Kayıt Sistemi</h1>
    <div class="progress-container">
      <h2>İşlem Durumu</h2>
      <div v-if="loading" class="loading">İşlem devam ediyor...</div>
      <div v-else>
        <button @click="startProcessing" :disabled="processingStarted">
          Kayıt İşlemini Başlat
        </button>
      </div>

      <div class="progress-section">
        <h3>İller</h3>
        <div>
          Toplam: {{ provinces.length }}, Kaydedilen:
          {{ savedProvinces.length }}
        </div>
        <ul>
          <li v-for="province in savedProvinces" :key="province.id">
            {{ province.province_name }} (ID: {{ province.id }})
          </li>
        </ul>
      </div>

      <div class="progress-section">
        <h3>İlçeler</h3>
        <div>
          Toplam: {{ districts.length }}, Kaydedilen:
          {{ savedDistricts.length }}
        </div>
        <ul>
          <li v-for="district in savedDistricts" :key="district.id">
            {{ district.district_name }} (İl: {{ district.province_name }})
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "AddCities",

  data() {
    return {
      provinces: [],
      districts: [],
      savedProvinces: [],
      savedDistricts: [],
      loading: false,
      processingStarted: false,
    };
  },
  async created() {
    // JSON dosyalarını yükle
    await this.loadJsonData();
  },
  methods: {
    async loadJsonData() {
      try {
        const [provincesRes, districtsRes] = await Promise.all([
          fetch("/provinces.json"),
          fetch("/districts.json"),
        ]);

        this.provinces = await provincesRes.json();
        this.districts = await districtsRes.json();
      } catch (error) {
        console.error("JSON dosyaları yüklenirken hata oluştu:", error);
      }
    },
    async startProcessing() {
      this.processingStarted = true;
      this.loading = true;

      try {
        // Önce illeri kaydet
        for (const province of this.provinces) {
          const response = await this.saveProvince(province);
          if (response.success) {
            this.savedProvinces.push(province);
          }
        }

        // Sonra ilçeleri kaydet
        for (const district of this.districts) {
          const response = await this.saveDistrict(district);
          if (response.success) {
            this.savedDistricts.push(district);
          }
        }

        alert("Kayıt işlemi başarılı!");
      } catch (error) {
        console.error("Kayıt işlemi sırasında hata oluştu:", error);
        alert("Kayıt işlemi sırasında bir hata oluştu: " + error.message);
      } finally {
        this.loading = false;
      }
    },
    async saveProvince(province) {
      const baseUrl = "http://localhost/including-city-and-district-with-json/";
      try {
        const response = await fetch(`${baseUrl}/api/save_province.php`, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(province),
        });

        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }

        return await response.json();
      } catch (error) {
        console.error("İl kaydedilirken hata:", error);
        return { success: false, message: error.message };
      }
    },
    async saveDistrict(district) {
      const baseUrl = "http://localhost/including-city-and-district-with-json/";
      try {
        const response = await fetch(`${baseUrl}/api/save_district.php`, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(district),
        });

        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }

        return await response.json();
      } catch (error) {
        console.error("İlçe kaydedilirken hata:", error);
        return { success: false, message: error.message };
      }
    },
  },
  mounted() {
    document.title = "İl İlçe Ekle";
  },
};
</script>

<style scoped>
#app {
  font-family: Avenir, Helvetica, Arial, sans-serif;
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
}

.progress-container {
  margin-top: 30px;
  border: 1px solid #ddd;
  padding: 20px;
  border-radius: 5px;
}

.progress-section {
  margin-top: 20px;
  padding: 15px;
  background-color: #f5f5f5;
  border-radius: 5px;
}

.loading {
  color: #42b983;
  font-weight: bold;
}

button {
  background-color: #42b983;
  color: white;
  border: none;
  padding: 10px 15px;
  border-radius: 5px;
  cursor: pointer;
  font-size: 16px;
}

button:disabled {
  background-color: #cccccc;
  cursor: not-allowed;
}

ul {
  list-style-type: none;
  padding: 0;
  max-height: 200px;
  overflow-y: auto;
  border: 1px solid #eee;
  padding: 10px;
  margin-top: 10px;
}

li {
  padding: 5px 0;
  border-bottom: 1px solid #eee;
}

li:last-child {
  border-bottom: none;
}
</style>