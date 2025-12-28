<template>
  <PageLayout
    :is-loading="isLoading"
    page-title="Event"
    :show-banner="true"
    :banner-items="bannerItems"
    :show-sponsors="true"
    :banner-location="'event'"
    sponsor-title="Sponsor Hadiah Bert Points"
    @banner-click="handleBannerClick"
  >
    <!-- Event List Section -->
    <div class="event-section">
      <div class="section-header">
        <h3 class="section-title">Daftar Event</h3>
      </div>
      
      <div class="event-grid">
        <div v-for="(event, index) in events" :key="index" class="event-card">
          <div class="event-image">
            <img src="@/assets/cta-background.png" :alt="event.name" class="event-photo" />
            <div class="event-overlay">
              <div class="event-date-badge">
                <div class="event-day">{{ formattedDate(event.start_date) }}</div>
                <div class="event-month">{{ formattedMonth(event.start_date) }}</div>
              </div>
            </div>
          </div>
          
          <div class="event-content">
            <div class="event-header">
              <h4 class="event-title">{{ event.name }}</h4>
              <div class="event-community">{{ event.community }}</div>
            </div>
            
            <div class="event-info">
              <div class="event-meta">
                <div class="event-date-range">
                  <i class="mdi mdi-calendar"></i>
                  {{ formatDateRange(event.start_date, event.end_date) }}
                </div>
                <div class="event-location">
                  <i class="mdi mdi-map-marker"></i>
                  Jakarta Selatan
                </div>
              </div>
            </div>
            
            <div class="event-footer">
              <div class="event-points">
                <i class="mdi mdi-star"></i>
                <span class="points-value">{{ event.point }}</span>
                <span class="points-label">Points</span>
              </div>
              <button class="detail-button" @click="viewEventDetail(event)">
                Lihat Detail
                <i class="mdi mdi-arrow-right"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Event Detail Modal -->
    <div v-if="showEventDetail" class="event-detail-overlay" @click="closeEventDetail">
      <div class="event-detail-modal" @click.stop>
        <div class="modal-header">
          <h3 class="modal-title">{{ selectedEvent.name }}</h3>
          <button class="close-button" @click="closeEventDetail">
            <i class="mdi mdi-close"></i>
          </button>
        </div>
        
        <div class="modal-content">
          <div class="event-info-grid">
            <div class="info-item">
              <span class="info-label">Komunitas:</span>
              <span class="info-value">{{ selectedEvent.community }}</span>
            </div>
            <div class="info-item">
              <span class="info-label">Tipe Event:</span>
              <span class="info-value">{{ selectedEvent.type }}</span>
            </div>
            <div class="info-item">
              <span class="info-label">Tanggal Mulai:</span>
              <span class="info-value">{{ formatFullDate(selectedEvent.start_date) }}</span>
            </div>
            <div class="info-item">
              <span class="info-label">Tanggal Berakhir:</span>
              <span class="info-value">{{ formatFullDate(selectedEvent.end_date) }}</span>
            </div>
            <div class="info-item">
              <span class="info-label">Nilai Point:</span>
              <span class="info-value points-highlight">{{ selectedEvent.point }} Points</span>
            </div>
          </div>
          
          <div class="event-description">
            <h4>Deskripsi Event</h4>
            <div class="description-content" v-html="selectedEvent.deskripsi"></div>
          </div>
        </div>
        
        <div class="modal-footer">
          <button class="btn-secondary" @click="closeEventDetail">Tutup</button>
        </div>
      </div>
    </div>
  </PageLayout>
</template>

<script>
import AppPageLayout from '@/components/ui/PageLayout.vue';

export default {
  name: "NewEventUser",
  components: { 
    PageLayout: AppPageLayout
  },
  data() {
    return {
      isLoading: false,
      bannerItems: [],
      events: [],
      showEventDetail: false,
      selectedEvent: {}
    };
  },
  methods: {
    loadBanners() {
      const baseURI = this.$settings.endPoint + "get-banner";
      this.isLoading = true;
      return this.$http
        .get(
          baseURI +
          `?limit=10&page=1&sort_field=&sort_type=&title=&link=&priority=&location=event`,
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
          this.isLoading = false;
          console.log('Error:', error);
          this.handleError(error);
        });
    },
    
    loadEvents() {
      const baseURI = this.$settings.endPoint + "master-event";
      this.isLoading = true;
      return this.$http
        .get(
          baseURI +
          `?limit=10&page=1&sort_field=&sort_type=&source=user`,
          { 
            timeout: 10000,
            'headers': {
              'AppToken': this.$settings.jwtSecret,
            }
          }
        )
        .then((response) => {
          this.isLoading = false;
          this.events = response.data.datas.data;
        }).catch(error => {
          this.isLoading = false;
          console.log('Error:', error);
          this.handleError(error);
        });
    },
    
    handleBannerClick(banner) {
      console.log('Banner clicked:', banner);
      if (banner.link && banner.link !== '#') {
        window.open(banner.link, '_blank');
      }
    },
    
    viewEventDetail(event) {
      this.selectedEvent = event;
      this.showEventDetail = true;
      document.body.style.overflow = 'hidden'; // Prevent background scroll
    },
    
    closeEventDetail() {
      this.showEventDetail = false;
      this.selectedEvent = {};
      document.body.style.overflow = 'auto'; // Restore scroll
    },
    
    formattedDate(inputDate) {
      const dateObj = new Date(inputDate);
      const day = dateObj.getDate();
      return day < 10 ? `0${day}` : day.toString();
    },
    
    formattedMonth(inputDate) {
      const dateObj = new Date(inputDate);
      const monthAbbreviation = new Intl.DateTimeFormat('id', { month: 'short' }).format(dateObj);
      return monthAbbreviation;
    },
    
    formatDateRange(startDate, endDate) {
      const start = new Date(startDate);
      const end = new Date(endDate);
      const startFormatted = start.toLocaleDateString('id-ID', { 
        day: 'numeric', 
        month: 'short', 
        year: 'numeric' 
      });
      const endFormatted = end.toLocaleDateString('id-ID', { 
        day: 'numeric', 
        month: 'short', 
        year: 'numeric' 
      });
      return `${startFormatted} - ${endFormatted}`;
    },
    
    formatFullDate(inputDate) {
      const dateObj = new Date(inputDate);
      return dateObj.toLocaleDateString('id-ID', { 
        weekday: 'long',
        day: 'numeric', 
        month: 'long', 
        year: 'numeric' 
      });
    },
    
    handleError(error) {
      if (error.response) {
        if (error.response.status === 422) {
          console.error('Validation error:', error.response.data.errors);
        } else if (error.response.status === 500) {
          this.$router.push('/server-error');
        } else if (error.response.status === 401) {
          this.$router.push("/authorized-error");
        } else {
          this.$router.push('/page-not-found');
        }
      }
    },
  },
  mounted() {
    this.loadBanners();
    this.loadEvents();
  }
};
</script>

<style scoped>
/* ========================================= */
/* EVENT SECTION STYLES                      */
/* ========================================= */
.event-section {
  padding: 24px 32px;
  margin: 0 auto 32px auto;
  background: white;
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  max-width: 1200px;
  width: calc(100% - 64px);
}

.section-header {
  margin-bottom: 24px;
}

.section-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: #111827;
  margin: 0;
}

.event-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 24px;
}

.event-card {
  background: white;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  transition: all 0.3s ease;
  border: 1px solid #f0f0f0;
}

.event-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.event-image {
  position: relative;
  height: 200px;
  overflow: hidden;
}

.event-photo {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.3s ease;
}

.event-card:hover .event-photo {
  transform: scale(1.05);
}

.event-overlay {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(135deg, rgba(74, 144, 226, 0.8) 0%, rgba(53, 122, 189, 0.8) 100%);
  display: flex;
  align-items: flex-end;
  padding: 16px;
}

.event-date-badge {
  background: rgba(255, 255, 255, 0.95);
  border-radius: 12px;
  padding: 12px 16px;
  text-align: center;
  backdrop-filter: blur(10px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.event-day {
  font-size: 1.5rem;
  font-weight: 700;
  color: #1F2937;
  line-height: 1;
}

.event-month {
  font-size: 0.8rem;
  font-weight: 600;
  color: #6B7280;
  text-transform: uppercase;
  margin-top: 2px;
}

.event-content {
  padding: 20px;
}

.event-header {
  margin-bottom: 16px;
}

.event-title {
  font-size: 1.1rem;
  font-weight: 700;
  color: #1F2937;
  margin: 0 0 8px 0;
  line-height: 1.3;
}

.event-community {
  font-size: 0.8rem;
  color: #F2994A;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.event-info {
  margin-bottom: 20px;
}

.event-meta {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.event-date-range,
.event-location {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 0.85rem;
  color: #6B7280;
}

.event-date-range i,
.event-location i {
  font-size: 1rem;
  color: #9CA3AF;
}

.event-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 16px;
  border-top: 1px solid #F3F4F6;
}

.event-points {
  display: flex;
  align-items: center;
  gap: 6px;
  color: #4A90E2;
  font-weight: 600;
}

.event-points i {
  font-size: 1.1rem;
}

.points-value {
  font-size: 1rem;
  font-weight: 700;
}

.points-label {
  font-size: 0.8rem;
  font-weight: 500;
}

.detail-button {
  background: #F2994A;
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 8px;
  font-size: 0.85rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  gap: 6px;
}

.detail-button:hover {
  background: #e0874a;
  transform: translateX(2px);
}

/* ========================================= */
/* EVENT DETAIL MODAL STYLES                 */
/* ========================================= */
.event-detail-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.6);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
  padding: 20px;
}

.event-detail-modal {
  background: white;
  border-radius: 16px;
  max-width: 600px;
  width: 100%;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 24px;
  border-bottom: 1px solid #EAECF0;
}

.modal-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: #111827;
  margin: 0;
}

.close-button {
  background: none;
  border: none;
  font-size: 1.5rem;
  color: #6B7280;
  cursor: pointer;
  padding: 4px;
  border-radius: 4px;
  transition: background 0.3s ease;
}

.close-button:hover {
  background: #F3F4F6;
}

.modal-content {
  padding: 24px;
}

.event-info-grid {
  display: grid;
  grid-template-columns: 1fr;
  gap: 16px;
  margin-bottom: 24px;
}

.info-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 0;
  border-bottom: 1px solid #F3F4F6;
}

.info-label {
  font-weight: 600;
  color: #374151;
}

.info-value {
  color: #6B7280;
  text-align: right;
}

.points-highlight {
  color: #4A90E2 !important;
  font-weight: 700 !important;
}

.event-description h4 {
  font-size: 1.1rem;
  font-weight: 700;
  color: #111827;
  margin: 0 0 12px 0;
}

.description-content {
  color: #374151;
  line-height: 1.6;
  font-size: 0.95rem;
}

.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  padding: 24px;
  border-top: 1px solid #EAECF0;
}

.btn-secondary {
  background: #F3F4F6;
  color: #374151;
  border: none;
  padding: 10px 20px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s ease;
}

.btn-secondary:hover {
  background: #E5E7EB;
}

.btn-primary {
  background: #4A90E2;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.3s ease;
}

.btn-primary:hover {
  background: #357ABD;
}

/* ========================================= */
/* MOBILE RESPONSIVE STYLES                  */
/* ========================================= */
@media (max-width: 768px) {
  .event-section {
    width: calc(100% - 40px);
    margin: 0 20px 24px 20px;
    padding: 16px;
  }
  
  .section-title {
    font-size: 1.1rem;
  }

  .event-grid {
    grid-template-columns: 1fr;
    gap: 16px;
  }
  
  .event-card {
    border-radius: 12px;
  }
  
  .event-image {
    height: 160px;
  }
  
  .event-overlay {
    padding: 12px;
  }
  
  .event-date-badge {
    padding: 8px 12px;
  }
  
  .event-day {
    font-size: 1.2rem;
  }
  
  .event-month {
    font-size: 0.7rem;
  }
  
  .event-content {
    padding: 16px;
  }
  
  .event-title { 
    font-size: 1rem; 
  }
  
  .event-community {
    font-size: 0.75rem;
  }
  
  .event-meta {
    gap: 6px;
  }
  
  .event-date-range,
  .event-location {
    font-size: 0.8rem;
  }
  
  .event-footer {
    flex-direction: column;
    gap: 12px;
    align-items: stretch;
  }
  
  .event-points {
    justify-content: center;
  }
  
  .detail-button {
    width: 100%;
    justify-content: center;
    padding: 10px 16px;
  }

  /* Modal Mobile */
  .event-detail-overlay {
    padding: 10px;
  }
  
  .event-detail-modal {
    max-height: 95vh;
  }
  
  .modal-header,
  .modal-content,
  .modal-footer {
    padding: 16px;
  }
  
  .modal-title {
    font-size: 1.1rem;
  }
  
  .info-item {
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
  }
  
  .info-value {
    text-align: left;
  }
  
  .modal-footer {
    flex-direction: column;
  }
  
  .btn-secondary,
  .btn-primary {
    width: 100%;
  }
}
</style>