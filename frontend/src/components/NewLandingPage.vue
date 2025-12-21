<template>
  <div class="new-landing">
    <!-- Loading State -->
    <bert-loading 
      v-if="isLoading" 
      :fullscreen="true" 
      size="lg" 
      text="Loading BERT Community..."
    />

    <!-- Main Content -->
    <div v-else class="landing-content">
      <!-- Header -->
      <AppHeader />

      <!-- Hero Section -->
      <section id="beranda" class="hero-section">
        <div class="hero-container">
          <div class="hero-content">
            <h1 class="hero-title">
              Kumpulkan <span class="hero-highlight">Poinnya</span>,<br>
              Dapatkan <span class="hero-highlight">Hadiahnya!</span>
            </h1>
            <bert-button 
              size="lg" 
              variant="primary" 
              class="hero-cta"
              @click="goToRegister"
            >
              Join Sekarang
            </bert-button>
          </div>
          <div class="hero-phones">
            <div class="phone-mockup phone-left">
              <div class="phone-screen">
                <div class="phone-content">
                  <div class="phone-header">Reward Points</div>
                  <div class="phone-text">dan Award Points</div>
                  <div class="phone-desc">Dapatkan Reward Points dari berbagai aktivitas di BERT Points</div>
                  <div class="phone-icon">⭐</div>
                </div>
              </div>
            </div>
            <div class="phone-mockup phone-center">
              <div class="phone-screen">
                <div class="phone-content orange-theme">
                  <div class="phone-header">Points</div>
                  <div class="phone-points">
                    <span class="point-item">💧 1.000</span>
                    <span class="point-item">🏆 1.000</span>
                  </div>
                  <div class="phone-buttons">
                    <button class="phone-btn">Tukar Poin</button>
                    <button class="phone-btn">Riwayat Poin</button>
                  </div>
                </div>
              </div>
            </div>
            <div class="phone-mockup phone-right">
              <div class="phone-screen">
                <div class="phone-content">
                  <div class="phone-header">Misi Harian</div>
                  <div class="phone-mission">
                    <div class="mission-item">
                      <div class="mission-avatar"></div>
                      <div class="mission-text">Misi Harian Profil</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- What is BERT Points Section -->
      <section class="about-section">
        <div class="section-container">
          <div class="about-content">
            <div class="about-icon">
              <div class="bert-icon">
                <svg width="120" height="120" viewBox="0 0 120 120" fill="none">
                  <circle cx="60" cy="60" r="60" fill="#F59E0B"/>
                  <path d="M40 45C40 40 45 35 60 35C75 35 80 40 80 45C80 50 75 55 60 55C45 55 40 50 40 45Z" fill="white"/>
                  <circle cx="50" cy="70" r="8" fill="white"/>
                  <circle cx="70" cy="70" r="8" fill="white"/>
                  <path d="M45 85C45 85 52.5 90 60 90C67.5 90 75 85 75 85" stroke="white" stroke-width="3" stroke-linecap="round"/>
                </svg>
              </div>
            </div>
            <div class="about-text">
              <h2 class="about-title">Apa Itu Bert Points?</h2>
              <p class="about-description">
                Bert Points adalah Program Rewards dari BERT's Community untuk 
                mengapresiasi keaktifan member dalam kegiatan komunitas.<br><br>
                Di sini, para anggota komunitas dapat membangun network, 
                mengikuti beragam event brand, dan mendapatkan produk gratis!
              </p>
            </div>
          </div>
        </div>
      </section>

      <!-- Communities Section -->
      <section id="komunitas" class="communities-section">
        <div class="section-container">
          <div class="section-header">
            <h2 class="section-title">Komunitas Kami</h2>
          </div>
          
          <div class="communities-grid">
            <div class="community-item">
              <div class="community-logo ibu2canggih">
                <img src="/assets/images/ibu2canggih-logo.png" alt="Ibu2Canggih" class="community-img" />
              </div>
            </div>
            <div class="community-item">
              <div class="community-logo geng-glowing">
                <img src="/assets/images/geng-glowing-logo.png" alt="Geng Glowing" class="community-img" />
              </div>
            </div>
            <div class="community-item">
              <div class="community-logo ikan-galau">
                <img src="/assets/images/ikan-galau-logo.png" alt="Ikan Galau" class="community-img" />
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Benefits Section -->
      <section id="benefit" class="benefits-section">
        <div class="section-container">
          <div class="section-header">
            <h2 class="section-title">Manfaat Bergabung dengan Kami</h2>
          </div>
          
          <div class="benefits-content">
            <div class="benefits-image">
              <bert-card variant="outlined" class="benefit-image-card">
                <img src="/assets/images/community-photo.jpg" alt="Community Members" class="benefit-photo" />
              </bert-card>
            </div>
            
            <div class="benefits-grid">
              <div class="benefit-item">
                <div class="benefit-icon blue">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                  </svg>
                </div>
                <div class="benefit-text">
                  <h3>Membangun network dengan member lain</h3>
                </div>
              </div>
              
              <div class="benefit-item">
                <div class="benefit-icon blue">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                  </svg>
                </div>
                <div class="benefit-text">
                  <h3>Mengikuti beragam event brands dan komunitas</h3>
                </div>
              </div>
              
              <div class="benefit-item">
                <div class="benefit-icon blue">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20,6 9,17 4,12"></polyline>
                  </svg>
                </div>
                <div class="benefit-text">
                  <h3>Memiliki kesempatan menjadi BERT's Influencers</h3>
                </div>
              </div>
              
              <div class="benefit-item">
                <div class="benefit-icon blue">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                  </svg>
                </div>
                <div class="benefit-text">
                  <h3>Mendapatkan produk gratis dan eksklusif dari brands</h3>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- How to Collect Points Section -->
      <section class="how-to-section">
        <div class="section-container">
          <div class="how-to-content">
            <div class="how-to-phone">
              <div class="phone-mockup-large">
                <div class="phone-screen-large">
                  <div class="registration-form">
                    <h3>Member Registration</h3>
                    <div class="form-field">
                      <label>Nama Lengkap</label>
                      <input type="text" placeholder="Masukkan Nama Lengkap" />
                    </div>
                    <div class="form-field">
                      <label>Email</label>
                      <input type="email" placeholder="Masukkan Email" />
                    </div>
                    <div class="form-field">
                      <label>Password</label>
                      <input type="password" placeholder="Masukkan Password" />
                    </div>
                    <div class="form-field">
                      <label>No Handphone</label>
                      <input type="tel" placeholder="Masukkan No Handphone" />
                    </div>
                    <div class="form-field">
                      <label>Community</label>
                      <select>
                        <option>Pilih Komunitas</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="how-to-text">
              <h2 class="how-to-title">Cara Mengumpulkan<br>Bert Points</h2>
              
              <div class="steps-list">
                <div class="step-item">
                  <div class="step-number">1</div>
                  <div class="step-text">
                    <strong>Daftar, pilih komunitas, dan lengkapi profil data Anda</strong>
                  </div>
                </div>
                
                <div class="step-item">
                  <div class="step-number">2</div>
                  <div class="step-text">
                    Ikuti beragam aktivitas untuk mendapatkan Bert Points
                  </div>
                </div>
                
                <div class="step-item">
                  <div class="step-number">3</div>
                  <div class="step-text">
                    Tukarkan Bert Points dengan beragam hadiah dari brand
                  </div>
                </div>
              </div>
              
              <bert-button variant="primary" size="lg" class="learn-more-btn">
                Cari Tahu Lebih Lanjut →
              </bert-button>
            </div>
          </div>
        </div>
      </section>

      <!-- Sponsors Section -->
      <section class="sponsors-section">
        <div class="section-container">
          <div class="section-header">
            <h2 class="section-title">Sponsor Hadiah Bert Points</h2>
          </div>
          
          <div class="sponsors-grid">
            <div class="sponsor-logo">
              <img src="/assets/images/innisfree-logo.png" alt="Innisfree" />
            </div>
            <div class="sponsor-logo">
              <img src="/assets/images/laneige-logo.png" alt="Laneige" />
            </div>
            <div class="sponsor-logo">
              <img src="/assets/images/aestura-logo.png" alt="Aestura" />
            </div>
            <div class="sponsor-logo">
              <img src="/assets/images/innisfree-logo.png" alt="Innisfree" />
            </div>
            <div class="sponsor-logo">
              <img src="/assets/images/laneige-logo.png" alt="Laneige" />
            </div>
            <div class="sponsor-logo">
              <img src="/assets/images/aestura-logo.png" alt="Aestura" />
            </div>
          </div>
        </div>
      </section>

      <!-- Brand Partner CTA -->
      <section class="brand-partner-cta">
        <div class="cta-container">
          <div class="cta-content">
            <h2 class="cta-title">Ingin Menjadi Brand Partner Kami?</h2>
          </div>
          <div class="cta-action">
            <bert-button variant="white" size="lg">
              Klik Disini!
            </bert-button>
          </div>
        </div>
      </section>

      <!-- Testimonials Section -->
      <section class="testimonials-section">
        <div class="section-container">
          <div class="testimonials-header">
            <h2 class="testimonials-title">
              BERT's Community<br>
              Sudah Memiliki 15.000+ Members!
            </h2>
            <div class="testimonials-nav">
              <button class="nav-btn prev" @click="prevTestimonial">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <polyline points="15,18 9,12 15,6"></polyline>
                </svg>
              </button>
              <button class="nav-btn next" @click="nextTestimonial">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <polyline points="9,18 15,12 9,6"></polyline>
                </svg>
              </button>
            </div>
          </div>
          
          <div class="testimonials-grid">
            <bert-card 
              v-for="testimonial in visibleTestimonials" 
              :key="testimonial.id"
              variant="default"
              class="testimonial-card"
            >
              <div class="testimonial-header">
                <div class="testimonial-avatar">
                  <img :src="testimonial.avatar" :alt="testimonial.name" />
                </div>
                <div class="testimonial-info">
                  <h4 class="testimonial-name">{{ testimonial.name }}</h4>
                  <p class="testimonial-role">{{ testimonial.role }}</p>
                </div>
              </div>
              <p class="testimonial-text">{{ testimonial.text }}</p>
            </bert-card>
          </div>
        </div>
      </section>

      <!-- Social Media Section -->
      <section class="social-section">
        <div class="section-container">
          <div class="social-header">
            <h2 class="social-title">Jangan Lewatkan Kabar Terbaru!</h2>
            <p class="social-subtitle">Ikuti dan dapatkan kabar terupdate dari komunitas kami</p>
          </div>
          
          <div class="social-grid">
            <bert-card variant="default" class="social-card">
              <div class="social-icons">
                <span class="social-icon instagram">📷</span>
                <span class="social-icon tiktok">🎵</span>
              </div>
              <h3 class="social-handle">@ibu2canggih</h3>
              <p class="social-desc">
                Komunitas para ibu modern & serba bisa 
                untuk saling belajar, berdaya, dan 
                bertumbuh bersama.
              </p>
            </bert-card>
            
            <bert-card variant="default" class="social-card">
              <div class="social-icons">
                <span class="social-icon instagram">📷</span>
                <span class="social-icon tiktok">🎵</span>
              </div>
              <h3 class="social-handle">@Geng.glowing</h3>
              <p class="social-desc">
                Komunitas yang fokus memberikan tips, 
                ulasan, dan edukasi mengenai kesehatan 
                kulit dan kecantikan.
              </p>
            </bert-card>
            
            <bert-card variant="default" class="social-card">
              <div class="social-icons">
                <span class="social-icon instagram">📷</span>
                <span class="social-icon tiktok">🎵</span>
              </div>
              <h3 class="social-handle">@ikan.galau</h3>
              <p class="social-desc">
                Talent agency di mana Creators-nya 
                dikembangkan menjadi komunitas untuk 
                sharing dan berkolaborasi dengan brands.
              </p>
            </bert-card>
          </div>
        </div>
      </section>

      <!-- Merchandise Section -->
      <section class="merchandise-section">
        <div class="section-container">
          <div class="section-header">
            <h2 class="section-title">Merchandise Bert Points</h2>
            <p class="section-subtitle">Kumpulkan Poinnya, Koleksi Merchnya!</p>
          </div>
          
          <div class="merchandise-carousel">
            <button class="carousel-btn prev" @click="prevMerchandise">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="15,18 9,12 15,6"></polyline>
              </svg>
            </button>
            
            <div class="merchandise-grid">
              <div class="merchandise-item">
                <div class="merchandise-placeholder">
                  <svg width="200" height="200" viewBox="0 0 200 200" fill="none">
                    <rect width="200" height="200" rx="8" fill="#E5E7EB"/>
                    <circle cx="100" cy="80" r="20" fill="#9CA3AF"/>
                    <rect x="60" y="120" width="80" height="8" rx="4" fill="#9CA3AF"/>
                    <rect x="70" y="140" width="60" height="6" rx="3" fill="#D1D5DB"/>
                  </svg>
                </div>
              </div>
              <div class="merchandise-item">
                <div class="merchandise-placeholder">
                  <svg width="200" height="200" viewBox="0 0 200 200" fill="none">
                    <rect width="200" height="200" rx="8" fill="#E5E7EB"/>
                    <circle cx="100" cy="80" r="20" fill="#9CA3AF"/>
                    <rect x="60" y="120" width="80" height="8" rx="4" fill="#9CA3AF"/>
                    <rect x="70" y="140" width="60" height="6" rx="3" fill="#D1D5DB"/>
                  </svg>
                </div>
              </div>
              <div class="merchandise-item">
                <div class="merchandise-placeholder">
                  <svg width="200" height="200" viewBox="0 0 200 200" fill="none">
                    <rect width="200" height="200" rx="8" fill="#E5E7EB"/>
                    <circle cx="100" cy="80" r="20" fill="#9CA3AF"/>
                    <rect x="60" y="120" width="80" height="8" rx="4" fill="#9CA3AF"/>
                    <rect x="70" y="140" width="60" height="6" rx="3" fill="#D1D5DB"/>
                  </svg>
                </div>
              </div>
            </div>
            
            <button class="carousel-btn next" @click="nextMerchandise">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="9,18 15,12 9,6"></polyline>
              </svg>
            </button>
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
  name: 'NewLandingPage',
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
      currentTestimonial: 0,
      testimonials: [
        {
          id: 1,
          name: 'Della Jullyanti',
          role: 'Member Ibu2Canggih',
          avatar: '/assets/images/testimonial-1.jpg',
          text: 'Sejak menjadi member Bert Points, aku jadi semakin kreatif dalam membuat video konten. Meskipun aku seorang ibu rumah tangga, aku tetap bisa produktif dari rumah, senang deh!'
        },
        {
          id: 2,
          name: 'Deira Razaq Harsono',
          role: 'Member Geng Glowing',
          avatar: '/assets/images/testimonial-2.jpg',
          text: 'Menjadi member Bert Points membuatku lebih produktif sebagai mahasiswi, karena selain menambah wawasan dan relasi, aku juga mendapatkan penghasilan dari rumah. Terima kasih!'
        },
        {
          id: 3,
          name: 'Ria Prat',
          role: 'Member BERT',
          avatar: '/assets/images/testimonial-3.jpg',
          text: 'Bergabung Bert Points bisa kerja dari rumah sambil mengurus anak. Kegiatannya seru-seru dan banyak insight, dan pastinya mendapat reward!'
        }
      ]
    }
  },
  computed: {
    visibleTestimonials() {
      // Show 3 testimonials at a time, cycling through them
      const testimonials = []
      for (let i = 0; i < 3; i++) {
        const index = (this.currentTestimonial + i) % this.testimonials.length
        testimonials.push(this.testimonials[index])
      }
      return testimonials
    }
  },
  methods: {
    goToLogin() {
      this.$router.push('/login')
    },
    goToRegister() {
      this.$router.push('/registrasi')
    },
    prevTestimonial() {
      this.currentTestimonial = this.currentTestimonial === 0 
        ? this.testimonials.length - 1 
        : this.currentTestimonial - 1
    },
    nextTestimonial() {
      this.currentTestimonial = (this.currentTestimonial + 1) % this.testimonials.length
    },
    prevMerchandise() {
      // Add merchandise carousel logic
    },
    nextMerchandise() {
      // Add merchandise carousel logic
    },
    loading() {
      this.isLoading = true
      setTimeout(() => {
        this.isLoading = false
      }, 1500)
    }
  },
  mounted() {
    this.loading()
  }
}
</script>

<style scoped>
.new-landing {
  min-height: 100vh;
  background: #F5F5F5;
}

.landing-content {
  width: 100%;
}

/* Header Navigation */
.header-nav {
  background: white;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
  position: sticky;
  top: 0;
  z-index: 100;
}

.nav-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 var(--space-6);
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 80px;
}

.nav-logo .logo-img {
  height: 40px;
  width: auto;
}

.nav-menu {
  display: flex;
  gap: var(--space-8);
}

.nav-link {
  text-decoration: none;
  color: var(--neutral-700);
  font-weight: var(--font-medium);
  font-size: var(--text-base);
  transition: color var(--transition-base);
  border-bottom: 2px solid transparent;
  padding-bottom: 4px;
}

.nav-link:hover {
  color: var(--yellow-main);
  border-bottom-color: var(--yellow-main);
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
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: var(--space-16);
  align-items: center;
}

.hero-content {
  display: flex;
  flex-direction: column;
  gap: var(--space-8);
  text-align: center;
}

.hero-title {
  font-size: 3.5rem;
  font-weight: var(--font-bold);
  line-height: 1.2;
  margin: 0;
  color: var(--text-dark);
}

.hero-highlight {
  color: var(--yellow-main);
}

.hero-cta {
  align-self: center;
  padding: var(--space-4) var(--space-8);
  font-size: var(--text-lg);
  background: var(--yellow-main);
  border: none;
  border-radius: 25px;
}

/* Phone Mockups */
.hero-phones {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: var(--space-4);
  position: relative;
}

.phone-mockup {
  width: 180px;
  height: 360px;
  background: #1F2937;
  border-radius: 25px;
  padding: 8px;
  position: relative;
}

.phone-center {
  transform: scale(1.1);
  z-index: 2;
}

.phone-left,
.phone-right {
  transform: scale(0.9);
  opacity: 0.8;
}

.phone-screen {
  width: 100%;
  height: 100%;
  background: white;
  border-radius: 20px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
}

.phone-content {
  padding: var(--space-4);
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: var(--space-3);
}

.phone-content.orange-theme {
  background: linear-gradient(135deg, var(--yellow-main) 0%, var(--yellow-soft) 100%);
  color: white;
}

.phone-header {
  font-size: var(--text-lg);
  font-weight: var(--font-bold);
  text-align: center;
}

.phone-points {
  display: flex;
  justify-content: space-around;
  margin: var(--space-4) 0;
}

.point-item {
  background: rgba(255, 255, 255, 0.2);
  padding: var(--space-2) var(--space-3);
  border-radius: var(--radius-lg);
  font-size: var(--text-sm);
}

.phone-buttons {
  display: flex;
  flex-direction: column;
  gap: var(--space-2);
}

.phone-btn {
  background: rgba(255, 255, 255, 0.2);
  border: none;
  padding: var(--space-2);
  border-radius: var(--radius-md);
  color: white;
  font-size: var(--text-sm);
}

/* About Section */
.about-section {
  padding: var(--space-20) 0;
  background: white;
}

.about-content {
  display: grid;
  grid-template-columns: auto 1fr;
  gap: var(--space-12);
  align-items: center;
  max-width: 1000px;
  margin: 0 auto;
  padding: 0 var(--space-6);
}

.about-title {
  font-size: var(--text-3xl);
  font-weight: var(--font-bold);
  color: var(--neutral-800);
  margin: 0 0 var(--space-6) 0;
}

.about-description {
  font-size: var(--text-lg);
  line-height: 1.6;
  color: var(--neutral-600);
  margin: 0;
}

/* Communities Section */
.communities-section {
  padding: var(--space-16) 0;
  background: #F5F5F5;
}

.communities-grid {
  display: flex;
  justify-content: center;
  gap: var(--space-8);
  margin-top: var(--space-8);
}

.community-item {
  text-align: center;
}

.community-logo {
  width: 200px;
  height: 100px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: white;
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-md);
}

.community-img {
  max-width: 150px;
  max-height: 60px;
  object-fit: contain;
}

/* Benefits Section */
.benefits-section {
  padding: var(--space-20) 0;
  background: white;
}

.benefits-content {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: var(--space-16);
  align-items: start;
}

.benefits-image {
  display: flex;
  justify-content: center;
}

.benefit-image-card {
  max-width: 400px;
}

.benefit-photo {
  width: 100%;
  height: auto;
  border-radius: var(--radius-lg);
}

.benefits-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: var(--space-6);
}

.benefit-item {
  display: flex;
  gap: var(--space-4);
  align-items: flex-start;
}

.benefit-icon {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.benefit-icon.blue {
  background: var(--blue-medium);
  color: white;
}

.benefit-text h3 {
  font-size: var(--text-base);
  font-weight: var(--font-medium);
  color: var(--neutral-800);
  margin: 0;
  line-height: 1.4;
}

/* How To Section */
.how-to-section {
  padding: var(--space-20) 0;
  background: #F5F5F5;
}

.how-to-content {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: var(--space-16);
  align-items: center;
}

.phone-mockup-large {
  width: 300px;
  height: 600px;
  background: #1F2937;
  border-radius: 30px;
  padding: 12px;
  margin: 0 auto;
}

.phone-screen-large {
  width: 100%;
  height: 100%;
  background: white;
  border-radius: 25px;
  overflow: hidden;
  padding: var(--space-6);
}

.registration-form h3 {
  text-align: center;
  margin-bottom: var(--space-6);
  color: var(--neutral-800);
}

.form-field {
  margin-bottom: var(--space-4);
}

.form-field label {
  display: block;
  font-size: var(--text-sm);
  font-weight: var(--font-medium);
  color: var(--neutral-700);
  margin-bottom: var(--space-2);
}

.form-field input,
.form-field select {
  width: 100%;
  padding: var(--space-2);
  border: 1px solid var(--neutral-300);
  border-radius: var(--radius-md);
  font-size: var(--text-sm);
}

.how-to-title {
  font-size: var(--text-3xl);
  font-weight: var(--font-bold);
  color: var(--neutral-800);
  margin: 0 0 var(--space-8) 0;
  line-height: 1.2;
}

.steps-list {
  display: flex;
  flex-direction: column;
  gap: var(--space-6);
  margin-bottom: var(--space-8);
}

.step-item {
  display: flex;
  gap: var(--space-4);
  align-items: flex-start;
}

.step-number {
  width: 32px;
  height: 32px;
  background: var(--yellow-main);
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: var(--font-bold);
  flex-shrink: 0;
}

.step-text {
  font-size: var(--text-base);
  line-height: 1.5;
  color: var(--text-dark-grey);
}

.learn-more-btn {
  background: var(--yellow-main);
  border: none;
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

/* Brand Partner CTA */
.brand-partner-cta {
  background: linear-gradient(135deg, var(--yellow-main) 0%, var(--yellow-soft) 100%);
  padding: var(--space-8) 0;
}

.cta-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 var(--space-6);
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.cta-title {
  font-size: var(--text-2xl);
  font-weight: var(--font-bold);
  color: white;
  margin: 0;
}

/* Testimonials Section */
.testimonials-section {
  padding: var(--space-20) 0;
  background: white;
}

.testimonials-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: var(--space-12);
}

.testimonials-title {
  font-size: var(--text-3xl);
  font-weight: var(--font-bold);
  color: var(--neutral-800);
  margin: 0;
  line-height: 1.2;
}

.testimonials-nav {
  display: flex;
  gap: var(--space-3);
}

.nav-btn {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  border: 2px solid var(--neutral-300);
  background: white;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all var(--transition-base);
}

.nav-btn:hover {
  background: var(--yellow-main);
  border-color: var(--yellow-main);
  color: white;
}

.nav-btn.next {
  background: var(--yellow-main);
  border-color: var(--yellow-main);
  color: white;
}

.testimonials-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: var(--space-6);
}

.testimonial-card {
  padding: var(--space-6);
}

.testimonial-header {
  display: flex;
  gap: var(--space-4);
  margin-bottom: var(--space-4);
}

.testimonial-avatar {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  overflow: hidden;
}

.testimonial-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.testimonial-name {
  font-size: var(--text-lg);
  font-weight: var(--font-semibold);
  color: var(--neutral-800);
  margin: 0;
}

.testimonial-role {
  font-size: var(--text-sm);
  color: var(--neutral-500);
  margin: 0;
}

.testimonial-text {
  font-size: var(--text-sm);
  line-height: 1.5;
  color: var(--neutral-600);
  margin: 0;
}

/* Social Section */
.social-section {
  padding: var(--space-20) 0;
  background: var(--blue-medium);
  color: white;
}

.social-header {
  text-align: center;
  margin-bottom: var(--space-12);
}

.social-title {
  font-size: var(--text-3xl);
  font-weight: var(--font-bold);
  color: white;
  margin: 0 0 var(--space-4) 0;
}

.social-subtitle {
  font-size: var(--text-lg);
  color: rgba(255, 255, 255, 0.9);
  margin: 0;
}

.social-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: var(--space-6);
}

.social-card {
  text-align: center;
  padding: var(--space-6);
}

.social-icons {
  display: flex;
  justify-content: center;
  gap: var(--space-3);
  margin-bottom: var(--space-4);
}

.social-icon {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
}

.social-icon.instagram {
  background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%);
}

.social-icon.tiktok {
  background: #000;
  color: white;
}

.social-handle {
  font-size: var(--text-xl);
  font-weight: var(--font-bold);
  color: var(--neutral-800);
  margin: 0 0 var(--space-4) 0;
}

.social-desc {
  font-size: var(--text-sm);
  line-height: 1.5;
  color: var(--neutral-600);
  margin: 0;
}

/* Merchandise Section */
.merchandise-section {
  padding: var(--space-20) 0;
  background: #F5F5F5;
}

.merchandise-carousel {
  position: relative;
  display: flex;
  align-items: center;
  gap: var(--space-6);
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
}

.carousel-btn:hover {
  background: var(--yellow-soft);
}

.merchandise-grid {
  display: flex;
  gap: var(--space-6);
  flex: 1;
  justify-content: center;
}

.merchandise-item {
  flex-shrink: 0;
}

.merchandise-placeholder {
  width: 200px;
  height: 200px;
  border-radius: var(--radius-lg);
  overflow: hidden;
}

/* Footer */
.footer-section {
  background: var(--yellow-main);
  color: white;
}

.footer-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: var(--space-16) var(--space-6) var(--space-8) var(--space-6);
}

.footer-content {
  display: grid;
  grid-template-columns: 1fr 2fr;
  gap: var(--space-12);
  margin-bottom: var(--space-8);
}

.footer-logo-img {
  height: 60px;
  width: auto;
  filter: brightness(0) invert(1);
}

.footer-links {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: var(--space-8);
}

.footer-column-title {
  font-size: var(--text-lg);
  font-weight: var(--font-semibold);
  margin: 0 0 var(--space-4) 0;
  color: white;
}

.footer-link {
  display: block;
  color: rgba(255, 255, 255, 0.9);
  text-decoration: none;
  margin-bottom: var(--space-2);
  transition: color var(--transition-base);
}

.footer-link:hover {
  color: white;
}

.footer-contact {
  display: flex;
  gap: var(--space-3);
}

.contact-item {
  width: 40px;
  height: 40px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  text-decoration: none;
  transition: background var(--transition-base);
}

.contact-item:hover {
  background: rgba(255, 255, 255, 0.3);
}

.footer-address {
  font-size: var(--text-sm);
  line-height: 1.5;
  color: rgba(255, 255, 255, 0.9);
  margin: 0;
}

.footer-bottom {
  text-align: center;
  padding-top: var(--space-8);
  border-top: 1px solid rgba(255, 255, 255, 0.2);
  color: rgba(255, 255, 255, 0.8);
}

/* Section Styles */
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
  color: var(--neutral-800);
  margin: 0 0 var(--space-4) 0;
}

.section-subtitle {
  font-size: var(--text-lg);
  color: var(--neutral-600);
  margin: 0;
}

/* Responsive Design */
@media (max-width: 768px) {
  .nav-container {
    flex-direction: column;
    height: auto;
    padding: var(--space-4) var(--space-6);
    gap: var(--space-4);
  }
  
  .nav-menu {
    gap: var(--space-4);
  }
  
  .hero-container {
    grid-template-columns: 1fr;
    text-align: center;
    gap: var(--space-8);
  }
  
  .hero-title {
    font-size: var(--text-3xl);
  }
  
  .hero-phones {
    flex-direction: column;
    gap: var(--space-4);
  }
  
  .phone-mockup {
    width: 160px;
    height: 320px;
  }
  
  .about-content,
  .benefits-content,
  .how-to-content {
    grid-template-columns: 1fr;
    gap: var(--space-8);
  }
  
  .communities-grid {
    flex-direction: column;
    align-items: center;
  }
  
  .benefits-grid {
    grid-template-columns: 1fr;
  }
  
  .testimonials-grid,
  .social-grid {
    grid-template-columns: 1fr;
  }
  
  .testimonials-header {
    flex-direction: column;
    gap: var(--space-4);
    text-align: center;
  }
  
  .footer-content {
    grid-template-columns: 1fr;
    gap: var(--space-8);
  }
  
  .footer-links {
    grid-template-columns: 1fr;
  }
  
  .cta-container {
    flex-direction: column;
    gap: var(--space-4);
    text-align: center;
  }
}
</style>