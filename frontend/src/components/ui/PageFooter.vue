<template>
  <div class="page-footer">
    <!-- Sponsors Section (optional) -->
    <section v-if="showSponsors" class="sponsors-section">
      <div class="section-container">
        <div class="section-header-center">
          <h2 class="section-title-white">{{ sponsorTitle }}</h2>
        </div>
        <div class="sponsors-grid">
            <img src="@/assets/isntree.svg"/>
            <img src="@/assets/laneige.svg"/>
            <img src="@/assets/aestura.svg"/>
            <img src="@/assets/isntree.svg"/>
            <img src="@/assets/laneige.svg"/>
            <img src="@/assets/aestura.svg"/>
          </div>
      </div>
    </section>

    <!-- Copyright Footer -->
    <footer class="auth-footer">
      <div class="footer-content">
        <p>{{ copyrightText }}</p>
      </div>
    </footer>
  </div>
</template>

<script>
export default {
  name: "AppPageFooter",
  props: {
    showSponsors: {
      type: Boolean,
      default: true
    },
    sponsorTitle: {
      type: String,
      default: "Sponsor Hadiah Bert Points"
    },
    sponsors: {
      type: Array,
      default: () => [
        {
          id: 1,
          name: "IsyTree",
          logo: "@/assets/isntree.svg"
        },
        {
          id: 2,
          name: "LANEIGE",
          logo: require("@/assets/laneige.svg")
        },
        {
          id: 3,
          name: "AESTURA",
          logo: require("@/assets/aestura.svg")
        },
        {
          id: 4,
          name: "IsyTree",
          logo: require("@/assets/isntree.svg")
        },
        {
          id: 5,
          name: "LANEIGE",
          logo: require("@/assets/laneige.svg"),
        },
        {
          id: 6,
          name: "AESTURA",
          logo: require("@/assets/aestura.svg"),
        }
      ]
    },
    copyrightText: {
      type: String,
      default: "© Copyright 2025 Bert Solution All rights reserved."
    }
  }
};
</script>

<style scoped>
.page-footer {
  width: 100%;
}

/* ========================================= */
/* SPONSORS SECTION                           */
/* ========================================= */
.sponsors-section {
  background: #4A90E2;
  padding: 2.5rem 2rem;
  color: white;
  text-align: center;
}

.section-header-center {
  margin-bottom: 2rem;
}

.section-title-white {
  color: white;
  font-weight: 700;
  margin: 0;
  font-size: 2rem;
}

.sponsors-grid {
  display: flex;
  justify-content: center;
  gap: 2rem;
  flex-wrap: wrap;
  align-items: center;
}

.sponsor-item {
  opacity: 0.9;
  transition: opacity 0.3s ease, transform 0.3s ease;
}

.sponsor-item:hover {
  opacity: 1;
  transform: translateY(-2px);
}

.sponsor-item img {
  height: 40px;
  width: auto;
  filter: brightness(0) invert(1);
}

/* ========================================= */
/* COPYRIGHT FOOTER                           */
/* ========================================= */
.auth-footer {
  background: #2c3e50;
  color: white;
  padding: 1rem 0;
  text-align: center;
}

.footer-content p {
  margin: 0;
  font-size: 0.9rem;
}

/* ========================================= */
/* MOBILE RESPONSIVE STYLES                  */
/* ========================================= */
@media (max-width: 768px) {
  .sponsors-section {
    padding: 2rem 1rem;
  }

  .section-title-white {
    font-size: 1.5rem;
    margin-bottom: 1.5rem;
  }

  .sponsors-grid {
    gap: 1.5rem;
  }

  .sponsor-item img {
    height: 24px;
  }

  .footer-content p {
    font-size: 0.8rem;
    padding: 0 1rem;
  }
}
</style>