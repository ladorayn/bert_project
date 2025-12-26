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
          <img src="@/assets/layout-header-bg.png" alt="" class="header-wave-img" />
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
              :paginationPadding="5"
              :paginationSize="8"
              paginationActiveColor="#F2994A"
              paginationColor="#D1D5DB"
              class="custom-carousel"
            >
              <slide v-if="bannerItems.length === 0">
                 <div class="placeholder-slide">
                    <i class="mdi mdi-image-area" style="font-size: 4rem; color: #ccc;"></i>
                 </div>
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
                <div class="campaign-image-box">
                   <img :src="campaign.image || require('@/assets/berts-logo-header.png')" />
                </div>
                
                <div class="campaign-details">
                   <div class="camp-category">{{ campaign.category }}</div>
                   <h4 class="camp-title">{{ campaign.title }}</h4>
                   <div class="camp-meta">
                      <div>Waktu Registrasi: {{ formatDate(campaign.date) }}</div>
                      <div>Dibutuhkan: {{ campaign.participants }} Influencers</div>
                   </div>
                </div>
                
                <div class="campaign-points">
                   <div class="points-box">
                      <span class="p-val">{{ campaign.points }}</span>
                      <span class="p-label">Points</span>
                   </div>
                </div>
             </div>
          </div>
        </div>

        <section class="sponsors-section">
          <div class="section-container">
            <div class="section-header-center">
              <h2 class="section-title-white">Sponsor Hadiah Bert Points</h2>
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
  components: { DashboardLayout: AppDashboardLayout, Carousel, Slide },
  data() {
    return {
      isLoading: false,
      bannerItems: [],
      campaigns: [] 
    };
  },
  methods: {
    fetchUserData() {}, // ... existing code
    getPoint() {}, // ... existing code
    loadBanners() {
      const baseURI = this.$settings.endPoint + "get-banner";
      this.isLoading = true;
      return this.$http
        .get(
          baseURI +
          `?limit=10&page=1&sort_field=&sort_type=&title=&link=&priority=`,
          {
            timeout: 10000,
            'headers': {
              'AppToken': this.$settings.jwtSecret,
            }
          }
        )
        .then((response) => {
          this.isLoading = false;
          this.bannerItems = response.data.datas;
        }).catch(error => {


          console.log('Error:', error);

          if (error.code == "ECONNABORTED") {
            this.error(this.$t("check_internet_connection_txt"));

          } else {

            if (error.response) {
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

          }
        });
    },
    loadCampaigns() {
      this.campaigns = [
        { id: 1, title: "Nama Campaign 1", category: "Lifestyle", date: "2024-07-10", participants: 20, points: 200, image: null },
        { id: 2, title: "Nama Campaign 1", category: "Mom & Baby", date: "2024-07-10", participants: 20, points: 200, image: null }
      ];
    },
    viewDetails() { this.$router.push('/user/reward'); },
    // eslint-disable-next-line
    formatDate(d) {
       return "10 Juli 2024"; 
    },
    // eslint-disable-next-line
    handleError(e) {},
  },
  mounted() {
    this.loadCampaigns();
    this.loadBanners();
  }
};
</script>

<style scoped>
/* ========================================= */
/* LAYOUT STRUCTURE (Do not change)          */
/* ========================================= */
.home-container {
  position: relative;
  min-height: 100vh;
  width: 100%;
  overflow-x: hidden;
}

/* ========================================= */
/* BACKGROUND LAYER (Desktop Default)        */
/* ========================================= */
.background-layer {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 0;
  pointer-events: none;
}

.content-bg {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: #f8f9fa;
  z-index: 1;
}

.header-bg {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 320px; /* Desktop Height */
  z-index: 2;
  transition: height 0.3s ease; /* Smooth transition when resizing */
}

.header-wave-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: bottom; /* Keeps the wave shape at the bottom edge */
}

.content-layer {
  position: relative; z-index: 10;
  display: flex; flex-direction: column;
}

/* ========================================= */
/* CONTENT STYLING (Desktop Defaults)        */
/* ========================================= */

.header-content { padding: 32px 0px 24px 0px; max-width: 1200px; margin: 0 auto; width: 100%; }
.notification-card-wrapper { padding: 0 0px 32px 0px; max-width: 1200px; margin: 0 auto; width: 100%; }

.top-bar { display: flex; justify-content: space-between; align-items: center; }
.page-title { color: white; font-weight: 700; margin: 0; font-size: 2rem; }
.bert-points-logo .logo { height: 40px; background: white; padding: 4px; border-radius: 8px; }

/* Notification Card */
.notification-card {
  background: white; border-radius: 12px; padding: 1rem 1.5rem;
  display: flex; justify-content: space-between; align-items: center;
  box-shadow: 0 4px 6px rgba(0,0,0,0.05);
}
.notification-text { font-weight: 600; color: #333; }
.notification-btn {
  background: #F2994A; color: white; border: none;
  padding: 0.6rem 1.5rem; border-radius: 20px; font-weight: 600; cursor: pointer;
  white-space: nowrap;
}

/* Carousel */
.carousel-section {
  margin-bottom: 2rem;
  max-width: 1200px; margin-left: auto; margin-right: auto; width: 100%;
}
.banner-carousel-wrapper {
  background: white; border-radius: 16px; overflow: hidden;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05); position: relative; padding: 24px;
}
.placeholder-slide, .banner-image {
  width: 100%; height: 300px; object-fit: fill; border-radius: 8px;
  background-color: #E5E7EB; display: flex; align-items: center; justify-content: center;
}
.custom-carousel >>> .VueCarousel-pagination {
  position: absolute; bottom: 35px; right: 35px; width: auto !important;
  background: rgba(243, 244, 246, 0.8); border-radius: 20px; padding: 0px 10px;
  text-align: center; display: flex; align-items: center; gap: 5px;
}
.custom-carousel >>> .VueCarousel-dot-container { margin: 0px !important; }
.custom-carousel >>> .VueCarousel-dot-container >>> button { margin: 0px !important; }
.custom-carousel >>> .VueCarousel-dot { margin: 0px !important; }

/* Campaign */
.campaign-section {
  padding: 24px 32px; margin: 0 auto 32px auto;
  background: white; border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  max-width: 1200px; width: calc(100% - 64px); /* 32px margin on each side */
}
.section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
.section-title { font-size: 1.25rem; font-weight: 700; color: #111827; margin: 0; }
.view-all-link { color: #F2994A; text-decoration: none; font-weight: 600; font-size: 0.95rem; display: flex; align-items: center; gap: 4px; }
.campaign-list { display: flex; flex-direction: column; gap: 16px; }

.campaign-item {
  display: flex; align-items: center; padding: 20px;
  border: 1px solid #EAECF0; border-radius: 12px; background: #fff;
  transition: box-shadow 0.2s;
}
.campaign-image-box {
  width: 100px; height: 100px; flex-shrink: 0; border-radius: 8px;
  background: #F3F4F6; overflow: hidden; margin-right: 20px;
}
.campaign-image-box img { width: 100%; height: 100%; object-fit: cover; }
.campaign-details { flex: 1; }
.camp-category { font-size: 0.85rem; color: #9CA3AF; margin-bottom: 4px; }
.camp-title { font-size: 1.1rem; font-weight: 700; color: #1F2937; margin: 0 0 8px 0; }
.camp-meta { font-size: 0.85rem; color: #6B7280; line-height: 1.4; }
.campaign-points { margin-left: 16px; }
.points-box {
  background-color: #4A90E2; color: white; padding: 10px 20px;
  border-radius: 8px; display: flex; flex-direction: column; align-items: center;
  justify-content: center; min-width: 90px; text-align: center;
}
.p-val { font-weight: 700; font-size: 1.1rem; line-height: 1.1; }
.p-label { font-size: 0.8rem; font-weight: 400; }

/* Sponsors */
.sponsors-section { background: #4A90E2; padding: 2.5rem 2rem; color: white; text-align: center; }
.section-title-white { color: white; font-weight: 700; margin-bottom: 2rem; font-size: 2rem; }
.sponsors-grid { display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap; }
.sponsor-logo { font-size: 1.2rem; font-weight: 600; opacity: 0.9; }

/* Footer */
.auth-footer { background: #2c3e50; color: white; padding: 1rem 0; text-align: center; margin-top: auto; }
.footer-content p { margin: 0; font-size: 0.9rem; }

/* ========================================= */
/* MOBILE RESPONSIVE STYLES (MATCHING FIGMA) */
/* ========================================= */
@media (max-width: 1024px) {

  .carousel-section {
    padding: 24px 32px;
  }
  .notification-card-wrapper { padding: 24px 32px; }
  .header-content { padding: 24px 32px; }
}


@media (max-width: 768px) {

  .header-bg {
    height: 300px;
  }

  .header-content { padding: 24px 20px 16px 20px; }
  .page-title { font-size: 1.75rem; }
  .bert-points-logo .logo { height: 32px; }

  .header-content { padding: 24px 20px 16px 20px; }
  .page-title { font-size: 1.75rem; }
  .bert-points-logo .logo { height: 32px; }

  .notification-card-wrapper { padding: 0 20px 24px 20px; }
  .notification-card {
    flex-direction: column; 
    align-items: flex-start;
    gap: 16px;
    padding: 16px;
  }
  .notification-text {
    font-size: 0.95rem;
    width: 100%;
  }
  .notification-btn {
    width: 100%;
    text-align: center;
  }

  .carousel-section {
    max-width: 350px;
    width: 92%; 
    margin: 0 auto 1.5rem auto;
  }
  
  .banner-carousel-wrapper {
    padding: 12px;
    border-radius: 12px;
  }
  .banner-image, .placeholder-slide {
    height: 180px;
  }
  .custom-carousel >>> .VueCarousel-pagination {
    bottom: 20px; 
    right: 20px; 
    padding: 0 8px;
  }

  .campaign-section {
    width: calc(100% - 40px);
    margin: 0 20px 24px 20px;
    padding: 16px;
  }
  
  .section-header { margin-bottom: 16px; }
  .section-title { font-size: 1.1rem; }
  .view-all-link { font-size: 0.85rem; }

  .campaign-item {
    padding: 12px;
    flex-wrap: nowrap; 
    align-items: flex-start;
  }
  
  .campaign-image-box {
    width: 80px;
    height: 80px;
    margin-right: 12px;
  }
  
  .campaign-details {
    margin-right: 8px;
  }
  
  .camp-category { font-size: 0.75rem; }
  .camp-title { 
    font-size: 0.95rem; 
    margin-bottom: 4px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }
  .camp-meta { font-size: 0.75rem; }

  .campaign-points {
    margin-left: auto;
    flex-shrink: 0;
  }
  
  .points-box {
    padding: 6px 10px;
  }
  .p-val { font-size: 0.9rem; }
  .p-label { font-size: 0.7rem; }

  .sponsors-section {
    padding: 2rem 1rem;
  }
  .section-title-white { font-size: 1.5rem; }
  .sponsors-grid {
    gap: 1.5rem;
  }
  .sponsors-grid img {
    height: 24px;
  }
}
</style>