<template>
  <PageLayout
    :is-loading="isLoading"
    page-title="Pointers of the Month"
    :show-back-button="true"
    :show-banner="false"
    :show-sponsors="false"
    :hide-sidebar="true"
    @back="goBack"
  >
    <!-- Pointers Section -->
    <div class="pointers-section">
      <div class="section-container">
        <div class="section-header">
          <h2 class="section-title">Pointers of the Month</h2>
          <p class="section-subtitle">
            Peringkat tertinggi perolehan BERT's Point bulan ini,<br>
            kumpulkan point dan jadilah yang terbaik di bulan berikutnya!
          </p>
        </div>
        
        <div class="pointers-bg">
          <div class="pointers-showcase">
            <div v-for="(pointer, index) in pointers" :key="index" class="pointer-card">
              <div class="pointer-image-header">
                <img :src="pointer.image" :alt="pointer.name" class="pointer-photo" />
              </div>
              
              <div class="pointer-info">
                <h3 class="pointer-name">{{ pointer.name }}</h3>
                <p class="pointer-community">{{ pointer.community }}</p>
                <p class="pointer-points">Total BERT's Point: {{ pointer.points }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </PageLayout>
</template>

<script>
import AppPageLayout from '@/components/ui/PageLayout.vue';

export default {
  name: "PointersOfTheMonth",
  components: { 
    PageLayout: AppPageLayout
  },
  data() {
    return {
      isLoading: false,
      pointers: [
        {
          name: "Salma Nadiya",
          community: "Komunitas Ibu2Canggih",
          points: "1.100",
          image: require('@/assets/pointers-1.svg')
        },
        {
          name: "Aprilia",
          community: "Komunitas Geng Glowing",
          points: "1.100",
          image: require('@/assets/pointers-2.svg')
        }
      ],
      additionalPointers: [
        {
          name: "Sari Dewi",
          community: "Komunitas Ikan Galau",
          points: "950",
          image: require('@/assets/pointers-1.svg')
        },
        {
          name: "Maya Putri",
          community: "Komunitas Ibu2Canggih",
          points: "890",
          image: require('@/assets/pointers-2.svg')
        },
        {
          name: "Rina Sari",
          community: "Komunitas Geng Glowing",
          points: "820",
          image: require('@/assets/pointers-1.svg')
        },
        {
          name: "Dina Lestari",
          community: "Komunitas Ikan Galau",
          points: "780",
          image: require('@/assets/pointers-2.svg')
        }
      ]
    };
  },
  methods: {
    goBack() {
      this.$router.go(-1);
    },
    
    loading() {
      this.isLoading = true;
      setTimeout(() => {
        this.isLoading = false;
      }, 1000);
    }
  },
  mounted() {
    this.loading();
  }
};
</script>

<style scoped>
/* ========================================= */
/* POINTERS SECTION STYLES                   */
/* ========================================= */
.pointers-section {
  padding: var(--space-20) 0;
  background: transparent;
}

.section-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: var(--space-12);
  border-radius: var(--space-12);
  background-color: white;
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
  position: relative;
  z-index: 1;
  display: flex;
  justify-content: center;
  gap: var(--space-12);
  transform: translateY(-60px);
}

.pointer-card {
  background: white;
  border-radius: 24px;
  padding: 0; 
  text-align: center;
  box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08), 0 4px 8px rgba(0,0,0,0.02);
  max-width: 320px;
  width: 100%;
  transition: all 0.4s ease;
  overflow: hidden;
  display: flex;
  flex-direction: column;
}

.pointer-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 20px 48px rgba(0, 0, 0, 0.12);
}

.pointer-image-header {
  width: 100%;
  height: 220px;
  background-color: #f0f0f0;
  position: relative;
}

.pointer-photo {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center top;
  border-radius: 0;
  border: none;
  display: block;
}

.pointer-info {
  padding: 24px;
  display: flex;
  flex-direction: column;
  gap: var(--space-2);
  flex-grow: 1;
}

.pointer-name {
  font-size: var(--text-2xl);
  font-weight: 800;
  color: var(--text-dark);
  margin: 0;
}

.pointer-community {
  font-size: var(--text-base);
  color: var(--text-dark-grey);
  margin-bottom: var(--space-4);
}

.pointer-points {
  font-weight: var(--font-semibold);
}

.pointers-bg {
  position: relative;
  margin-top: var(--space-20);
  padding-bottom: var(--space-20);
}

.pointers-bg::before {
  content: "";
  position: absolute;
  top: 80px;
  left: 0;
  right: 0;
  bottom: 0;
  background: var(--yellow-main);
  border-radius: var(--radius-3xl);
  z-index: 0;
}

/* ========================================= */
/* ADDITIONAL POINTERS LIST STYLES           */
/* ========================================= */
.additional-pointers-section {
  padding: var(--space-16) 0;
  background: white;
}

.page-content {
  background: transparent;
}

.pointers-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
  max-width: 800px;
  margin: 0 auto;
}

.pointer-list-item {
  display: flex;
  align-items: center;
  padding: 20px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
  transition: all 0.3s ease;
}

.pointer-list-item:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
}

.rank-number {
  width: 40px;
  height: 40px;
  background: #4A90E2;
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 1.1rem;
  margin-right: 16px;
  flex-shrink: 0;
}

.pointer-avatar {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  overflow: hidden;
  margin-right: 16px;
  flex-shrink: 0;
}

.avatar-photo {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.pointer-details {
  flex: 1;
}

.pointer-details .pointer-name {
  font-size: 1.1rem;
  font-weight: 700;
  color: #1F2937;
  margin: 0 0 4px 0;
}

.pointer-details .pointer-community {
  font-size: 0.9rem;
  color: #6B7280;
  margin: 0;
}

.pointer-score {
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}

.points-value {
  font-size: 1.2rem;
  font-weight: 700;
  color: #4A90E2;
}

.points-label {
  font-size: 0.8rem;
  color: #6B7280;
}

/* ========================================= */
/* MOBILE RESPONSIVE STYLES                  */
/* ========================================= */
@media (max-width: 768px) {
  .section-container {
    padding: var(--space-4);
  }

  .section-header {
    margin: 0;
  }
  
  .section-title {
    font-size: var(--text-3xl);
    text-align: center;
  }
  
  .section-subtitle {
    font-size: var(--text-base);
    text-align: center;
  }

  .pointers-bg {
    margin: 0;
  }
  
  .pointers-section {
    padding: var(--space-8) 0;
  }
  
  /* Pointers Mobile Fix */
  .pointers-bg::before {
    top: 60px;
    border-radius: var(--radius-2xl);
  }

  .pointers-showcase {
    flex-direction: row;
    align-items: flex-start;
    justify-content: center;
    gap: var(--space-3);
    padding: 0 var(--space-2);
    transform: translateY(10px);
  }

  .pointer-card {
    max-width: none;
    width: 50%;
    flex: 1;
  }

  .pointer-image-header {
    height: 120px;
  }

  .pointer-photo {
    height: 120px;
  }

  .pointer-info {
    padding: var(--space-3);
  }

  .pointer-name {
    font-size: 14px;
  }

  .pointer-community {
    font-size: 11px;
    margin-bottom: 4px;
    line-height: 1.2;
  }

  .pointer-points {
    font-size: 10px;
  }

  /* Additional Pointers Mobile */
  .additional-pointers-section {
    padding: var(--space-8) 0;
  }

  .pointer-list-item {
    padding: 12px;
  }

  .rank-number {
    width: 32px;
    height: 32px;
    font-size: 0.9rem;
    margin-right: 12px;
  }

  .pointer-avatar {
    width: 48px;
    height: 48px;
    margin-right: 12px;
  }

  .pointer-details .pointer-name {
    font-size: 1rem;
  }

  .pointer-details .pointer-community {
    font-size: 0.8rem;
  }

  .points-value {
    font-size: 1rem;
  }

  .points-label {
    font-size: 0.7rem;
  }
}

@media (max-width: 480px) {
  .pointers-bg::before {
    top: 100px;
  }
}
</style>