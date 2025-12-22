<template>
  <div class="benefit-page">
    <!-- Loading State -->
    <bert-loading 
      v-if="isLoading" 
      :fullscreen="true" 
      size="lg" 
      text="Loading Benefit BERT Points..."
    />

    <!-- Main Content -->
    <div v-else class="page-content">
      <!-- Header -->
      <AppHeader />

      <!-- Points Types Section -->
      <section class="points-types-section">
        <div class="section-container">
          <div class="points-grid">
            <div class="points-intro">
              <h2 class="intro-title">Reward Points<br>dan Award Points</h2>
              <p class="intro-description">
                Bert Points terdiri dari 2 jenis Points,<br>
                yaitu Reward Points & Award Points
              </p>
            </div>
            <div class="point-card reward">
              <div class="card-header">
                <div class="point-icon-wrapper">
                  <img src="@/assets/berts-point-reward.svg" alt="Point Reward" />
                </div>
                <h3 class="point-title">Reward Points</h3>
              </div>
              <div class="card-body">
                <p class="point-description">
                  Points yang didapat jika mendaftar 
                  di website ini sebagai anggota dari 
                  salah satu BERT's community, 
                  yaitu Ibu2Canggih, Geng Glowing 
                  atau Ikan Galau.
                </p>
              </div>
            </div>
            
            <div class="point-card award">
              <div class="card-header">
                <div class="point-icon-wrapper">
                  <img src="@/assets/berts-point-award.svg" alt="Point Award" />
                </div>
                <h3 class="point-title">Award Points</h3>
              </div>
              <div class="card-body">
                <p class="point-description">
                  Points yang didapat jika mendaftar 
                  di website ini sebagai BERT's 
                  Influencer, termasuk Momfluencer, 
                  Creators maupun Glowfluencer.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Pointers of the Month Section -->
      <section class="pointers-section">
        <div class="section-container">
          <div class="section-header">
            <h2 class="section-title">Pointers of the Month</h2>
            <p class="section-subtitle">
              Peringkat tertinggi perolehan BERT's Point bulan ini,<br>
              kumpulkan point dan jadilah yang terbaik di bulan berikutnya!
            </p>
          </div>
          
          <div class="pointers-showcase">
            <div class="pointer-card">
              <div class="pointer-image">
                <img src="@/assets/testi1.svg" alt="Salma Nadiya" class="pointer-photo" />
              </div>
              <div class="pointer-info">
                <h3 class="pointer-name">Salma Nadiya</h3>
                <p class="pointer-community">Komunitas Ibu2Canggih</p>
                <p class="pointer-points">Total BERT's Point: 1.100</p>
              </div>
            </div>
            
            <div class="pointer-card">
              <div class="pointer-image">
                <img src="@/assets/testi2.svg" alt="Aprilia" class="pointer-photo" />
              </div>
              <div class="pointer-info">
                <h3 class="pointer-name">Aprilia</h3>
                <p class="pointer-community">Komunitas Geng Glowing</p>
                <p class="pointer-points">Total BERT's Point: 1.100</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Benefits Section -->
      <section class="benefits-section">
        <div class="section-container">
          <div class="section-header">
            <h2 class="section-title">Manfaat Mengumpulkan Bert Points</h2>
          </div>
          
          <div class="benefits-grid">
            <div class="benefit-item">
              <div class="benefit-image">
                <img src="@/assets/community-photo.png" alt="Kolaborasi dengan brands" class="benefit-photo" />
              </div>
              <div class="benefit-content">
                <div class="benefit-icon">
                  <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                    <circle cx="20" cy="20" r="20" fill="var(--blue-medium)"/>
                    <path d="M15 20L18 23L25 16" stroke="white" stroke-width="2" fill="none"/>
                  </svg>
                </div>
                <p class="benefit-text">
                  Dapat kesempatan 
                  berkolaborasi dengan banyak 
                  brands ternama
                </p>
              </div>
            </div>
            
            <div class="benefit-item">
              <div class="benefit-image">
                <img src="@/assets/community-photo.png" alt="Koneksi dan sharing" class="benefit-photo" />
              </div>
              <div class="benefit-content">
                <div class="benefit-icon">
                  <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                    <circle cx="20" cy="20" r="20" fill="var(--blue-medium)"/>
                    <path d="M12 18L20 22L28 18M12 14L20 18L28 14L20 10L12 14Z" stroke="white" stroke-width="2" fill="none"/>
                  </svg>
                </div>
                <p class="benefit-text">
                  Membangun koneksi dan bisa 
                  sharing dengan sesama 
                  member.
                </p>
              </div>
            </div>
            
            <div class="benefit-item">
              <div class="benefit-image">
                <img src="@/assets/community-photo.png" alt="Hadiah eksklusif" class="benefit-photo" />
              </div>
              <div class="benefit-content">
                <div class="benefit-icon">
                  <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                    <circle cx="20" cy="20" r="20" fill="var(--blue-medium)"/>
                    <path d="M20 12L22 18H28L23 22L25 28L20 25L15 28L17 22L12 18H18L20 12Z" fill="white"/>
                  </svg>
                </div>
                <p class="benefit-text">
                  Mendapatkan beragam hadiah 
                  yang bisa diklaim lewat jumlah 
                  Points
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Rewards Claim Section -->
      <section class="rewards-claim-section">
        <div class="section-container">
          <div class="rewards-content">
            <div class="rewards-text">
              <h2 class="rewards-title">
                Kumpulkan Reward Points<br>
                dan Klaim Hadiahnya!
              </h2>
              <bert-button variant="primary" size="lg" class="claim-button">
                Klaim Sekarang
              </bert-button>
            </div>
            <div class="rewards-visual">
              <img src="@/assets/phones-dashboard.png" alt="Rewards Dashboard" class="rewards-image" />
            </div>
          </div>
        </div>
      </section>

      <!-- Campaign Section -->
      <section class="campaign-section">
        <div class="section-container">
          <div class="campaign-content">
            <div class="campaign-image">
              <img src="@/assets/community-photo.png" alt="Campaign" class="campaign-photo" />
            </div>
            <div class="campaign-text">
              <h2 class="campaign-title">
                Ikuti Beragam Campaigns<br>
                dengan Brand, Dapatkan<br>
                Award Points, dan Hadiah<br>
                Eksklusif!
              </h2>
              <bert-button variant="primary" size="lg" class="campaign-button">
                Daftar Sekarang
              </bert-button>
            </div>
          </div>
        </div>
      </section>

      <!-- CTA Section -->
      <section class="cta-section">
        <div class="cta-container">
          <div class="cta-content">
            <h2 class="cta-title">Tertarik Untuk Bekerja Sama?</h2>
            <bert-button variant="white" size="lg" class="cta-button">
              Klik Disini!
            </bert-button>
          </div>
        </div>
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
  name: 'BenefitBertPoints',
  components: {
    BertButton,
    BertLoading,
    AppHeader: Header,
    AppFooter: Footer
  },
  data() {
    return {
      isLoading: false
    }
  },
  methods: {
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
.benefit-page {
  min-height: 100vh;
  background: #F5F5F5;
}

.page-content {
  width: 100%;
}

/* Points Types Section */
.points-types-section {
  padding: var(--space-20) 0;
  background: white;
}

.section-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 var(--space-6);
}

.points-intro {
  align-content: center;
  max-width: 800px;
  margin-left: auto;
  margin-right: auto;
}

.intro-title {
  font-size: var(--text-4xl);
  font-weight: var(--font-bold);
  color: var(--text-dark);
  margin: 0 0 var(--space-6) 0;
  line-height: 1.2;
}

.intro-description {
  font-size: var(--text-lg);
  color: var(--text-dark-grey);
  margin: 0;
  line-height: 1.6;
}

/* Grid Layout */
.points-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr); /* 2 Columns */
  gap: var(--space-12);
  align-items: stretch; /* Ensures cards are same height */
}

/* Card Styling */
.point-card {
  background: white;
  border-radius: var(--radius-xl);
  text-align: center;
  border: 1px solid #E5E5E5; /* Subtle border */
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); /* Soft shadow */
  transition: all 0.3s ease;
  display: flex;
  flex-direction: column;
  height: 100%;
  position: relative;
  overflow: hidden;
}

/* Hover Effects */
.point-card:hover {
  transform: translateY(-8px); /* Lift up effect */
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
}

.card-header {
  padding: 24px;
}

.point-icon-wrapper {
  margin-bottom: var(--space-6);
  display: flex;
  justify-content: center;
  transition: transform 0.3s ease;
}

.point-card:hover .point-icon-wrapper {
  transform: scale(1.1); /* Icon pops slightly on hover */
}

.point-title {
  font-size: var(--text-2xl);
  font-weight: var(--font-bold);
  color: var(--text-dark);
  margin: 0;
}

.card-body {
  flex-grow: 1; /* Pushes content to fill space */
}

.point-description {
  font-size: var(--text-base);
  color: var(--text-dark-grey);
  line-height: 1.8;
  margin: 0;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .points-grid {
    grid-template-columns: 1fr; /* Stack on mobile */
    gap: var(--space-8);
  }
  
  .points-intro {
    text-align: left;
  }
  
  .point-card {
    padding: var(--space-6);
  }
}

/* Pointers Section */
.pointers-section {
  padding: var(--space-20) 0;
  background: white;
}

.section-header {
  text-align: center;
  margin-bottom: var(--space-12);
}

.section-title {
  font-size: var(--text-5xl);
  font-weight: var(--font-bold);
  color: var(--text-dark);
  margin: 0 0 var(--space-4) 0;
}

.section-subtitle {
  font-size: var(--text-lg);
  color: var(--text-dark-grey);
  margin: 0;
  line-height: 1.6;
}

.pointers-showcase {
  background: linear-gradient(135deg, var(--yellow-main) 0%, var(--yellow-soft) 100%);
  border-radius: var(--radius-2xl);
  padding: var(--space-12);
  display: flex;
  justify-content: center;
  gap: var(--space-12);
}

.pointer-card {
  background: white;
  border-radius: var(--radius-xl);
  padding: var(--space-6);
  text-align: center;
  box-shadow: var(--shadow-lg);
  max-width: 300px;
}

.pointer-image {
  margin-bottom: var(--space-4);
}

.pointer-photo {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  object-fit: cover;
}

.pointer-name {
  font-size: var(--text-xl);
  font-weight: var(--font-bold);
  color: var(--text-dark);
  margin: 0 0 var(--space-2) 0;
}

.pointer-community {
  font-size: var(--text-sm);
  color: var(--text-dark-grey);
  margin: 0 0 var(--space-2) 0;
}

.pointer-points {
  font-size: var(--text-base);
  font-weight: var(--font-semibold);
  color: var(--text-dark);
  margin: 0;
}

/* Benefits Section */
.benefits-section {
  padding: var(--space-20) 0;
  background: white;
}

.benefits-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: var(--space-8);
}

.benefit-item {
  text-align: center;
}

.benefit-image {
  margin-bottom: var(--space-6);
  border-radius: var(--radius-xl);
  overflow: hidden;
  box-shadow: var(--shadow-md);
}

.benefit-photo {
  width: 100%;
  height: 200px;
  object-fit: cover;
}

.benefit-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: var(--space-4);
}

.benefit-icon {
  flex-shrink: 0;
}

.benefit-text {
  font-size: var(--text-base);
  color: var(--text-dark-grey);
  line-height: 1.6;
  margin: 0;
  text-align: center;
}

/* Rewards Claim Section */
.rewards-claim-section {
  padding: var(--space-20) 0;
  background: var(--text-ultrasoft);
}

.rewards-content {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: var(--space-16);
  align-items: center;
}

.rewards-title {
  font-size: var(--text-3xl);
  font-weight: var(--font-bold);
  color: var(--text-dark);
  margin: 0 0 var(--space-8) 0;
  line-height: 1.2;
}

.claim-button {
  background: var(--yellow-main);
  border: none;
  color: white;
}

.rewards-visual {
  display: flex;
  justify-content: center;
}

.rewards-image {
  max-width: 100%;
  height: auto;
}

/* Campaign Section */
.campaign-section {
  padding: var(--space-20) 0;
  background: white;
}

.campaign-content {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: var(--space-16);
  align-items: center;
}

.campaign-image {
  border-radius: var(--radius-xl);
  overflow: hidden;
  box-shadow: var(--shadow-lg);
}

.campaign-photo {
  width: 100%;
  height: 400px;
  object-fit: cover;
}

.campaign-title {
  font-size: var(--text-3xl);
  font-weight: var(--font-bold);
  color: var(--text-dark);
  margin: 0 0 var(--space-8) 0;
  line-height: 1.2;
}

.campaign-button {
  background: var(--yellow-main);
  border: none;
  color: white;
}

/* CTA Section */
.cta-section {
  background-image: url('@/assets/cta-background.png');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  padding: var(--space-20) 0;
  position: relative;
}

.cta-section::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(135deg, var(--yellow-main) 0%, var(--yellow-soft) 100%);
  opacity: 0.9;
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

/* Responsive Design */
@media (max-width: 768px) {
  .points-grid {
    grid-template-columns: 1fr;
    gap: var(--space-8);
  }
  
  .pointers-showcase {
    flex-direction: column;
    align-items: center;
    gap: var(--space-6);
  }
  
  .benefits-grid {
    grid-template-columns: 1fr;
    gap: var(--space-6);
  }
  
  .rewards-content,
  .campaign-content {
    grid-template-columns: 1fr;
    gap: var(--space-8);
  }
  
  .campaign-content {
    grid-template-rows: auto auto;
  }
  
  .campaign-image {
    order: -1;
  }
  
  .intro-title,
  .rewards-title,
  .campaign-title,
  .cta-title {
    font-size: var(--text-2xl);
  }
}
</style>