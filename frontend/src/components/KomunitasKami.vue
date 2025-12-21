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
              Bergabunglah dengan <span class="hero-highlight">Komunitas Kami</span>
            </h1>
            <p class="hero-subtitle">
              Tiga komunitas unik dengan kepribadian dan fokus masing-masing
            </p>
            <bert-button 
              size="lg" 
              variant="primary" 
              class="hero-cta"
              @click="goToRegister"
            >
              Bergabung Sekarang
            </bert-button>
          </div>
        </div>
      </section>

      <!-- Communities Section -->
      <section class="communities-section">
        <div class="section-container">
          <div class="section-header">
            <h2 class="section-title">Komunitas Kami</h2>
            <p class="section-subtitle">
              Pilih komunitas yang sesuai dengan minat dan passion Anda
            </p>
          </div>
          
          <div class="communities-grid">
            <bert-card 
              v-for="community in communities" 
              :key="community.id"
              variant="elevated" 
              :hoverable="true"
              class="community-card"
            >
              <div class="community-header">
                <div class="community-logo">
                  <img :src="community.logo" :alt="community.name" class="community-img" />
                </div>
                <h3 class="community-name">{{ community.name }}</h3>
              </div>
              <p class="community-description">{{ community.description }}</p>
              <div class="community-stats">
                <div class="stat-item">
                  <span class="stat-number">{{ community.members }}</span>
                  <span class="stat-label">Members</span>
                </div>
                <div class="stat-item">
                  <span class="stat-number">{{ community.events }}</span>
                  <span class="stat-label">Events</span>
                </div>
              </div>
              <div class="community-actions">
                <bert-button variant="primary" size="md" :full-width="true">
                  Bergabung
                </bert-button>
              </div>
            </bert-card>
          </div>
        </div>
      </section>

      <!-- Benefits Section -->
      <section class="benefits-section">
        <div class="section-container">
          <div class="section-header">
            <h2 class="section-title">Keuntungan Bergabung</h2>
          </div>
          
          <div class="benefits-grid">
            <div 
              v-for="benefit in benefits" 
              :key="benefit.id"
              class="benefit-item"
            >
              <div class="benefit-icon">
                <span class="benefit-emoji">{{ benefit.emoji }}</span>
              </div>
              <h3 class="benefit-title">{{ benefit.title }}</h3>
              <p class="benefit-description">{{ benefit.description }}</p>
            </div>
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
import BertCard from './ui/Card.vue'
import BertLoading from './ui/Loading.vue'
import Header from './layout/Header.vue'
import Footer from './layout/Footer.vue'

export default {
  name: 'KomunitasKami',
  components: {
    BertButton,
    BertCard,
    BertLoading,
    AppHeader: Header,
    AppFooter: Footer
  },
  data() {
    return {
      isLoading: false,
      communities: [
        {
          id: 1,
          name: 'Ibu2Canggih',
          description: 'Komunitas para ibu modern & serba bisa untuk saling belajar, berdaya, dan bertumbuh bersama.',
          logo: '/assets/images/ibu2canggih-logo.png',
          members: '15K+',
          events: '50+'
        },
        {
          id: 2,
          name: 'Geng Glowing',
          description: 'Komunitas yang fokus memberikan tips, ulasan, dan edukasi mengenai kesehatan kulit dan kecantikan.',
          logo: '/assets/images/geng-glowing-logo.png',
          members: '12K+',
          events: '40+'
        },
        {
          id: 3,
          name: 'IkanGalau',
          description: 'Talent agency di mana Creators-nya dikembangkan menjadi komunitas untuk sharing dan berkolaborasi dengan brands.',
          logo: '/assets/images/ikan-galau-logo.png',
          members: '8K+',
          events: '30+'
        }
      ],
      benefits: [
        {
          id: 1,
          title: 'Networking',
          description: 'Membangun jaringan dengan sesama member komunitas',
          emoji: '🤝'
        },
        {
          id: 2,
          title: 'Exclusive Events',
          description: 'Mengikuti event eksklusif dari brand dan komunitas',
          emoji: '🎉'
        },
        {
          id: 3,
          title: 'Free Products',
          description: 'Mendapatkan produk gratis dari berbagai brand partner',
          emoji: '🎁'
        },
        {
          id: 4,
          title: 'Skill Development',
          description: 'Mengembangkan skill dan pengetahuan melalui workshop',
          emoji: '📚'
        }
      ]
    }
  },
  methods: {
    goToRegister() {
      this.$router.push('/registrasi')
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
  background: linear-gradient(135deg, var(--yellow-main) 0%, var(--yellow-soft) 100%);
  color: white;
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
  font-size: 3.5rem;
  font-weight: var(--font-bold);
  line-height: 1.2;
  margin: 0;
}

.hero-highlight {
  color: var(--yellow-ultrasoft);
}

.hero-subtitle {
  font-size: var(--text-xl);
  line-height: 1.6;
  opacity: 0.9;
  margin: 0;
  max-width: 600px;
}

.hero-cta {
  background: white;
  color: var(--yellow-main);
  border: none;
}

/* Communities Section */
.communities-section {
  padding: var(--space-20) 0;
  background: white;
}

.section-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 var(--space-6);
}

.section-header {
  text-align: center;
  margin-bottom: var(--space-12);
}

.section-title {
  font-size: var(--text-3xl);
  font-weight: var(--font-bold);
  color: var(--text-dark);
  margin: 0 0 var(--space-4) 0;
}

.section-subtitle {
  font-size: var(--text-lg);
  color: var(--text-dark-grey);
  margin: 0;
}

.communities-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: var(--space-8);
}

.community-card {
  padding: var(--space-8);
  text-align: center;
}

.community-header {
  margin-bottom: var(--space-6);
}

.community-logo {
  width: 120px;
  height: 80px;
  margin: 0 auto var(--space-4) auto;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--text-ultrasoft);
  border-radius: var(--radius-lg);
}

.community-img {
  max-width: 100px;
  max-height: 60px;
  object-fit: contain;
}

.community-name {
  font-size: var(--text-xl);
  font-weight: var(--font-semibold);
  color: var(--text-dark);
  margin: 0;
}

.community-description {
  color: var(--text-dark-grey);
  line-height: 1.6;
  margin: 0 0 var(--space-6) 0;
}

.community-stats {
  display: flex;
  justify-content: center;
  gap: var(--space-8);
  margin-bottom: var(--space-6);
}

.stat-item {
  text-align: center;
}

.stat-number {
  display: block;
  font-size: var(--text-2xl);
  font-weight: var(--font-bold);
  color: var(--yellow-main);
}

.stat-label {
  font-size: var(--text-sm);
  color: var(--text-dark-grey);
}

/* Benefits Section */
.benefits-section {
  padding: var(--space-20) 0;
  background: var(--text-ultrasoft);
}

.benefits-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: var(--space-8);
}

.benefit-item {
  text-align: center;
  padding: var(--space-6);
}

.benefit-icon {
  width: 80px;
  height: 80px;
  background: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto var(--space-4) auto;
  box-shadow: var(--shadow-md);
}

.benefit-emoji {
  font-size: 2rem;
}

.benefit-title {
  font-size: var(--text-lg);
  font-weight: var(--font-semibold);
  color: var(--text-dark);
  margin: 0 0 var(--space-3) 0;
}

.benefit-description {
  color: var(--text-dark-grey);
  line-height: 1.5;
  margin: 0;
}

/* Responsive Design */
@media (max-width: 768px) {
  .hero-title {
    font-size: var(--text-3xl);
  }
  
  .communities-grid {
    grid-template-columns: 1fr;
  }
  
  .community-stats {
    gap: var(--space-4);
  }
}
</style>