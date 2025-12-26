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
                   <img :src="campaign.image || '/assets/images/placeholder.png'" />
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
      bannerItems: [
        {
          id: 1,
          title: "Promo Spesial Points",
          image: "https://placehold.co/1200x500/F2994A/ffffff?text=Promo+Spesial+Points",
          link: "#"
        },
        {
          id: 2,
          title: "Redeem Hadiah Baru",
          image: "https://placehold.co/1200x500/4A90E2/ffffff?text=Redeem+Hadiah+Baru",
          link: "#"
        },
        {
          id: 3,
          title: "Campaign Exclusive",
          image: "https://placehold.co/1200x500/2C3E50/ffffff?text=Campaign+Exclusive",
          link: "#"
        }
      ],
      campaigns: [] 
    };
  },
  methods: {
    fetchUserData() {}, // ... existing code
    getPoint() {}, // ... existing code
    loadBanners() {}, // ... existing code
    loadCampaigns() {
      this.campaigns = [
        { id: 1, title: "Nama Campaign 1", category: "Lifestyle", date: "2024-07-10", participants: 20, points: 200, image: null },
        { id: 2, title: "Nama Campaign 1", category: "Mom & Baby", date: "2024-07-10", participants: 20, points: 200, image: null }
      ];
    },
    viewDetails() { this.$router.push('/user/reward'); },
    formatDate(d) { 
       return "10 Juli 2024"; 
    },
    handleError(e) {},
  },
  mounted() {
    this.loadCampaigns();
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

.background-layer {
  position: absolute;
  top: 0; left: 0; width: 100%; height: 100%;
  z-index: 0; pointer-events: none;
}
.content-bg {
  position: absolute; top: 0; left: 0; width: 100%; height: 100%;
  background-color: #f8f9fa; z-index: 1;
}
.header-bg {
  position: absolute; top: 0; left: 0; width: 100%; height: 320px;
  z-index: 2;
}
.header-wave-img {
  width: 100%; height: 100%; object-fit: cover; object-position: bottom;
}

.content-layer {
  position: relative; z-index: 10;
  display: flex; flex-direction: column;
}

/* ========================================= */
/* CONTENT STYLING                           */
/* ========================================= */

/* Margins & Padding helpers */
.header-content { padding: 32px 32px 24px 32px; }
.notification-card-wrapper { padding: 0 32px 32px 32px; }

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
}

/* ========================================= */
/* CAROUSEL SECTION (Matches image_9588c5) */
/* ========================================= */
.carousel-section {
  padding: 0 32px;
  margin-bottom: 2rem;
  max-width: 1200px;
  margin-left: auto;
  margin-right: auto;
  width: 100%;
}

.banner-carousel-wrapper {
  background: white;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
  /* Ensure relative positioning for pagination placement */
  position: relative; 
  padding: 24px; /* White padding around the image */
}

.placeholder-slide, .banner-image {
  width: 100%;
  height: 250px;
  object-fit: cover;
  border-radius: 8px;
  background-color: #E5E7EB; /* Light Gray Placeholder */
  display: flex;
  align-items: center;
  justify-content: center;
}

.custom-carousel >>> .VueCarousel-pagination {
  position: absolute;
  bottom: 35px; /* Adjust based on padding */
  right: 35px;  /* Adjust based on padding */
  width: auto !important;
  background: rgba(243, 244, 246, 0.8); /* Light grey capsule */
  border-radius: 20px;
  padding: 0px 10px;
  text-align: center;
  display: flex;
  align-items: center;
  gap: 5px;
}

.custom-carousel >>> .VueCarousel-dot-container {
  margin: 0px !important;
}

.custom-carousel >>> .VueCarousel-dot-container >>> button {
  margin: 0px !important;
}

.custom-carousel >>> .VueCarousel-dot {
  margin: 0px !important;
}

/* ========================================= */
/* CAMPAIGN SECTION (Matches image_958907) */
/* ========================================= */
.campaign-section {
  padding: 24px 32px;
  margin: 0 32px 32px 32px;
  background: white;
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.section-header {
  display: flex; justify-content: space-between; align-items: center;
  margin-bottom: 24px;
}

.section-title {
  font-size: 1.25rem; font-weight: 700; color: #111827; margin: 0;
}

.view-all-link {
  color: #F2994A; text-decoration: none; font-weight: 600; font-size: 0.95rem;
  display: flex; align-items: center; gap: 4px;
}

.campaign-list { display: flex; flex-direction: column; gap: 16px; }

/* Individual Campaign Card */
.campaign-item {
  display: flex;
  align-items: center; /* Vertically center */
  padding: 20px;
  border: 1px solid #EAECF0; /* Light gray border */
  border-radius: 12px;
  background: #fff;
  transition: box-shadow 0.2s;
}

.campaign-item:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.05); }

/* Left: Image */
.campaign-image-box {
  width: 100px; height: 100px;
  flex-shrink: 0;
  border-radius: 8px;
  background: #F3F4F6;
  overflow: hidden;
  margin-right: 20px;
}
.campaign-image-box img { width: 100%; height: 100%; object-fit: cover; }

/* Middle: Details */
.campaign-details { flex: 1; }

.camp-category {
  font-size: 0.85rem; color: #9CA3AF; margin-bottom: 4px;
}

.camp-title {
  font-size: 1.1rem; font-weight: 700; color: #1F2937; margin: 0 0 8px 0;
}

.camp-meta {
  font-size: 0.85rem; color: #6B7280; line-height: 1.4;
}

/* Right: Points Badge */
.campaign-points { margin-left: 16px; }

.points-box {
  background-color: #4A90E2; /* The blue color from Figma */
  color: white;
  padding: 10px 20px;
  border-radius: 8px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-width: 90px;
  text-align: center;
}

.p-val { font-weight: 700; font-size: 1.1rem; line-height: 1.1; }
.p-label { font-size: 0.8rem; font-weight: 400; }

/* ========================================= */
/* SPONSORS & FOOTER                         */
/* ========================================= */
.sponsors-section {
  background: #4A90E2; padding: 2.5rem 2rem;
  color: white; text-align: center;
}
.section-title-white { color: white; font-weight: 700; margin-bottom: 2rem; font-size: 2rem; }
.sponsors-grid { display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap; }
.sponsor-logo { font-size: 1.2rem; font-weight: 600; opacity: 0.9; }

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

/* Mobile Responsiveness */
@media (max-width: 768px) {
  .header-content, .notification-card-wrapper, 
  .carousel-section, .campaign-section {
    padding-left: 16px; padding-right: 16px; margin-left: 16px; margin-right: 16px;
  }
  .notification-card { flex-direction: column; gap: 1rem; text-align: center; }
  .campaign-item { flex-direction: column; align-items: flex-start; }
  .campaign-image-box { width: 100%; margin-bottom: 1rem; margin-right: 0; }
  .campaign-points { margin-left: 0; width: 100%; }
  .points-box { width: 100%; flex-direction: row; gap: 8px; }
}
</style>