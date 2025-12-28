<template>
  <PageLayout
    :is-loading="isLoading"
    page-title="Campaign Details"
    :show-back-button="true"
    :show-banner="false"
    :show-sponsors="false"
    :hide-sidebar="true"
    @back="goBack"
  >
    <!-- Campaign Header Section -->
    <div class="campaign-detail-section">
      <div class="campaign-header">
        <div class="campaign-image-container">
          <img 
            :src="campaign.logo_brand || require('@/assets/cta-background.png')" 
            :alt="campaign.name" 
            class="campaign-main-image" 
          />
        </div>
        
        <div class="campaign-info">
          <div class="campaign-category">{{ campaign.category }}</div>
          <h1 class="campaign-title">{{ campaign.name }}</h1>
          
          <!-- Campaign Details List -->
          <div class="campaign-details-list">
            <div class="detail-item" @click="toggleSection('description')">
              <div class="detail-label">Deskripsi Campaign</div>
              <div class="detail-icon">
                <i class="mdi mdi-chevron-right" :class="{ 'rotated': activeSection === 'description' }"></i>
              </div>
            </div>
            
            <div class="detail-item" @click="toggleSection('tasks')">
              <div class="detail-label">Tugas</div>
              <div class="detail-icon">
                <i class="mdi mdi-chevron-right" :class="{ 'rotated': activeSection === 'tasks' }"></i>
              </div>
            </div>
            
            <div class="detail-item" @click="toggleSection('points')">
              <div class="detail-label">Total Points</div>
              <div class="detail-icon">
                <i class="mdi mdi-chevron-right" :class="{ 'rotated': activeSection === 'points' }"></i>
              </div>
            </div>
            
            <div class="detail-item" @click="toggleSection('requirements')">
              <div class="detail-label">Syarat dan Ketentuan</div>
              <div class="detail-icon">
                <i class="mdi mdi-chevron-right" :class="{ 'rotated': activeSection === 'requirements' }"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Expandable Content Sections -->
    <div v-if="activeSection" class="content-section">
      <!-- Description Section -->
      <div v-if="activeSection === 'description'" class="content-card">
        <h3 class="content-title">Deskripsi Campaign</h3>
        <div class="content-body" v-html="campaign.description"></div>
      </div>
      
      <!-- Tasks Section -->
      <div v-if="activeSection === 'tasks'" class="content-card">
        <h3 class="content-title">Tugas Campaign</h3>
        <div class="content-body">
          <div class="task-info">
            <div class="info-row">
              <span class="info-label">Tipe Project:</span>
              <span class="info-value">{{ campaign.tipe_project }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Platform:</span>
              <span class="info-value">{{ campaign.platform }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Timeline:</span>
              <span class="info-value">{{ formatDateRange(campaign.start_reg, campaign.end_reg) }}</span>
            </div>
            <div class="info-row">
              <span class="info-label">Kuota:</span>
              <span class="info-value">{{ campaign.kuota }} Partisipan</span>
            </div>
          </div>
          <div class="sow-content">
            <h4>Scope of Work:</h4>
            <div v-html="campaign.sow_campaign"></div>
          </div>
        </div>
      </div>
      
      <!-- Points Section -->
      <div v-if="activeSection === 'points'" class="content-card">
        <h3 class="content-title">Benefit & Rewards</h3>
        <div class="content-body">
          <div class="benefits-grid">
            <div v-if="campaign.benefit_point" class="benefit-card">
              <div class="benefit-icon">
                <i class="mdi mdi-star"></i>
              </div>
              <div class="benefit-info">
                <div class="benefit-value">{{ campaign.benefit_point }}</div>
                <div class="benefit-label">Points</div>
              </div>
            </div>
            
            <div v-if="campaign.benefit_fee" class="benefit-card">
              <div class="benefit-icon">
                <i class="mdi mdi-cash"></i>
              </div>
              <div class="benefit-info">
                <div class="benefit-value">Fee</div>
                <div class="benefit-label">Tersedia</div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Requirements Section -->
      <div v-if="activeSection === 'requirements'" class="content-card">
        <h3 class="content-title">Syarat dan Ketentuan</h3>
        <div class="content-body">
          <div class="requirements-content" v-html="campaign.kriteria"></div>
        </div>
      </div>
    </div>

    <!-- Campaign Status Section -->
    <div v-if="userCampaign.status" class="status-section">
      <div class="status-card" :class="getStatusClass(userCampaign.status)">
        <div class="status-icon">
          <i :class="getStatusIcon(userCampaign.status)"></i>
        </div>
        <div class="status-content">
          <h3 class="status-title">{{ getStatusTitle(userCampaign.status) }}</h3>
          <p class="status-description">{{ getStatusDescription(userCampaign.status) }}</p>
        </div>
      </div>
    </div>

  </PageLayout>
</template>

<script>
import AppPageLayout from '@/components/ui/PageLayout.vue';

export default {
  name: "NewCampaignDetail",
  components: { 
    PageLayout: AppPageLayout
  },
  data() {
    return {
      isLoading: false,
      campaign: {},
      userCampaign: {},
      detailUser: {},
      activeSection: null,
      agreeTerms: false,
      campaignId: null
    };
  },
  methods: {
    loadCampaignDetail() {
      this.campaignId = this.$route.params.id;
      const baseURI = this.$settings.endPoint + "campaign/detail-user/" + this.campaignId;
      this.isLoading = true;
      
      return this.$http
        .get(baseURI, { 
          timeout: 100000,
          'headers': {
            'AppToken': this.$settings.jwtSecret,
          }
        })
        .then((response) => {
          this.isLoading = false;
          this.campaign = response.data.datas;
          
          // Check if user is registered for this campaign
          if (response.data.datas.user && response.data.datas.user.length > 0) {
            this.userCampaign = response.data.datas.user[0];
          }
        })
        .catch(error => {
          this.isLoading = false;
          console.log('Error:', error);
          this.handleError(error);
        });
    },
    
    toggleSection(section) {
      if (this.activeSection === section) {
        this.activeSection = null;
      } else {
        this.activeSection = section;
      }
    },
    
    registerCampaign() {
      if (!this.agreeTerms) return;
      
      // Check if user profile is complete
      if (this.detailUser.jenis_kelamin === null || this.detailUser.jenis_kelamin === undefined) {
        const baseURI = this.$settings.endPoint + "pengguna/check-reg/" + this.detailUser.user_id;
        return this.$http
          .get(baseURI, { timeout: 100000 })
          .then((response) => {
            let cek = response.data.datas;
            if (cek !== 'ok') {
              this.$swal({
                title: 'Warning',
                text: 'Mohon lengkapi terlebih dahulu profile anda',
                showCancelButton: false,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes!",
              }).then(() => {
                this.$router.push("/user/profile/edit");
              });
              return;
            }
            this.submitRegistration();
          })
          .catch(error => {
            this.handleError(error);
          });
      } else {
        this.submitRegistration();
      }
    },
    
    submitRegistration() {
      this.isLoading = true;
      let formData = new FormData();
      formData.append("campaign_id", this.campaign.campaign_id);
      
      const baseURI = this.$settings.endPoint + "campaign-user/create";
      
      this.$http
        .post(baseURI, formData, { timeout: 100000 })
        .then((response) => {
          this.isLoading = false;
          if (response.data.status === 200) {
            this.success('Berhasil mendaftar campaign!');
            this.loadCampaignDetail(); // Reload to get updated status
          } else {
            this.handleError(response.data.errors);
          }
        })
        .catch(error => {
          this.isLoading = false;
          this.handleError(error);
        });
    },
    
    getStatusClass(status) {
      const statusClasses = {
        'PENDING': 'status-pending',
        'APPROVED': 'status-approved',
        'REJECTED': 'status-rejected',
        'COMPLETED': 'status-completed'
      };
      return statusClasses[status] || 'status-default';
    },
    
    getStatusIcon(status) {
      const statusIcons = {
        'PENDING': 'mdi mdi-clock-outline',
        'APPROVED': 'mdi mdi-check-circle',
        'REJECTED': 'mdi mdi-close-circle',
        'COMPLETED': 'mdi mdi-trophy'
      };
      return statusIcons[status] || 'mdi mdi-information';
    },
    
    getStatusTitle(status) {
      const statusTitles = {
        'PENDING': 'Menunggu Persetujuan',
        'APPROVED': 'Campaign Disetujui',
        'REJECTED': 'Campaign Ditolak',
        'COMPLETED': 'Campaign Selesai'
      };
      return statusTitles[status] || 'Status Campaign';
    },
    
    getStatusDescription(status) {
      const statusDescriptions = {
        'PENDING': 'Profilmu sedang kami seleksi untuk campaign ini.',
        'APPROVED': 'Selamat! Kamu lolos mengikuti campaign ini.',
        'REJECTED': 'Mohon maaf kamu belum berhasil lolos pada campaign ini.',
        'COMPLETED': 'Terima kasih telah menyelesaikan campaign ini!'
      };
      return statusDescriptions[status] || 'Status campaign sedang diproses.';
    },
    
    formatDateRange(startDate, endDate) {
      if (!startDate || !endDate) return '';
      const start = new Date(startDate).toLocaleDateString('id-ID', { 
        day: 'numeric', 
        month: 'short', 
        year: 'numeric' 
      });
      const end = new Date(endDate).toLocaleDateString('id-ID', { 
        day: 'numeric', 
        month: 'short', 
        year: 'numeric' 
      });
      return `${start} - ${end}`;
    },
    
    goBack() {
      this.$router.go(-1);
    },
    
    goToCampaignHistory() {
      this.$router.push("/user/campaign-history");
    },
    
    fetchUserData() {
      const userDatas = this.$getUserInfo();
      this.detailUser = userDatas.sub;
    },
    
    success(message) {
      const Toast = this.$swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
          toast.addEventListener("mouseenter", this.$swal.stopTimer);
          toast.addEventListener("mouseleave", this.$swal.resumeTimer);
        },
      });
      Toast.fire({
        icon: "success",
        title: message,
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
    this.fetchUserData();
    this.loadCampaignDetail();
  }
};
</script>

<style scoped>
/* ========================================= */
/* CAMPAIGN DETAIL SECTION                   */
/* ========================================= */
.campaign-detail-section {
  padding: 24px 32px;
  margin: 0 auto 32px auto;
  background: white;
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  max-width: 1200px;
  width: calc(100% - 64px);
}

.campaign-header {
  display: flex;
  gap: 32px;
  align-items: flex-start;
}

.campaign-image-container {
  width: 400px;
  height: 300px;
  border-radius: 12px;
  overflow: hidden;
  flex-shrink: 0;
}

.campaign-main-image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.campaign-info {
  flex: 1;
}

.campaign-category {
  background: #F2994A;
  color: white;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 600;
  display: inline-block;
  margin-bottom: 12px;
}

.campaign-title {
  font-size: 2rem;
  font-weight: 700;
  color: #1F2937;
  margin: 0 0 24px 0;
  line-height: 1.2;
}

.campaign-details-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.detail-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px 20px;
  background: #F8F9FA;
  border-radius: 12px;
  cursor: pointer;
  transition: all 0.3s ease;
  border: 2px solid transparent;
}

.detail-item:hover {
  background: #E5F3FF;
  border-color: #4A90E2;
}

.detail-label {
  font-size: 1rem;
  font-weight: 600;
  color: #374151;
}

.detail-icon {
  color: #F2994A;
  font-size: 1.2rem;
  transition: transform 0.3s ease;
}

.detail-icon .rotated {
  transform: rotate(90deg);
}

/* ========================================= */
/* CONTENT SECTIONS                           */
/* ========================================= */
.content-section {
  padding: 0 32px;
  margin: 0 auto 32px auto;
  max-width: 1200px;
  width: calc(100% - 64px);
}

.content-card {
  background: white;
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
  overflow: hidden;
  border-left: 4px solid #F2994A;
}

.content-title {
  background: #F8F9FA;
  padding: 20px 24px;
  margin: 0;
  font-size: 1.2rem;
  font-weight: 700;
  color: #1F2937;
  border-bottom: 1px solid #E5E7EB;
}

.content-body {
  padding: 24px;
}

.task-info {
  margin-bottom: 24px;
}

.info-row {
  display: flex;
  justify-content: space-between;
  padding: 12px 0;
  border-bottom: 1px solid #F3F4F6;
}

.info-row:last-child {
  border-bottom: none;
}

.info-label {
  font-weight: 600;
  color: #374151;
}

.info-value {
  color: #6B7280;
  text-align: right;
}

.sow-content h4 {
  font-size: 1.1rem;
  font-weight: 700;
  color: #1F2937;
  margin: 0 0 12px 0;
}

.benefits-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
}

.benefit-card {
  display: flex;
  align-items: center;
  gap: 16px;
  padding: 20px;
  background: linear-gradient(135deg, #4A90E2 0%, #357ABD 100%);
  border-radius: 12px;
  color: white;
}

.benefit-icon {
  width: 48px;
  height: 48px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
}

.benefit-value {
  font-size: 1.5rem;
  font-weight: 700;
  line-height: 1;
}

.benefit-label {
  font-size: 0.9rem;
  opacity: 0.9;
}

/* ========================================= */
/* STATUS SECTION                             */
/* ========================================= */
.status-section {
  padding: 0 32px;
  margin: 0 auto 32px auto;
  max-width: 1200px;
  width: calc(100% - 64px);
}

.status-card {
  display: flex;
  align-items: center;
  gap: 20px;
  padding: 24px;
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.status-pending {
  background: linear-gradient(135deg, #F59E0B 0%, #F97316 100%);
  color: white;
}

.status-approved {
  background: linear-gradient(135deg, #10B981 0%, #059669 100%);
  color: white;
}

.status-rejected {
  background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);
  color: white;
}

.status-completed {
  background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);
  color: white;
}

.status-icon {
  width: 60px;
  height: 60px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2rem;
  flex-shrink: 0;
}

.status-title {
  font-size: 1.3rem;
  font-weight: 700;
  margin: 0 0 8px 0;
}

.status-description {
  margin: 0;
  opacity: 0.9;
}

/* ========================================= */
/* ACTION SECTION                             */
/* ========================================= */
.action-section {
  padding: 0 32px;
  margin: 0 auto 32px auto;
  max-width: 1200px;
  width: calc(100% - 64px);
}

.registration-section {
  background: white;
  padding: 24px;
  border-radius: 16px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.terms-checkbox {
  margin-bottom: 20px;
}

.checkbox-label {
  display: flex;
  align-items: center;
  gap: 12px;
  cursor: pointer;
  font-size: 0.9rem;
  color: #374151;
}

.checkbox-label input[type="checkbox"] {
  width: 18px;
  height: 18px;
  accent-color: #F2994A;
}

.register-button {
  width: 100%;
  background: #4A90E2;
  color: white;
  border: none;
  padding: 16px 24px;
  border-radius: 12px;
  font-size: 1.1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.register-button:hover:not(:disabled) {
  background: #357ABD;
  transform: translateY(-2px);
}

.register-button:disabled {
  background: #9CA3AF;
  cursor: not-allowed;
}

.whatsapp-button {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  width: 100%;
  background: #25D366;
  color: white;
  text-decoration: none;
  padding: 16px 24px;
  border-radius: 12px;
  font-size: 1.1rem;
  font-weight: 600;
  transition: all 0.3s ease;
}

.whatsapp-button:hover {
  background: #128C7E;
  transform: translateY(-2px);
  color: white;
  text-decoration: none;
}

.status-button {
  width: 100%;
  background: #F2994A;
  color: white;
  border: none;
  padding: 16px 24px;
  border-radius: 12px;
  font-size: 1.1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.status-button:hover {
  background: #e0874a;
  transform: translateY(-2px);
}

/* ========================================= */
/* MOBILE RESPONSIVE STYLES                  */
/* ========================================= */
@media (max-width: 768px) {
  .campaign-detail-section,
  .content-section,
  .status-section,
  .action-section {
    width: calc(100% - 40px);
    margin: 0 20px 24px 20px;
    padding: 16px;
  }
  
  .campaign-header {
    flex-direction: column;
    gap: 20px;
  }
  
  .campaign-image-container {
    width: 100%;
    height: 200px;
  }
  
  .campaign-title {
    font-size: 1.5rem;
  }
  
  .detail-item {
    padding: 12px 16px;
  }
  
  .content-title {
    padding: 16px 20px;
    font-size: 1.1rem;
  }
  
  .content-body {
    padding: 20px;
  }
  
  .info-row {
    flex-direction: column;
    gap: 4px;
    align-items: flex-start;
  }
  
  .info-value {
    text-align: left;
  }
  
  .benefits-grid {
    grid-template-columns: 1fr;
  }
  
  .status-card {
    flex-direction: column;
    text-align: center;
    gap: 16px;
  }
  
  .status-title {
    font-size: 1.2rem;
  }
}
</style>