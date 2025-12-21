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

      <!-- Hero Section -->
      <section class="hero-section">
        <div class="hero-container">
          <div class="hero-content">
            <h1 class="hero-title">
              <span class="hero-highlight">Benefit BERT Points</span><br>
              Yang Menanti Anda
            </h1>
            <p class="hero-subtitle">
              Dapatkan berbagai keuntungan menarik dengan mengumpulkan BERT Points
            </p>
            <bert-button 
              size="lg" 
              variant="primary" 
              class="hero-cta"
              @click="goToRegister"
            >
              Mulai Kumpulkan Points
            </bert-button>
          </div>
        </div>
      </section>

      <!-- How Points Work Section -->
      <section class="how-points-section">
        <div class="section-container">
          <div class="section-header">
            <h2 class="section-title">Cara Kerja BERT Points</h2>
            <p class="section-subtitle">
              Sistem poin yang mudah dan menguntungkan
            </p>
          </div>
          
          <div class="steps-grid">
            <div 
              v-for="step in howItWorks" 
              :key="step.id"
              class="step-item"
            >
              <div class="step-number">{{ step.number }}</div>
              <div class="step-content">
                <h3 class="step-title">{{ step.title }}</h3>
                <p class="step-description">{{ step.description }}</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Benefits Grid Section -->
      <section class="benefits-section">
        <div class="section-container">
          <div class="section-header">
            <h2 class="section-title">Benefit yang Bisa Anda Dapatkan</h2>
          </div>
          
          <div class="benefits-grid">
            <bert-card 
              v-for="benefit in benefits" 
              :key="benefit.id"
              variant="elevated" 
              :hoverable="true"
              class="benefit-card"
            >
              <div class="benefit-icon" :style="{ backgroundColor: benefit.color }">
                <span class="benefit-emoji">{{ benefit.emoji }}</span>
              </div>
              <h3 class="benefit-title">{{ benefit.title }}</h3>
              <p class="benefit-description">{{ benefit.description }}</p>
              <div class="benefit-points">
                <span class="points-label">Mulai dari</span>
                <span class="points-value">{{ benefit.points }} Points</span>
              </div>
            </bert-card>
          </div>
        </div>
      </section>

      <!-- Rewards Categories Section -->
      <section class="rewards-section">
        <div class="section-container">
          <div class="section-header">
            <h2 class="section-title">Kategori Reward</h2>
            <p class="section-subtitle">
              Berbagai pilihan reward menarik untuk ditukar dengan points Anda
            </p>
          </div>
          
          <div class="rewards-grid">
            <div 
              v-for="category in rewardCategories" 
              :key="category.id"
              class="reward-category"
            >
              <div class="category-image">
                <div class="category-placeholder">
                  <span class="category-emoji">{{ category.emoji }}</span>
                </div>
              </div>
              <h3 class="category-title">{{ category.title }}</h3>
              <p class="category-description">{{ category.description }}</p>
              <div class="category-count">
                <span>{{ category.itemCount }} Items</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- FAQ Section -->
      <section class="faq-section">
        <div class="section-container">
          <div class="section-header">
            <h2 class="section-title">Frequently Asked Questions</h2>
          </div>
          
          <div class="faq-grid">
            <div 
              v-for="faq in faqs" 
              :key="faq.id"
              class="faq-item"
              @click="toggleFaq(faq.id)"
            >
              <div class="faq-question">
                <h3>{{ faq.question }}</h3>
                <span class="faq-toggle" :class="{ active: faq.isOpen }">+</span>
              </div>
              <div class="faq-answer" :class="{ open: faq.isOpen }">
                <p>{{ faq.answer }}</p>
              </div>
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
  name: 'BenefitBertPoints',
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
      howItWorks: [
        {
          id: 1,
          number: '1',
          title: 'Daftar & Bergabung',
          description: 'Daftar akun dan pilih komunitas yang sesuai dengan minat Anda'
        },
        {
          id: 2,
          number: '2',
          title: 'Ikuti Aktivitas',
          description: 'Berpartisipasi dalam berbagai event, challenge, dan aktivitas komunitas'
        },
        {
          id: 3,
          number: '3',
          title: 'Kumpulkan Points',
          description: 'Dapatkan BERT Points dari setiap aktivitas yang Anda ikuti'
        },
        {
          id: 4,
          number: '4',
          title: 'Tukar Reward',
          description: 'Gunakan points untuk mendapatkan berbagai reward menarik'
        }
      ],
      benefits: [
        {
          id: 1,
          title: 'Produk Kecantikan',
          description: 'Dapatkan produk skincare dan makeup dari brand ternama',
          emoji: '💄',
          color: 'var(--purple-soft)',
          points: '500'
        },
        {
          id: 2,
          title: 'Voucher Belanja',
          description: 'Voucher untuk berbelanja di berbagai merchant partner',
          emoji: '🛍️',
          color: 'var(--blue-soft)',
          points: '300'
        },
        {
          id: 3,
          title: 'Akses Event Eksklusif',
          description: 'Tiket gratis untuk workshop dan seminar premium',
          emoji: '🎫',
          color: 'var(--yellow-ultrasoft)',
          points: '1000'
        },
        {
          id: 4,
          title: 'Merchandise BERT',
          description: 'Koleksi merchandise eksklusif dari BERT Community',
          emoji: '👕',
          color: 'var(--green-soft)',
          points: '200'
        }
      ],
      rewardCategories: [
        {
          id: 1,
          title: 'Beauty & Skincare',
          description: 'Produk kecantikan dan perawatan kulit',
          emoji: '✨',
          itemCount: 25
        },
        {
          id: 2,
          title: 'Fashion & Lifestyle',
          description: 'Produk fashion dan gaya hidup',
          emoji: '👗',
          itemCount: 18
        },
        {
          id: 3,
          title: 'Digital Vouchers',
          description: 'Voucher digital untuk berbagai kebutuhan',
          emoji: '💳',
          itemCount: 30
        },
        {
          id: 4,
          title: 'Experiences',
          description: 'Pengalaman unik dan event eksklusif',
          emoji: '🎉',
          itemCount: 12
        }
      ],
      faqs: [
        {
          id: 1,
          question: 'Bagaimana cara mendapatkan BERT Points?',
          answer: 'Anda bisa mendapatkan BERT Points dengan berpartisipasi dalam berbagai aktivitas komunitas seperti mengikuti event, menyelesaikan challenge, menulis review produk, dan berinteraksi aktif di komunitas.',
          isOpen: false
        },
        {
          id: 2,
          question: 'Apakah BERT Points memiliki masa berlaku?',
          answer: 'Ya, BERT Points memiliki masa berlaku 12 bulan sejak tanggal diperoleh. Pastikan untuk menggunakan points Anda sebelum masa berlaku habis.',
          isOpen: false
        },
        {
          id: 3,
          question: 'Bisakah BERT Points ditransfer ke member lain?',
          answer: 'Saat ini BERT Points tidak dapat ditransfer antar member. Points hanya dapat digunakan oleh pemilik akun yang bersangkutan.',
          isOpen: false
        },
        {
          id: 4,
          question: 'Bagaimana cara menukar BERT Points dengan reward?',
          answer: 'Anda dapat menukar BERT Points melalui halaman reward di aplikasi atau website. Pilih reward yang diinginkan, pastikan points Anda mencukupi, lalu ikuti proses penukaran.',
          isOpen: false
        }
      ]
    }
  },
  methods: {
    goToRegister() {
      this.$router.push('/registrasi')
    },
    toggleFaq(id) {
      const faq = this.faqs.find(f => f.id === id)
      if (faq) {
        faq.isOpen = !faq.isOpen
      }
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
.benefit-page {
  min-height: 100vh;
  background: #F5F5F5;
}

.page-content {
  width: 100%;
}

/* Hero Section */
.hero-section {
  padding: var(--space-20) 0;
  background: linear-gradient(135deg, var(--blue-medium) 0%, var(--purple-medium) 100%);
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
  color: var(--yellow-soft);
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
  color: var(--blue-medium);
  border: none;
}

/* How Points Work Section */
.how-points-section {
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

.steps-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: var(--space-8);
}

.step-item {
  display: flex;
  gap: var(--space-4);
  align-items: flex-start;
}

.step-number {
  width: 48px;
  height: 48px;
  background: var(--yellow-main);
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: var(--font-bold);
  font-size: var(--text-lg);
  flex-shrink: 0;
}

.step-title {
  font-size: var(--text-lg);
  font-weight: var(--font-semibold);
  color: var(--text-dark);
  margin: 0 0 var(--space-2) 0;
}

.step-description {
  color: var(--text-dark-grey);
  line-height: 1.5;
  margin: 0;
}

/* Benefits Section */
.benefits-section {
  padding: var(--space-20) 0;
  background: var(--text-ultrasoft);
}

.benefits-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: var(--space-6);
}

.benefit-card {
  padding: var(--space-6);
  text-align: center;
}

.benefit-icon {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto var(--space-4) auto;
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
  margin: 0 0 var(--space-4) 0;
}

.benefit-points {
  display: flex;
  flex-direction: column;
  gap: var(--space-1);
}

.points-label {
  font-size: var(--text-sm);
  color: var(--text-dark-grey);
}

.points-value {
  font-size: var(--text-xl);
  font-weight: var(--font-bold);
  color: var(--yellow-main);
}

/* Rewards Section */
.rewards-section {
  padding: var(--space-20) 0;
  background: white;
}

.rewards-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: var(--space-8);
}

.reward-category {
  text-align: center;
  padding: var(--space-6);
}

.category-image {
  margin-bottom: var(--space-4);
}

.category-placeholder {
  width: 120px;
  height: 120px;
  background: var(--text-ultrasoft);
  border-radius: var(--radius-2xl);
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto;
}

.category-emoji {
  font-size: 3rem;
}

.category-title {
  font-size: var(--text-lg);
  font-weight: var(--font-semibold);
  color: var(--text-dark);
  margin: 0 0 var(--space-3) 0;
}

.category-description {
  color: var(--text-dark-grey);
  line-height: 1.5;
  margin: 0 0 var(--space-3) 0;
}

.category-count {
  font-size: var(--text-sm);
  color: var(--yellow-main);
  font-weight: var(--font-medium);
}

/* FAQ Section */
.faq-section {
  padding: var(--space-20) 0;
  background: var(--text-ultrasoft);
}

.faq-grid {
  display: flex;
  flex-direction: column;
  gap: var(--space-4);
  max-width: 800px;
  margin: 0 auto;
}

.faq-item {
  background: white;
  border-radius: var(--radius-lg);
  overflow: hidden;
  cursor: pointer;
  transition: all var(--transition-base);
}

.faq-item:hover {
  box-shadow: var(--shadow-md);
}

.faq-question {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: var(--space-6);
}

.faq-question h3 {
  font-size: var(--text-lg);
  font-weight: var(--font-medium);
  color: var(--text-dark);
  margin: 0;
}

.faq-toggle {
  width: 32px;
  height: 32px;
  background: var(--text-ultrasoft);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: var(--text-xl);
  font-weight: var(--font-bold);
  color: var(--text-dark-grey);
  transition: all var(--transition-base);
}

.faq-toggle.active {
  background: var(--yellow-main);
  color: white;
  transform: rotate(45deg);
}

.faq-answer {
  max-height: 0;
  overflow: hidden;
  transition: max-height var(--transition-base);
}

.faq-answer.open {
  max-height: 200px;
}

.faq-answer p {
  padding: 0 var(--space-6) var(--space-6) var(--space-6);
  color: var(--text-dark-grey);
  line-height: 1.6;
  margin: 0;
}

/* Responsive Design */
@media (max-width: 768px) {
  .hero-title {
    font-size: var(--text-3xl);
  }
  
  .steps-grid {
    grid-template-columns: 1fr;
  }
  
  .step-item {
    flex-direction: column;
    text-align: center;
  }
  
  .benefits-grid,
  .rewards-grid {
    grid-template-columns: 1fr;
  }
}
</style>