<template>
  <DashboardLayout>
    <div class="home-container">
      <!-- Loading State -->
      <div v-if="isLoading" class="loading-overlay">
        <div class="loading-content">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div v-else class="home-content">
        <!-- Header Section -->
        <div class="header-section">
          <div class="header-content">
            <h1 class="page-title">Beranda</h1>
            <div class="bert-points-logo">
              <img src="@/assets/berts-logo-header.png" alt="Bert Points" class="logo" />
            </div>
          </div>
        </div>

        <!-- Welcome Banner -->
        <div class="welcome-banner">
          <div class="welcome-content">
            <div class="welcome-text">
              <h2>Selamat untuk para Pointers of the Month!</h2>
            </div>
            <button class="detail-button" @click="viewDetails">
              Lihat Disini
            </button>
          </div>
        </div>

        <!-- Banner Carousel Section -->
        <div class="banner-section">
          <div class="banner-carousel">
            <carousel 
              :perPage="1" 
              :autoplay="true" 
              :loop="true" 
              :adjustableHeight="false"
              :navigationEnabled="true"
              :paginationEnabled="true"
              :paginationActiveColor="'#ffc107'"
              :paginationColor="'#e9ecef'"
              class="custom-carousel"
            >
              <slide v-for="(item, index) in bannerItems" :key="index" class="banner-slide">
                <a :href="item.link" class="banner-link">
                  <img :src="item.image" :alt="item.title" class="banner-image" />
                </a>
              </slide>
            </carousel>
          </div>
        </div>

        <!-- Campaign Section -->
        <div class="campaign-section">
          <div class="section-header">
            <h3 class="section-title">Campaign Bulan Ini</h3>
            <router-link to="/user/campaign" class="view-all-link">
              Lihat Lainnya <i class="mdi mdi-arrow-right"></i>
            </router-link>
          </div>

          <div class="campaign-list">
            <div v-for="(campaign, index) in campaigns" :key="index" class="campaign-item">
              <div class="campaign-image">
                <img :src="campaign.image || '/assets/images/placeholder.png'" :alt="campaign.title" />
              </div>
              <div class="campaign-info">
                <div class="campaign-category">{{ campaign.category }}</div>
                <h4 class="campaign-title">{{ campaign.title }}</h4>
                <div class="campaign-meta">
                  <span class="campaign-date">{{ formatDate(campaign.date) }}</span>
                  <span class="campaign-participants">{{ campaign.participants }} Influencers</span>
                </div>
              </div>
              <div class="campaign-points">
                <div class="points-badge">
                  {{ campaign.points }}<br>
                  <small>Points</small>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Sponsor Section -->
        <div class="sponsor-section">
          <div class="sponsor-content">
            <h3 class="sponsor-title">Sponsor Hadiah Bulan Ini</h3>
            <div class="sponsor-logos">
              <div class="sponsor-logo">
                <img src="/assets/images/sponsor-1.png" alt="Sponsor 1" />
              </div>
              <div class="sponsor-logo">
                <img src="/assets/images/sponsor-2.png" alt="Sponsor 2" />
              </div>
              <div class="sponsor-logo">
                <img src="/assets/images/sponsor-3.png" alt="Sponsor 3" />
              </div>
              <div class="sponsor-logo">
                <img src="/assets/images/sponsor-4.png" alt="Sponsor 4" />
              </div>
              <div class="sponsor-logo">
                <img src="/assets/images/sponsor-5.png" alt="Sponsor 5" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </DashboardLayout>
</template>

<script>
import AppDashboardLayout from '@/components/ui/DashboardLayout.vue';
import { Carousel, Slide } from 'vue-carousel';

export default {
  name: "HomeUser",
  components: {
    DashboardLayout: AppDashboardLayout,
    Carousel,
    Slide
  },
  data() {
    return {
      isLoading: false,
      detailUser: {},
      points: {},
      bannerItems: [],
      campaigns: [],
      errors: []
    };
  },
  methods: {
    fetchUserData() {
      const userDatas = this.$getUserInfo();
      this.detailUser = userDatas.sub;
    },

    getPoint() {
      const userDatas = this.$getUserInfo();
      var user_id = userDatas.sub.user_id;
      const baseURI = this.$settings.endPoint + "pengguna/detail/" + user_id;
      this.isLoading = true;
      
      return this.$http
        .get(baseURI, { timeout: 10000 })
        .then((response) => {
          this.isLoading = false;
          this.points = response.data.datas;
        })
        .catch(error => {
          this.isLoading = false;
          this.handleError(error);
        });
    },

    loadBanners() {
      const baseURI = this.$settings.endPoint + "get-banner";
      
      return this.$http
        .get(baseURI + `?limit=10&page=1&sort_field=&sort_type=&title=&link=&priority=`, {
          timeout: 10000,
          headers: {
            'AppToken': this.$settings.jwtSecret,
          }
        })
        .then((response) => {
          this.bannerItems = response.data.datas;
        })
        .catch(error => {
          this.handleError(error);
        });
    },

    loadCampaigns() {
      // Mock data for campaigns - replace with actual API call
      this.campaigns = [
        {
          id: 1,
          title: "Nama Campaign 1",
          category: "Lifestyle",
          date: "2024-07-10",
          participants: 20,
          points: 200,
          image: "/assets/images/campaign-1.png"
        },
        {
          id: 2,
          title: "Nama Campaign 2",
          category: "Mom & Baby",
          date: "2024-07-10",
          participants: 20,
          points: 200,
          image: "/assets/images/campaign-2.png"
        }
      ];
    },

    viewDetails() {
      // Handle view details action
      this.$router.push('/user/reward');
    },

    formatDate(dateString) {
      const options = { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
      };
      return new Date(dateString).toLocaleDateString('id-ID', options);
    },

    handleError(error) {
      if (error.code == "ECONNABORTED") {
        this.error("Periksa koneksi internet Anda");
      } else if (error.response) {
        if (error.response.status === 422) {
          this.errors = error.response.data.errors;
          this.resultError(error.response.data.errors);
        } else if (error.response.status === 500) {
          this.$router.push('/server-error');
        } else if (error.response.status === 401) {
          this.$router.push("/authorized-error");
        } else {
          this.$router.push('/page-not-found');
        }
      }
    },

    resultError(data) {
      var count = Object.keys(data).length;
      for (var x = 0; x < count; x++) {
        var nameOb = Object.keys(data)[x];
        var objectData = data[nameOb];
        for (var y = 0; y < objectData.length; y++) {
          this.error(objectData[y]);
        }
      }
    },

    success(message) {
      const Toast = this.$swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
          toast.addEventListener("mouseenter", this.$swal.stopTimer);
          toast.addEventListener("mouseleave", this.$swal.resumeTimer);
        },
      });
      Toast.fire({
        icon: "success",
        title: message,
      });
    },

    error(message) {
      const Toast = this.$swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
          toast.addEventListener("mouseenter", this.$swal.stopTimer);
          toast.addEventListener("mouseleave", this.$swal.resumeTimer);
        },
      });
      Toast.fire({
        icon: "error",
        title: message,
      });
    }
  },

  async mounted() {
    this.isLoading = true;
    
    try {
      this.fetchUserData();
      await Promise.all([
        this.getPoint(),
        this.loadBanners(),
        this.loadCampaigns()
      ]);
    } catch (error) {
      console.error('Error loading data:', error);
    } finally {
      this.isLoading = false;
    }
  }
};
</script>

<style scoped>
.home-container {
  min-height: 100vh;
  background: #f8f9fa;
}

.loading-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(255, 255, 255, 0.9);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
}

.loading-content {
  text-align: center;
}

.home-content {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0;
}

/* Header Section */
.header-section {
  background: #ffc107;
  padding: 2rem;
  border-radius: 0 0 20px 20px;
  margin-bottom: 2rem;
  position: relative;
}

.header-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.page-title {
  font-size: 2rem;
  font-weight: 700;
  color: white;
  margin: 0;
}

.bert-points-logo .logo {
  height: 50px;
  width: auto;
}

/* Welcome Banner */
.welcome-banner {
  background: white;
  border-radius: 15px;
  padding: 1.5rem;
  margin-bottom: 2rem;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.welcome-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 1rem;
}

.welcome-text h2 {
  font-size: 1.2rem;
  font-weight: 600;
  color: #2c3e50;
  margin: 0;
}

.detail-button {
  background: #ffc107;
  color: white;
  border: none;
  padding: 0.75rem 1.5rem;
  border-radius: 25px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  white-space: nowrap;
}

.detail-button:hover {
  background: #e0a800;
  transform: translateY(-2px);
}

/* Banner Carousel */
.banner-section {
  margin-bottom: 2rem;
}

.banner-carousel {
  background: white;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.banner-slide {
  position: relative;
}

.banner-link {
  display: block;
  width: 100%;
}

.banner-image {
  width: 100%;
  height: 250px;
  object-fit: cover;
}

/* Custom Carousel Styling */
.custom-carousel >>> .VueCarousel-pagination {
  position: absolute;
  bottom: 15px;
  left: 50%;
  transform: translateX(-50%);
}

.custom-carousel >>> .VueCarousel-dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  margin: 0 4px;
  background: rgba(255, 255, 255, 0.5);
  border: none;
  outline: none;
  cursor: pointer;
  transition: all 0.3s ease;
}

.custom-carousel >>> .VueCarousel-dot--active {
  background: #ffc107;
  transform: scale(1.2);
}

.custom-carousel >>> .VueCarousel-navigation-button {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(0, 0, 0, 0.5);
  color: white;
  border: none;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  cursor: pointer;
  transition: all 0.3s ease;
  z-index: 2;
}

.custom-carousel >>> .VueCarousel-navigation-prev {
  left: 15px;
}

.custom-carousel >>> .VueCarousel-navigation-next {
  right: 15px;
}

.custom-carousel >>> .VueCarousel-navigation-button:hover {
  background: rgba(0, 0, 0, 0.7);
}

/* Campaign Section */
.campaign-section {
  background: white;
  border-radius: 15px;
  padding: 2rem;
  margin-bottom: 2rem;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}

.section-title {
  font-size: 1.5rem;
  font-weight: 700;
  color: #2c3e50;
  margin: 0;
}

.view-all-link {
  color: #ffc107;
  text-decoration: none;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  transition: color 0.3s ease;
}

.view-all-link:hover {
  color: #e0a800;
}

.campaign-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.campaign-item {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1rem;
  border: 1px solid #e9ecef;
  border-radius: 12px;
  transition: all 0.3s ease;
}

.campaign-item:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  transform: translateY(-2px);
}

.campaign-image {
  width: 80px;
  height: 80px;
  border-radius: 8px;
  overflow: hidden;
  flex-shrink: 0;
}

.campaign-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  background: #f8f9fa;
}

.campaign-info {
  flex: 1;
}

.campaign-category {
  font-size: 0.8rem;
  color: #6c757d;
  margin-bottom: 0.25rem;
}

.campaign-title {
  font-size: 1.1rem;
  font-weight: 600;
  color: #2c3e50;
  margin: 0 0 0.5rem 0;
}

.campaign-meta {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.campaign-date,
.campaign-participants {
  font-size: 0.85rem;
  color: #6c757d;
}

.campaign-points {
  flex-shrink: 0;
}

.points-badge {
  background: #007bff;
  color: white;
  padding: 0.75rem 1rem;
  border-radius: 8px;
  text-align: center;
  font-weight: 600;
  font-size: 1rem;
  line-height: 1.2;
}

.points-badge small {
  font-size: 0.8rem;
  font-weight: 400;
}

/* Sponsor Section */
.sponsor-section {
  background: linear-gradient(135deg, #007bff, #0056b3);
  border-radius: 15px;
  padding: 2rem;
  text-align: center;
  color: white;
  margin-bottom: 2rem;
}

.sponsor-title {
  font-size: 1.5rem;
  font-weight: 700;
  margin: 0 0 2rem 0;
}

.sponsor-logos {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 2rem;
  flex-wrap: wrap;
}

.sponsor-logo {
  height: 40px;
  opacity: 0.8;
  transition: opacity 0.3s ease;
}

.sponsor-logo:hover {
  opacity: 1;
}

.sponsor-logo img {
  height: 100%;
  width: auto;
  filter: brightness(0) invert(1);
}

/* Responsive Design */
@media (max-width: 768px) {
  .header-section {
    padding: 1.5rem 1rem;
  }
  
  .page-title {
    font-size: 1.5rem;
  }
  
  .bert-points-logo .logo {
    height: 40px;
  }
  
  .welcome-content {
    flex-direction: column;
    text-align: center;
    gap: 1rem;
  }
  
  .welcome-text h2 {
    font-size: 1rem;
  }
  
  .banner-image {
    height: 200px;
  }
  
  .campaign-section {
    padding: 1.5rem 1rem;
  }
  
  .section-header {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
  }
  
  .campaign-item {
    flex-direction: column;
    text-align: center;
  }
  
  .campaign-image {
    width: 100%;
    height: 150px;
  }
  
  .campaign-meta {
    align-items: center;
  }
  
  .sponsor-logos {
    gap: 1rem;
  }
  
  .sponsor-logo {
    height: 30px;
  }
}

/* Animation */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.home-content > * {
  animation: fadeIn 0.6s ease-out;
}
</style>