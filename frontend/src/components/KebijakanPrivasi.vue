<template>
  <div class="privacy-page">
    <!-- Loading State -->
    <bert-loading 
      v-if="isLoading" 
      :fullscreen="true" 
      size="lg" 
      text="Loading Kebijakan Privasi..."
    />

    <!-- Main Content -->
    <div v-else class="page-content">
      <!-- Header -->
      <AppHeader />

      <!-- Privacy Policy Section -->
      <section class="privacy-section">
        <div class="section-container">
          <div class="privacy-header">
            <div class="privacy-icon" @click="goBack">
              <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                <circle cx="20" cy="20" r="20" fill="var(--yellow-main)"/>
                <path d="M24 12L16 20L24 28" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <h1 class="privacy-title">Kebijakan Privasi</h1>
          </div>
          
          <div class="privacy-content">
            <div class="privacy-section-item">
              <h2 class="section-heading">
                <span class="bullet">●</span>
                Pengenalan
              </h2>
              <p class="section-text">
                Selamat datang di bertpoints.com. Kami menyediakan sebuah pengunjung yang akan menggunakan situs ini membaca 
                dan memahami Kebijakan Privasi yang tercantum di sini. Di bertpoints.com, salah satu prioritas utama kami adalah privasi 
                pengunjung kami. Kebijakan Privasi ini berisi jenis informasi yang dikumpulkan dan dicatat oleh bertpoints.com dan 
                bagaimana kami menggunakannya.
              </p>
            </div>

            <div class="privacy-section-item">
              <h2 class="section-heading">
                <span class="bullet">●</span>
                Koleksi Informasi
              </h2>
              <p class="section-text">
                Kami mengumpulkan informasi pribadi Anda ketika dijadikan secara sukarela saat mendaftar menjadi member 
                bertpoints.com, serta menggunakan pengalaman bertpoints.com, kami mungkin memerlukan Anda untuk memberikan informasi pribadi tertentu, termasuk namun tidak terbatas pada nama, nomor 
                telepon, dan alamat pos Anda. Informasi yang kami kumpulkan akan digunakan untuk menghubungi atau 
                mengidentifikasi Anda.
              </p>
            </div>

            <div class="privacy-section-item">
              <h2 class="section-heading">
                <span class="bullet">●</span>
                Komitmen untuk Keamanan Data
              </h2>
              <p class="section-text">
                Informasi pribadi Anda akan disimpan secara aman & tidak disebarluaskan kepada pihak lain. Hanya karyawan BERT's 
                yang dapat memiliki akses ke informasi ini. Anda juga memiliki hak untuk meminta penghapusan data apabila sudah tidak 
                ingin terlibat dalam kegiatan di dalam bertpoints.com.
              </p>
            </div>

            <div class="privacy-section-item">
              <h2 class="section-heading">
                <span class="bullet">●</span>
                Permintaan Penghapusan Data
              </h2>
              <p class="section-text">
                Member Bert Points dapat mengajukan permintaan penghapusan data di bertpoints.com dengan menghubungi Care 
                Center kami dengan melampirkan:
              </p>
              <ul class="privacy-list">
                <li>1. Copy identitas (KTP/SIM) sesuai yang digunakan saat mendaftar di bertpoints.com</li>
                <li>2. Nomor handphone yang digunakan untuk situs bertpoints.com</li>
                <li>3. Alamat email aktif</li>
                <li>4. Alasan permintaan penghapusan data</li>
              </ul>
              <p class="section-text">
                Jika member Bert Points mengajukan permintaan penghapusan data, maka mereka otomatis menyetujui bahwa Reward 
                Points dan atau Award Points yang tersimpan di bertpoints.com akan hangus.
              </p>
            </div>

            <div class="privacy-section-item">
              <h2 class="section-heading">
                <span class="bullet">●</span>
                Kontak Informasi
              </h2>
              <p class="section-text">
                Jika Anda memiliki pertanyaan tambahan atau memerlukan informasi lebih lanjut tentang Kebijakan Privasi kami, jangan 
                ragu untuk menghubungi kami.
              </p>
              <div class="contact-info">
                <p class="contact-item">
                  <strong>Bert Points Care Center:</strong><br>
                  Tel: +62 878-3175-1536
                </p>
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
  name: 'KebijakanPrivasi',
  components: {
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
    goBack() {
      // Go back to previous page or home if no history
      if (window.history.length > 1) {
        this.$router.go(-1)
      } else {
        this.$router.push('/')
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
.privacy-page {
  min-height: 100vh;
  background: #F5F5F5;
}

.page-content {
  width: 100%;
}

/* Privacy Section */
.privacy-section {
  padding: var(--space-20) 0;
  background: white;
}

.section-container {
  max-width: 800px;
  margin: 0 auto;
  padding: var(--space-12);
  border-radius: var(--radius-lg);
  border: 1px solid var(--neutral-200);
}

.privacy-header {
  display: flex;
  align-items: center;
  gap: var(--space-4);
  margin-bottom: var(--space-20);
}

.privacy-icon {
  flex-shrink: 0;
  cursor: pointer;
  transition: all var(--transition-base);
}

.privacy-icon:hover {
  transform: scale(1.05);
  opacity: 0.8;
}

.privacy-title {
  font-size: var(--text-4xl);
  font-weight: var(--font-bold);
  color: var(--text-dark);
  margin: 0;
}

.privacy-content {
  display: flex;
  flex-direction: column;
  gap: var(--space-8);
}

.privacy-section-item {
  background: white;
}

.section-heading {
  display: flex;
  align-items: center;
  gap: var(--space-3);
  font-size: var(--text-xl);
  font-weight: var(--font-bold);
  color: var(--text-dark);
  margin: 0 0 var(--space-4) 0;
}

.bullet {
  color: var(--text-dark);
  font-size: var(--text-lg);
}

.section-text {
  color: var(--text-dark-grey);
  line-height: 1.6;
  margin: 0 0 var(--space-4) 0;
  font-size: var(--text-base);
}

.section-text:last-child {
  margin-bottom: 0;
}

.privacy-list {
  margin: var(--space-4) 0;
  padding-left: var(--space-6);
}

.privacy-list li {
  color: var(--text-dark-grey);
  line-height: 1.6;
  margin-bottom: var(--space-2);
  font-size: var(--text-base);
}

.contact-info {
  background: var(--neutral-50);
  padding: var(--space-4);
  border-radius: var(--radius-md);
  margin-top: var(--space-4);
}

.contact-item {
  color: var(--text-dark);
  line-height: 1.6;
  margin: 0;
  font-size: var(--text-base);
}

.contact-item strong {
  color: var(--text-dark);
  font-weight: var(--font-semibold);
}

/* Responsive Design */
@media (max-width: 768px) {
  .section-container {
    padding: var(--space-4);
    max-width: 100%;
  }
  
  .privacy-header {
    margin-bottom: var(--space-8);
    gap: var(--space-3);
  }
  
  .privacy-title {
    font-size: var(--text-2xl);
  }
  
  .privacy-content {
    gap: var(--space-6);
  }

  .privacy-section {
    padding: var(--space-20) var(--space-6);
    border-radius: var(--radius-md);
  }
  
  .privacy-section-item {
    padding: var(--space-4);
    border-radius: var(--radius-md);
  }
  
  .section-heading {
    font-size: var(--text-lg);
    gap: var(--space-2);
    margin-bottom: var(--space-3);
  }
  
  .bullet {
    font-size: var(--text-base);
  }
  
  .section-text,
  .privacy-list li,
  .contact-item {
    font-size: var(--text-sm);
    line-height: 1.5;
  }
  
  .privacy-list {
    padding-left: var(--space-4);
    margin: var(--space-3) 0;
  }
  
  .privacy-list li {
    margin-bottom: var(--space-2);
  }
  
  .contact-info {
    padding: var(--space-3);
    margin-top: var(--space-3);
  }
}
</style>