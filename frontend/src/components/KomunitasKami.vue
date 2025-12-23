<template>
  <div class="komunitas-page">
    <!-- Loading State -->
    <bert-loading 
      v-if="isLoading" 
      :fullscreen="true" 
      size="lg" 
      text="Loading Komunitas Kami..."
    />

    <!-- Main Content -->
    <div v-else class="page-content">
      <!-- Header -->
      <AppHeader />

      <!-- Hero Section -->
      <section class="hero-section">
        <div class="hero-container">
          <div class="hero-content">
            <h1 class="hero-title">
              Yuk, Berkenalan Dengan<br>
              <span class="hero-highlight">Komunitas Kami!</span>
            </h1>
          </div>
        </div>
      </section>

      <!-- Communities Gallery Section -->
      <section class="communities-gallery">
        <div class="section-container">
          <!-- Desktop Layout -->
          <div class="gallery-grid desktop-layout">
            <!-- Ibu2Canggih -->
            <div class="gallery-item large">
              <img src="@/assets/ibu-canggih-1.svg" alt="Ibu2Canggih Community" class="gallery-image" />
            </div>
            <div class="gallery-item large">
              <img src="@/assets/ibu-canggih-2.svg" alt="Ibu2Canggih Event" class="gallery-image" />
            </div>
            <div class="community-info">
              <div class="community-logo">
                <img src="@/assets/ibu-canggih.png" alt="Ibu2Canggih" class="logo-img" />
              </div>
              <p class="community-desc">
                Komunitas para ibu modern & serba bisa 
                untuk saling belajar, berdaya, dan 
                bertumbuh bersama.
              </p>
            </div>

            <!-- Geng Glowing -->
            <div class="community-info left">
              <div class="community-brand">
                <img src="@/assets/geng-glowing.png" alt="Geng Glowing" class="community-logo-img" />
              </div>
              <p class="community-desc">
                Komunitas yang fokus memberikan tips, 
                ulasan, dan edukasi mengenai kesehatan 
                kulit dan kecantikan.
              </p>
            </div>
            <div class="gallery-item large">
              <img src="@/assets/gg-1.svg" alt="Geng Glowing" class="gallery-image" />
            </div>
            <div class="gallery-item large">
              <img src="@/assets/gg-2.svg" alt="Geng Glowing Event" class="gallery-image" />
            </div>

            <!-- Ikan Galau -->
            <div class="gallery-item large">
              <img src="@/assets/ikan-galau-1.svg" alt="Ikan Galau" class="gallery-image" />
            </div>
            <div class="gallery-item large">
              <img src="@/assets/ikan-galau-2.svg" alt="Ikan Galau Event" class="gallery-image" />
            </div>
            <div class="community-info">
              <div class="community-brand">
                <img src="@/assets/ikan-galau.png" alt="Ikan Galau" class="community-logo-img" />
              </div>
              <p class="community-desc">
                Talent agency di mana Creators-nya 
                dikembangkan menjadi komunitas untuk 
                sharing dan berkolaborasi dengan brands.
              </p>
            </div>
          </div>

          <!-- Mobile Layout -->
          <div class="mobile-layout">
            <!-- Ibu2Canggih Mobile -->
            <div class="mobile-community-section">
              <div class="mobile-community-header">
                <div class="mobile-community-logo">
                  <img src="@/assets/ibu-canggih.png" alt="Ibu2Canggih" class="mobile-logo-img" />
                </div>
                <p class="mobile-community-desc">
                  Komunitas para ibu modern & serba bisa 
                  untuk saling belajar, berdaya, dan 
                  bertumbuh bersama.
                </p>
              </div>
              <div class="mobile-gallery-images">
                <div class="mobile-gallery-item">
                  <img src="@/assets/ibu-canggih-1.svg" alt="Ibu2Canggih Community" class="mobile-gallery-image" />
                </div>
                <div class="mobile-gallery-item">
                  <img src="@/assets/ibu-canggih-2.svg" alt="Ibu2Canggih Event" class="mobile-gallery-image" />
                </div>
              </div>
            </div>

            <!-- Geng Glowing Mobile -->
            <div class="mobile-community-section">
              <div class="mobile-community-header">
                <div class="mobile-community-logo">
                  <img src="@/assets/geng-glowing.png" alt="Geng Glowing" class="mobile-logo-img" />
                </div>
                <p class="mobile-community-desc">
                  Komunitas yang fokus memberikan tips, 
                  ulasan, dan edukasi mengenai kesehatan 
                  kulit dan kecantikan.
                </p>
              </div>
              <div class="mobile-gallery-images">
                <div class="mobile-gallery-item">
                  <img src="@/assets/gg-1.svg" alt="Geng Glowing" class="mobile-gallery-image" />
                </div>
                <div class="mobile-gallery-item">
                  <img src="@/assets/gg-2.svg" alt="Geng Glowing Event" class="mobile-gallery-image" />
                </div>
              </div>
            </div>

            <!-- Ikan Galau Mobile -->
            <div class="mobile-community-section">
              <div class="mobile-community-header">
                <div class="mobile-community-logo">
                  <img src="@/assets/ikan-galau.png" alt="Ikan Galau" class="mobile-logo-img" />
                </div>
                <p class="mobile-community-desc">
                  Talent agency di mana Creators-nya 
                  dikembangkan menjadi komunitas untuk 
                  sharing dan berkolaborasi dengan brands.
                </p>
              </div>
              <div class="mobile-gallery-images">
                <div class="mobile-gallery-item">
                  <img src="@/assets/ikan-galau-1.svg" alt="Ikan Galau" class="mobile-gallery-image" />
                </div>
                <div class="mobile-gallery-item">
                  <img src="@/assets/ikan-galau-2.svg" alt="Ikan Galau Event" class="mobile-gallery-image" />
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Services Section -->
      <section class="services-section">
        <div class="section-container">
          <div class="section-header">
            <h2 class="section-title">Servis Komunitas Kami</h2>
          </div>
          
          <div class="services-grid">
            <div class="service-item">
              <div class="service-image">
                <img src="@/assets/service-1.svg" alt="Social Media Content Placement" class="service-img" />
              </div>
              <h3 class="service-title">Social Media Content Placement</h3>
            </div>
            
            <div class="service-item">
              <div class="service-image">
                <img src="@/assets/service-2.svg" alt="Influencer Visit and Product Review" class="service-img" />
              </div>
              <h3 class="service-title">Influencer Visit and Product Review</h3>
            </div>
            
            <div class="service-item">
              <div class="service-image">
                <img src="@/assets/service-3.svg" alt="Instagram Live and Webinar" class="service-img" />
              </div>
              <h3 class="service-title">Instagram Live and Webinar</h3>
            </div>
            
            <div class="service-item">
              <div class="service-image">
                <img src="@/assets/service-4.svg" alt="Kuliah WhatsApp (KulWhap)" class="service-img" />
              </div>
              <h3 class="service-title">Kuliah WhatsApp (KulWhap)</h3>
            </div>
            
            <div class="service-item">
              <div class="service-image">
                <img src="@/assets/service-5.svg" alt="Giveaway, Survey, and Product Sampling" class="service-img" />
              </div>
              <h3 class="service-title">Giveaway, Survey, and Product Sampling</h3>
            </div>
            
            <div class="service-item">
              <div class="service-image">
                <img src="@/assets/service-6.svg" alt="TikTok Live Shopping" class="service-img" />
              </div>
              <h3 class="service-title">TikTok Live Shopping</h3>
            </div>
          </div>
        </div>
      </section>

      <!-- Portfolio Carousel -->
      <section class="portfolio-section">
        <div class="portfolio-carousel">
          <button class="carousel-btn prev" @click="prevPortfolio">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="15,18 9,12 15,6"></polyline>
            </svg>
          </button>
          
          <div class="portfolio-grid">
            <div 
              v-for="item in visiblePortfolio" 
              :key="item.id"
              class="portfolio-item"
            >
              <img :src="item.image" :alt="item.title" class="portfolio-image" />
            </div>
          </div>
          
          <button class="carousel-btn next" @click="nextPortfolio">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="9,18 15,12 9,6"></polyline>
            </svg>
          </button>
        </div>
      </section>

      <!-- CTA Section -->
      <section class="cta-section">
        <div class="cta-container">
          <div class="cta-content">
            <h2 class="cta-title">Tertarik Untuk Bekerja Sama?</h2>
            <bert-button variant="outline" size="lg" class="cta-button">
              Klik Disini!
            </bert-button>
          </div>
        </div>
      </section>

      <section class="empty-section">

      </section>

      <!-- Footer -->
      <AppFooter />
    </div>
  </div>
</template>

<script>
import BertButton from './ui/Button.vue'
import BertLoading from './ui/Loading.vue'
import Header from './layout/Header.vue'
import Footer from './layout/Footer.vue'

export default {
  name: 'KomunitasKami',
  components: {
    BertButton,
    BertLoading,
    AppHeader: Header,
    AppFooter: Footer
  },
  data() {
    return {
      isLoading: false,
      currentPortfolio: 0,
      portfolioItems: [
        {
          id: 1,
          title: 'Portfolio 1',
          image: require('@/assets/product-1.svg')
        },
        {
          id: 2,
          title: 'Portfolio 2',
          image: require('@/assets/product-2.svg')
        },
        {
          id: 3,
          title: 'Portfolio 3',
          image: require('@/assets/product-3.svg')
        },
        {
          id: 4,
          title: 'Portfolio 4',
          image: require('@/assets/product-1.svg')
        },
        {
          id: 5,
          title: 'Portfolio 5',
          image: require('@/assets/product-2.svg')
        },
        {
          id: 6,
          title: 'Portfolio 6',
          image: require('@/assets/product-3.svg')
        }
      ]
    }
  },
  computed: {
    visiblePortfolio() {
      // Show 5 portfolio items at a time
      const portfolio = []
      for (let i = 0; i < 6; i++) {
        const index = (this.currentPortfolio + i) % this.portfolioItems.length
        portfolio.push(this.portfolioItems[index])
      }
      return portfolio
    }
  },
  methods: {
    prevPortfolio() {
      this.currentPortfolio = this.currentPortfolio === 0 
        ? this.portfolioItems.length - 1 
        : this.currentPortfolio - 1
    },
    nextPortfolio() {
      this.currentPortfolio = (this.currentPortfolio + 1) % this.portfolioItems.length
    },
    loading() {
      this.isLoading = true
      setTimeout(() => {
        this.isLoading = false
      }, 1000)
    }
  },
  mounted() {
    this.loading()
  }
}
</script>

<style scoped>
.komunitas-page {
  min-height: 100vh;
  background: #F5F5F5;
}

.page-content {
  width: 100%;
}

/* Hero Section */
.hero-section {
  padding: var(--space-20) 0;
  background: white;
}

.hero-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 var(--space-6);
  text-align: center;
}

.hero-content {
  display: flex;
  flex-direction: column;
  gap: var(--space-6);
  align-items: center;
}

.hero-title {
  font-size: 4.5rem;
  font-weight: var(--font-bold);
  line-height: 1.2;
  margin: 0;
  color: var(--text-dark);
}

.hero-highlight {
  color: var(--yellow-main);
}

/* Communities Gallery */
.communities-gallery {
  padding: var(--space-16) 0;
  background: white;
}

.section-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 var(--space-6);
}

/* Desktop Layout */
.desktop-layout {
  display: block;
}

.mobile-layout {
  display: none;
}

.gallery-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: var(--space-6);
  align-items: center;
}

.gallery-item {
  border-radius: var(--radius-xl);
  overflow: hidden;
  box-shadow: var(--shadow-md);
}

.gallery-item.large {
  grid-row: span 1;
}

.gallery-item.medium {
  aspect-ratio: 1;
}

.gallery-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.community-info {
  display: flex;
  flex-direction: column;
  gap: var(--space-4);
  padding: var(--space-6);
}

.community-info.left {
  text-align: left;
}

.community-logo {
  width: 80px;
  height: 80px;
  background: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: var(--shadow-sm);
}

.logo-img {
  width: 60px;
  height: auto;
  object-fit: contain;
}

.community-brand {
  margin-bottom: var(--space-4);
}

.community-logo-img {
  width: 120px;
  height: auto;
  object-fit: contain;
}

.community-name {
  font-size: var(--text-2xl);
  font-weight: var(--font-bold);
  color: var(--text-dark);
  margin: 0;
  line-height: 1.2;
}

.community-name.purple {
  color: var(--purple-medium);
}

.community-desc {
  font-size: var(--text-base);
  line-height: 1.6;
  color: var(--text-dark-grey);
  margin: 0;
}

/* Mobile Layout Styles */
.mobile-community-section {
  margin-bottom: var(--space-12);
  text-align: center;
}

.mobile-community-header {
  margin-bottom: var(--space-6);
}

.mobile-community-logo {
  display: flex;
  justify-content: center;
  margin-bottom: var(--space-4);
}

.mobile-logo-img {
  width: 120px;
  height: auto;
  object-fit: contain;
}

.mobile-community-desc {
  font-size: var(--text-base);
  line-height: 1.6;
  color: var(--text-dark-grey);
  margin: 0;
  padding: 0 var(--space-4);
}

.mobile-gallery-images {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: var(--space-4);
}

.mobile-gallery-item {
  border-radius: var(--radius-xl);
  overflow: hidden;
  box-shadow: var(--shadow-md);
  aspect-ratio: 1;
}

.mobile-gallery-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

/* Services Section */
.services-section {
  padding: var(--space-20) 0;
  background: var(--blue-soft);
}

.section-header {
  text-align: center;
  margin-bottom: var(--space-12);
}

.section-title {
  font-size: var(--text-3xl);
  font-weight: var(--font-bold);
  color: var(--text-dark);
  margin: 0;
}

.services-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: var(--space-8);
}

.service-item {
  text-align: center;
}

.service-img {
  width: 100%;
  object-fit: cover;
}

.service-title {
  font-size: var(--text-lg);
  font-weight: var(--font-semibold);
  color: var(--text-dark);
  margin-top: 24px;
  line-height: 1.4;
}

/* Portfolio Section */
.portfolio-section {
  padding: var(--space-16) 0;
  background: white;
}

.portfolio-carousel {
  display: flex;
  align-items: center;
  gap: var(--space-6);
  max-width: 1400px;
  margin: 0 auto;
  padding: 0 var(--space-6);
}

.carousel-btn {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: var(--yellow-main);
  border: none;
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all var(--transition-base);
  flex-shrink: 0;
}

.carousel-btn:hover {
  background: var(--yellow-soft);
  transform: scale(1.05);
}

.portfolio-grid {
  display: flex;
  gap: var(--space-4);
  flex: 1;
  overflow: hidden;
}

.portfolio-item {
  flex-shrink: 0;
  width: 240px;
  height: 160px;
  border-radius: var(--radius-lg);
  overflow: hidden;
  box-shadow: var(--shadow-sm);
}

.portfolio-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.empty-section {
  height: 120px;
  background-color: white;
}

/* CTA Section */
.cta-section {
  background-image: url('@/assets/cta-background.png');
  background-size: contain;
  background-position: center;
  background-repeat: no-repeat;
  background-color: white;
  padding: var(--space-20) 0;
  position: relative;
}

.cta-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 var(--space-6);
  position: relative;
  z-index: 2;
}

.cta-content {
  text-align: center;
  display: flex;
  flex-direction: column;
  gap: var(--space-8);
  align-items: center;
}

.cta-title {
  font-size: var(--text-4xl);
  font-weight: var(--font-bold);
  color: var(--text-dark);
  margin: 0;
}

.cta-button {
  background: white;
  color: var(--text-dark);
  border: none;
  padding: var(--space-4) var(--space-8);
  font-weight: var(--font-semibold);
}

.footer {
  margin-top: 100px;
}

/* Responsive Design */
@media (max-width: 768px) {
  .section-container {
    padding: 0 var(--space-4);
  }

  .hero-section {
    padding: var(--space-6) 0;
    background: white;
  }
  
  .communities-gallery {
    padding: var(--space-6) 0;
    background: white;
  }

  .desktop-layout {
    display: none;
  }
  
  .mobile-layout {
    display: block;
  }

  .hero-title {
    font-size: var(--text-3xl);
    line-height: 1.3;
  }
  
  .gallery-grid {
    grid-template-columns: 1fr;
    gap: var(--space-4);
  }
  
  .gallery-item.large {
    grid-row: span 1;
  }
  
  .community-info {
    padding: var(--space-4);
    text-align: center;
  }
  
  .community-name {
    font-size: var(--text-xl);
  }
  
  .services-grid {
    grid-template-columns: 1fr;
    gap: var(--space-6);
  }
  
  .service-img {
    height: 150px;
  }
  
  .service-title {
    font-size: var(--text-base);
  }
  
  .section-title {
    font-size: var(--text-2xl);
  }
  
  .portfolio-carousel {
    flex-direction: column;
    gap: var(--space-4);
    padding: 0 var(--space-4);
  }
  
  .portfolio-grid {
    flex-direction: column;
    align-items: center;
  }
  
  .portfolio-item {
    width: 100%;
    max-width: 280px;
    height: 180px;
  }
  
  .cta-title {
    font-size: var(--text-2xl);
  }
  
  .cta-container {
    padding: 0 var(--space-4);
  }
}
</style>