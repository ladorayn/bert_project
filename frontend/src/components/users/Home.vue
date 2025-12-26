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
      
      <div class="background-layer">
        
        <div class="content-bg"></div>
        
        <div class="header-bg">
          <img 
            src="@/assets/layout-header-bg.png" 
            alt="" 
            class="header-wave-img" 
          />
        </div>
      </div>

      <div class="content-layer">
        
        <div class="header-content">
          <div class="top-bar">
            <h1 class="page-title">Beranda</h1>
            <div class="bert-points-logo">
              <img src="@/assets/berts-logo-header.png" alt="Bert Points" class="logo" />
            </div>
          </div>
        </div>

        <div class="notification-card-wrapper">
          <div class="notification-card">
            <span class="notification-text">Selamat untuk para Pointers of the Month!</span>
            <button class="notification-btn" @click="viewDetails">
              Lihat Disini
            </button>
          </div>
        </div>

        <div class="carousel-section">
          <div class="banner-carousel-wrapper">
            <carousel 
              :perPage="1" 
              :autoplay="true" 
              :loop="true" 
              :paginationEnabled="true"
              class="custom-carousel"
            >
              <slide v-if="bannerItems.length === 0">
                 <div class="placeholder-slide"><i class="mdi mdi-image-area"></i></div>
              </slide>
              <slide v-for="(item, index) in bannerItems" :key="index">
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
                <div class="campaign-info-row">
                   <div class="campaign-img-wrapper">
                      <img :src="campaign.image || '/assets/images/placeholder.png'" />
                   </div>
                   <div class="campaign-details">
                      <h4>{{ campaign.title }}</h4>
                      <small>{{ campaign.category }}</small>
                   </div>
                   <div class="campaign-points">
                      <span class="badge">{{ campaign.points }} Points</span>
                   </div>
                </div>
             </div>
          </div>
        </div>

        <section class="sponsors-section">
          <div class="section-container">
            <div class="section-header">
              <h2 class="section-title">Sponsor Hadiah Bert Points</h2>
            </div>
            
            <div class="sponsors-grid">
              <img src="@/assets/isntree.svg"/>
              <img src="@/assets/laneige.svg"/>
              <img src="@/assets/aestura.svg"/>
              <img src="@/assets/isntree.svg"/>
              <img src="@/assets/laneige.svg"/>
              <img src="@/assets/aestura.svg"/>
            </div>
          </div>
        </section>

        <footer class="auth-footer">
          <div class="footer-content">
            <p>&copy; Copyright 2025 Bert Solution All rights reserved.</p>
          </div>
        </footer>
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

/* ========================================= */
/* 1. PARENT CONTAINER (The Stack)           */
/* ========================================= */
.home-container {
  position: relative; /* Allows children to be absolute */
  min-height: 100vh;
  width: 100%;
  overflow-x: hidden;
}

/* ========================================= */
/* 2. BACKGROUND LAYER (The "Canvas")        */
/* ========================================= */
.background-layer {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 0; /* Sits at the back */
  pointer-events: none; /* Important: clicks pass through to content */
}

.content-bg {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: #f5f5f5; /* The Grey Body Color */
  z-index: 1;
}

.header-bg {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 320px; /* Adjust height of orange area */
  z-index: 2; /* Sits on top of the gray bg */
}

.header-wave-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: bottom;
}

/* ========================================= */
/* 3. CONTENT LAYER (The Logic)              */
/* ========================================= */
.content-layer {
  position: relative; /* Sits naturally in flow */
  z-index: 10; /* Sits ON TOP of background-layer */
  display: flex;
  flex-direction: column;
}

/* --- Content Items --- */
.header-content {
  padding: 32px 72px 32px 32px;
}

.top-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.page-title {
  color: white; /* Matches orange bg */
  font-weight: 700;
  margin: 0;
}

.bert-points-logo .logo {
  height: 45px;
  background: white;
  padding: 5px;
  border-radius: 8px;
}

.notification-card-wrapper {
  padding: 0px 72px 32px 32px;
}

.notification-card {
  background: white;
  border-radius: 12px;
  padding: 1rem 1.5rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 4px 6px rgba(0,0,0,0.05);
}

.carousel-section, 
.campaign-section {
  background: white;
  border-radius: 16px;
  padding: 1.5rem;
  margin-bottom: 2rem;
  box-shadow: 0 2px 4px rgba(0,0,0,0.02);
  margin-left: 32px;
  margin-right: 72px;
}

.sponsor-section {
  background: #4A90E2;
  border-radius: 16px;
  padding: 2rem;
  color: white;
  text-align: center;
  margin-bottom: 2rem;
}

.footer-copyright {
  text-align: center;
  color: #888;
  font-size: 0.8rem;
  padding-bottom: 1rem;
}

/* Helper styles for buttons/badges... */
.notification-btn {
  background: #F2A93B;
  color: white;
  border: none;
  padding: 0.6rem 1.5rem;
  border-radius: 20px;
  font-weight: 600;
}

  /* Footer */
.auth-footer {
  background: #2c3e50;
  color: white;
  padding: 1rem 0;
  text-align: center;
  margin-top: auto;
}

.footer-content p {
  margin: 0;
  font-size: 0.9rem;
}

/* Sponsors Section */
.sponsors-section {
  padding: var(--space-16) 0;
  background: var(--blue-medium);
  color: white;
}

.sponsors-section .section-title {
  color: white;
  text-align: center;
  margin-bottom: var(--space-8);
}

.sponsors-grid {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: var(--space-8);
  flex-wrap: wrap;
}

.sponsor-logo {
  background: white;
  padding: var(--space-4);
  border-radius: var(--radius-lg);
  display: flex;
  align-items: center;
  justify-content: center;
  width: 120px;
  height: 60px;
}

.sponsor-logo img {
  max-width: 100%;
  max-height: 100%;
  object-fit: contain;
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
  .notification-card {
    flex-direction: column;
    gap: 1rem;
    text-align: center;
  }
}
</style>