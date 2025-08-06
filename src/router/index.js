import { createRouter, createWebHistory } from "vue-router";
import CitiesView from "../views/Cities.vue";
import AddCities from "../views/AddCities.vue";
import HomeView from "../views/HomeView.vue";
import MovieSearch from "../views/MovieSearch.vue";
import MovieDetail from "../views/MovieDetail.vue";

const routes = [
  {
    path: "/",
    name: "home",
    component: HomeView,
  },
  {
    path: "/cities",
    name: "cities",
    component: CitiesView,
  },
  {
    path: "/add/cities",
    name: "Addcities",
    component: AddCities,
  },
  {
    path: "/movies",
    name: "MovieSearch",
    component: MovieSearch,
  },
  {
  path: "/movies/:id/:slug?",
  name: "MovieDetail",
  component: MovieDetail,
}
,
  
  // Diğer route'ları buraya ekleyebilirsiniz
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.afterEach((to) => {
  if (to.name === "MovieDetail" && to.params.id) {
    // API'den veya store'dan film bilgisini çekip title'ı ayarlayabilirsiniz
    document.title = `${to.params.id} - Film Detayı`; // Örnek
  } else {
    document.title = to.meta.title || "Varsayılan Başlık";
  }
});

export default router;
