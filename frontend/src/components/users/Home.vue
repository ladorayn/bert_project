<template>
  <DashboardLayout>

    <div v-if="isLoading" class="loading-overlay">
      <div class="loading-content">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>
    </div>
    <div v-else class="home-container">
      <!-- Loading State -->
      <div class="home-content">
        
        <div class="header-stack">
          <img 
            src="@/assets/layout-header-bg.png" 
            alt="Background" 
            class="header-bg" 
          />

          <div class="header-content-layer">
            
            <div class="top-bar">
              <div class="user-greeting">
                <h1 class="page-title">Beranda</h1>
                </div>
              <div class="bert-points-logo">
                <img src="@/assets/berts-logo-header.png" alt="Bert Points" class="logo" />
              </div>
            </div>

            <div class="notification-card">
              <span class="notification-text">Selamat untuk para Pointers of the Month!</span>
              <button class="notification-btn" @click="viewDetails">
                Lihat Disini
              </button>
            </div>

          </div>
        </div>
        <div class="content-body">
          <div class="banner-section">
            <div class="banner-carousel-wrapper">
              <carousel 
                :perPage="1" 
                :autoplay="true" 
                :loop="true" 
                :adjustableHeight="false"
                :navigationEnabled="false"
                :paginationEnabled="true"
                class="custom-carousel"
              >
                <slide v-if="bannerItems.length === 0">
                   <div class="placeholder-slide">
                      <i class="mdi mdi-image-area"></i>
                   </div>
                </slide>

                <slide v-for="(item, index) in bannerItems" :key="index" class="banner-slide">
                  <a :href="item.link" class="banner-link">
                    <img :src="item.image" :alt="item.title" class="banner-image" />
                  </a>
                </slide>
              </carousel>
            </div>
          </div>

          <div class="campaign-section">
            <div class="section-header">
              <h3 class="section-title">Campaign Bulan Ini</h3>
              <router-link to="/user/campaign" class="view-all-link">
                Lihat Lainnya <i class="mdi mdi-arrow-right"></i>
              </router-link>
            </div>

            <div class="campaign-list">
              <div v-for="(campaign, index) in campaigns" :key="index" class="campaign-item">
                <div class="campaign-left">
                  <div class="campaign-image">
                    <img :src="campaign.image || '/assets/images/placeholder.png'" :alt="campaign.title" />
                  </div>
                  <div class="campaign-info">
                    <div class="campaign-category">{{ campaign.category }}</div>
                    <h4 class="campaign-title">{{ campaign.title }}</h4>
                    <div class="campaign-meta">
                      <span class="meta-text">Waktu Registrasi: {{ formatDate(campaign.date) }}</span>
                      <span class="meta-text">Dibutuhkan: {{ campaign.participants }} Influencers</span>
                    </div>
                  </div>
                </div>
                
                <div class="campaign-right">
                  <div class="points-badge">
                    <span class="point-value">{{ campaign.points }}</span>
                    <span class="point-label">Points</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="sponsor-section">
            <div class="sponsor-content">
              <h3 class="sponsor-title">Sponsor Hadiah Bulan Ini</h3>
              <div class="sponsor-logos">
                <div class="sponsor-logo">
                  <span style="color:white; font-size: 1.2rem;">LANEIGE</span>
                </div>
                <div class="sponsor-logo">
                  <span style="color:white; font-size: 1.2rem;">AESTURA</span>
                </div>
                <div class="sponsor-logo">
                  <span style="color:white; font-size: 1.2rem;">Isntree</span>
                </div>
              </div>
            </div>
          </div>

          <div class="footer-copyright">
            © Copyright 2025 Bert Solution All rights reserved.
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
/* General Layout */
.home-container {
  min-height: 100vh;
  background: #f5f5f5; /* Light grey background for the whole page */
}

.home-content {
  width: 100%;
  max-width: 100%; /* Header takes full width */
  margin: 0;
  padding: 0;
}

.content-body {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1rem;
  margin-top: 1rem; /* Space between header and body */
}

/* === HEADER STACK STYLES === */
.header-stack {
  position: relative;
  width: 100%;
  min-height: 280px; /* Adjust based on your SVG height */
  overflow: visible; /* Allows content to flow properly */
}

/* Layer 1: Background Image */
.header-bg {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: bottom; /* Ensures the wave stays at bottom */
  z-index: 0;
}

/* Layer 2: Content */
.header-content-layer {
  position: relative;
  z-index: 10; /* Sits on top of bg */
  max-width: 1200px;
  margin: 0 auto;
  padding: 2rem 1rem 4rem 1rem; /* Extra bottom padding for the wave area */
}

.top-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
}

.page-title {
  font-size: 2.2rem;
  font-weight: 700;
  color: white; /* White text on Orange background */
  margin: 0;
}

.bert-points-logo .logo {
  height: 45px;
  background: white; /* Optional: if logo needs white bg box */
  padding: 5px;
  border-radius: 8px;
}

/* Notification Card inside Header */
.notification-card {
  background: white;
  border-radius: 12px;
  padding: 1rem 1.5rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 4px 6px rgba(0,0,0,0.05);
}

.notification-text {
  font-weight: 600;
  color: #333;
  font-size: 1rem;
}

.notification-btn {
  background: #F2A93B; /* Match the orange from Figma */
  color: white;
  border: none;
  padding: 0.6rem 1.5rem;
  border-radius: 20px;
  font-weight: 600;
  font-size: 0.9rem;
  cursor: pointer;
  transition: opacity 0.2s;
}

.notification-btn:hover {
  opacity: 0.9;
}

/* === CAROUSEL SECTION === */
.banner-section {
  background: white;
  border-radius: 16px;
  padding: 2rem; /* Large padding to create the white frame */
  margin-bottom: 1.5rem;
  box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}

.banner-carousel-wrapper {
  border-radius: 12px;
  overflow: hidden;
  background: #e0e0e0; /* Grey placeholder bg */
}

.placeholder-slide {
  height: 250px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #d1d5db;
  color: white;
  font-size: 4rem;
}

.banner-image {
  width: 100%;
  height: 250px;
  object-fit: cover;
}

/* === CAMPAIGN SECTION === */
.campaign-section {
  background: white;
  border-radius: 16px;
  padding: 1.5rem;
  margin-bottom: 2rem;
  border: 1px solid #eee;
}

.section-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}

.section-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: #1a1a1a;
  margin: 0;
}

.view-all-link {
  color: #F2A93B;
  text-decoration: none;
  font-weight: 600;
  font-size: 0.9rem;
}

/* Campaign List */
.campaign-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.campaign-item {
  display: flex;
  justify-content: space-between; /* Space betwen info and points */
  align-items: center;
  padding: 1rem;
  background: #fff;
  border: 1px solid #eee;
  border-radius: 12px;
}

.campaign-left {
  display: flex;
  gap: 1rem;
  align-items: center;
}

.campaign-image {
  width: 80px;
  height: 80px;
  border-radius: 8px;
  background: #e0e0e0;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

.campaign-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.campaign-category {
  font-size: 0.75rem;
  color: #888;
  margin-bottom: 4px;
}

.campaign-title {
  font-size: 1rem;
  font-weight: 700;
  color: #333;
  margin: 0 0 6px 0;
}

.campaign-meta {
  display: flex;
  flex-direction: column;
  gap: 2px;
}

.meta-text {
  font-size: 0.75rem;
  color: #888;
}

.points-badge {
  background: #4A90E2; /* Blue badge */
  color: white;
  width: 70px;
  height: 60px;
  border-radius: 10px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.point-value {
  font-weight: 700;
  font-size: 1.1rem;
  line-height: 1;
}

.point-label {
  font-size: 0.7rem;
  font-weight: 400;
}

/* === SPONSOR SECTION === */
.sponsor-section {
  background: #4A90E2; /* Solid Blue */
  padding: 3rem 1rem;
  text-align: center;
  color: white;
}

.sponsor-title {
  font-weight: 700;
  margin-bottom: 2rem;
  font-size: 1.4rem;
}

.sponsor-logos {
  display: flex;
  justify-content: center;
  gap: 3rem;
  flex-wrap: wrap;
}

.footer-copyright {
  background: #333;
  color: #888;
  text-align: center;
  padding: 1rem;
  font-size: 0.8rem;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .notification-card {
    flex-direction: column;
    gap: 1rem;
    text-align: center;
  }
  
  .campaign-item {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
  }
  
  .campaign-right {
    width: 100%;
    display: flex;
    justify-content: flex-end;
  }
}
</style>