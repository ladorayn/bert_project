<template>
  <div class="faq-page">
    <!-- Loading State -->
    <bert-loading 
      v-if="isLoading" 
      :fullscreen="true" 
      size="lg" 
      text="Loading FAQ..."
    />

    <!-- Main Content -->
    <div v-else class="page-content">
      <!-- Header -->
      <AppHeader />

      <!-- FAQ Section -->
      <section class="faq-section">
        <div class="section-container">
          <div class="faq-header">
            <div class="faq-icon" @click="goBack">
              <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                <circle cx="20" cy="20" r="20" fill="var(--yellow-main)"/>
                <path d="M24 12L16 20L24 28" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <h1 class="faq-title">FAQ</h1>
          </div>
          
          <div class="faq-list">
            <div 
              v-for="faq in faqs" 
              :key="faq.id"
              class="faq-item"
              :class="{ active: faq.isOpen }"
            >
              <div class="faq-question" @click="toggleFaq(faq.id)">
                <h3>{{ faq.question }}</h3>
                <div class="faq-toggle" :class="{ active: faq.isOpen }">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="12" fill="var(--yellow-main)"/>
                    <path d="M8 12h8M12 8v8" stroke="white" stroke-width="2" stroke-linecap="round"/>
                  </svg>
                </div>
              </div>
              <div class="faq-answer" :class="{ open: faq.isOpen }" ref="faqAnswer">
                <div class="faq-answer-content" ref="faqContent">
                  <p>{{ faq.answer }}</p>
                </div>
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
import BertLoading from './ui/Loading.vue'
import Header from './layout/Header.vue'
import Footer from './layout/Footer.vue'

export default {
  name: 'FAQ',
  components: {
    BertLoading,
    AppHeader: Header,
    AppFooter: Footer
  },
  data() {
    return {
      isLoading: false,
      faqs: [
        {
          id: 1,
          question: 'Apa itu Bert Points?',
          answer: 'Bert Points adalah Program Rewards yang dibuat untuk Member & Influencer BERT\'s Community (Ibu2Canggih, Geng Glowing, dan Ikan Galau). Secara sederhana, Bert Points adalah program mengumpulkan point yang diperoleh dengan cara mengikuti berbagai kegiatan komunitas.',
          isOpen: true
        },
        {
          id: 2,
          question: 'Komunitas apa yang sebaiknya saya pilih saat mendaftar?',
          answer: 'Pilih komunitas yang sesuai dengan minat dan passion Anda. Ibu2Canggih untuk para ibu modern, Geng Glowing untuk beauty enthusiast, dan Ikan Galau untuk content creators.',
          isOpen: false
        },
        {
          id: 3,
          question: 'Saya bukan member BERT\'s community, dan bukan BERT\'s Influencer. Bolehkah saya bergabung, dan bagaimana caranya?',
          answer: 'Tentu saja! Anda bisa mendaftar sebagai member komunitas terlebih dahulu. Pilih komunitas yang sesuai dengan minat Anda dan ikuti proses registrasi yang tersedia.',
          isOpen: false
        },
        {
          id: 4,
          question: 'Apakah saya harus membayar untuk mengumpulkan Bert Points?',
          answer: 'Tidak, mengumpulkan Bert Points sepenuhnya gratis. Anda hanya perlu aktif berpartisipasi dalam kegiatan komunitas untuk mendapatkan points.',
          isOpen: false
        },
        {
          id: 5,
          question: 'Apa saja jenis-jenis Bert Points?',
          answer: 'Ada dua jenis Bert Points: Reward Points untuk member komunitas dan Award Points untuk BERT\'s Influencer (Momfluencer, Creators, Glowfluencer).',
          isOpen: false
        },
        {
          id: 6,
          question: 'Apa perbedaan Reward Points dan Award Points?',
          answer: 'Reward Points diperoleh member komunitas melalui partisipasi kegiatan, sedangkan Award Points diperoleh influencer melalui kolaborasi dan campaign khusus.',
          isOpen: false
        },
        {
          id: 7,
          question: 'Bagaimana caranya menjadi Pointers of the Month?',
          answer: 'Kumpulkan sebanyak mungkin points dalam satu bulan dengan aktif berpartisipasi dalam kegiatan komunitas. Member dengan points tertinggi akan menjadi Pointers of the Month.',
          isOpen: false
        },
        {
          id: 8,
          question: 'Bagaimana caranya Klaim Hadiah?',
          answer: 'Masuk ke halaman rewards, pilih hadiah yang diinginkan, pastikan points Anda mencukupi, lalu ikuti proses klaim yang tersedia.',
          isOpen: false
        },
        {
          id: 9,
          question: 'Kapan saya bisa Klaim Hadiah untuk Reward Points?',
          answer: 'Anda bisa klaim hadiah kapan saja selama points Anda mencukupi dan hadiah masih tersedia. Beberapa hadiah mungkin memiliki periode terbatas.',
          isOpen: false
        }
      ]
    }
  },
  methods: {
    toggleFaq(id) {
      const faq = this.faqs.find(f => f.id === id)
      if (faq) {
        faq.isOpen = !faq.isOpen
      }
    },
    goBack() {
      // Go back to previous page or home if no history
      if (window.history.length > 1) {
        this.$router.go(-1)
      } else {
        this.$router.push('/new')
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
.faq-page {
  min-height: 100vh;
  background: #F5F5F5;
}

.page-content {
  width: 100%;
}

/* FAQ Section */
.faq-section {
  padding: var(--space-20) 0;
  background: white;
}

.section-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 0 var(--space-6);
}

.faq-header {
  display: flex;
  align-items: center;
  gap: var(--space-4);
  margin-bottom: var(--space-12);
}

.faq-icon {
  flex-shrink: 0;
  cursor: pointer;
  transition: all var(--transition-base);
}

.faq-icon:hover {
  transform: scale(1.05);
  opacity: 0.8;
}

.faq-title {
  font-size: var(--text-4xl);
  font-weight: var(--font-bold);
  color: var(--text-dark);
  margin: 0;
}

.faq-list {
  display: flex;
  flex-direction: column;
  gap: var(--space-4);
}

.faq-item {
  background: white;
  border: 1px solid var(--neutral-200);
  border-radius: var(--radius-lg);
  overflow: hidden;
  transition: all var(--transition-base);
}

.faq-item:hover {
  box-shadow: var(--shadow-sm);
}

.faq-item.active {
  border-color: var(--yellow-main);
}

.faq-question {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: var(--space-6);
  cursor: pointer;
  transition: background-color var(--transition-base);
}

.faq-question h3 {
  font-size: var(--text-lg);
  font-weight: var(--font-medium);
  color: var(--text-dark);
  margin: 0;
  line-height: 1.4;
  flex: 1;
  padding-right: var(--space-4);
}

.faq-toggle {
  flex-shrink: 0;
  transition: transform 0.3s ease-out;
}

.faq-toggle.active {
  transform: rotate(45deg);
}

.faq-answer {
  display: grid;
  grid-template-rows: 0fr;
  transition: grid-template-rows 0.3s ease-out;
}

.faq-answer.open {
  grid-template-rows: 1fr;
}

.faq-answer-content {
  overflow: hidden;
  padding: 0 var(--space-6);
  transition: padding 0.3s ease-out;
}

.faq-answer.open .faq-answer-content {
  padding: 0 var(--space-6) var(--space-6) var(--space-6);
}

.faq-answer p {
  color: var(--text-dark-grey);
  line-height: 1.6;
  margin: 0;
  font-size: var(--text-base);
}

/* Responsive Design */
@media (max-width: 768px) {
  .section-container {
    padding: 0 var(--space-4);
    max-width: 100%;
  }
  
  .faq-header {
    margin-bottom: var(--space-8);
    gap: var(--space-3);
  }
  
  .faq-title {
    font-size: var(--text-2xl);
  }
  
  .faq-list {
    gap: var(--space-3);
  }
  
  .faq-item {
    border-radius: var(--radius-md);
  }
  
  .faq-question {
    padding: var(--space-4);
    gap: var(--space-3);
  }
  
  .faq-question h3 {
    font-size: var(--text-base);
    line-height: 1.4;
  }
  
  .faq-answer-content {
    padding: 0 var(--space-4);
  }
  
  .faq-answer.open .faq-answer-content {
    padding: 0 var(--space-4) var(--space-4) var(--space-4);
  }
  
  .faq-answer p {
    font-size: var(--text-sm);
    line-height: 1.5;
  }
}
</style>