<template>
  <div class="sponsor-carousel-section">
    <div class="sponsor-carousel-wrapper" ref="container">
      <div 
        class="sponsor-track" 
        :style="{ 
          transform: `translateX(${translateX}px)`,
          transition: `transform ${transitionDuration}s linear` 
        }"
      >
        <div 
          v-for="(sponsor, index) in sponsors" 
          :key="`real-${index}`"
          class="sponsor-item"
          :style="{ width: itemWidth + 'px' }"
        >
          <div class="sponsor-logo-container">
            <img :src="sponsor.image || sponsor.link" :alt="sponsor.title" class="sponsor-logo" @load="handleImageLoad"/>
          </div>
        </div>

        <div 
          v-for="(sponsor, index) in sponsors" 
          :key="`dup-${index}`"
          class="sponsor-item"
          :style="{ width: itemWidth + 'px' }"
        >
          <div class="sponsor-logo-container">
            <img :src="sponsor.image || sponsor.link" :alt="sponsor.title" class="sponsor-logo" />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "SponsorCarousel",
  data() {
    return {
      sponsors: [],
      translateX: 0,
      itemWidth: 0,
      currentIndex: 0,
      transitionDuration: 0.8,
      autoplayInterval: null,
      isLoading: true
    }
  },
  methods: {
    calculateWidth() {
      const container = this.$refs.container;
      if (container) {
        const containerWidth = container.offsetWidth;
        // More conservative approach for mobile
        let visibleItems;
        if (window.innerWidth <= 480) {
          visibleItems = 1; // Show 1.5 items on very small screens
        } else if (window.innerWidth <= 768) {
          visibleItems = 1; // Show 2.5 items on mobile
        } else if (window.innerWidth <= 1024) {
          visibleItems = 4; // Show 4 items on tablet
        } else {
          visibleItems = 5; // Show 5 items on desktop
        }
        
        this.itemWidth = containerWidth / visibleItems;
        // Reset position on resize
        this.translateX = -(this.currentIndex * this.itemWidth);
      }
    },
    
    startAutoPlay() {
      this.autoplayInterval = setInterval(() => {
        this.nextSlide();
      }, 3000); // Change slide every 3 seconds
    },

    nextSlide() {
      this.currentIndex++;
      this.transitionDuration = 0.8;
      this.translateX = -(this.currentIndex * this.itemWidth);

      // If we reach the end of the first set, snap back to beginning
      if (this.currentIndex >= this.sponsors.length) {
        setTimeout(() => {
          this.transitionDuration = 0; // Disable animation
          this.currentIndex = 0;
          this.translateX = 0;
        }, 800); // Match transition duration
      }
    },

    async loadSponsors() {
      // Your existing API logic here
      // For this example, I'll use your static fallback
      this.sponsors = [
        { title: 'Isntree', image: require('@/assets/isntree.svg') },
        { title: 'Laneige', image: require('@/assets/laneige.svg') },
        { title: 'Aestura', image: require('@/assets/aestura.svg') },
        { title: 'Isntree', image: require('@/assets/isntree.svg') },
        { title: 'Laneige', image: require('@/assets/laneige.svg') },
        { title: 'Aestura', image: require('@/assets/aestura.svg') }
      ];
      this.$nextTick(() => {
        this.calculateWidth();
        this.startAutoPlay();
      });
    },

    handleImageLoad(event) {
      event.target.style.opacity = '1';
    }
  },
  mounted() {
    this.loadSponsors();
    window.addEventListener('resize', this.calculateWidth);
  },
  beforeDestroy() {
    clearInterval(this.autoplayInterval);
    window.removeEventListener('resize', this.calculateWidth);
  }
};
</script>

<style scoped>
.sponsor-carousel-section {
  width: 100%;
  background: transparent;
  overflow: hidden; /* Prevent horizontal overflow */
}

.sponsor-carousel-wrapper {
  max-width: 1200px;
  margin: 0 auto;
  overflow: hidden; /* Hide the duplicate items */
  position: relative;
  width: 100%;
  box-sizing: border-box; /* Include padding in width calculation */
}

.sponsor-track {
  display: flex;
  align-items: center;
  width: max-content; /* Allow track to be as wide as all items */
}

.sponsor-item {
  flex-shrink: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 0 10px; /* Reduced padding */
  box-sizing: border-box;
}

.sponsor-logo-container {
  width: 100%;
  height: 80px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.sponsor-logo {
  max-width: 120px;
  max-height: 60px;
  scale: 1.5;
  object-fit: contain;
  opacity: 0.7;
  transition: opacity 0.3s;
}

.sponsor-logo:hover {
  opacity: 1;
}

@media (max-width: 768px) {
  .sponsor-carousel-wrapper {
    max-width: 100%;
    padding: 0 5px; /* Reduced padding */
  }
  
  .sponsor-item {
    padding: 0 5px; /* Reduced padding */
  }
  
  .sponsor-logo-container {
    height: 50px;
  }
}

@media (max-width: 480px) {
  .sponsor-carousel-wrapper {
    padding: 0 2px; /* Minimal padding */
  }
  
  .sponsor-item {
    padding: 0 2px; /* Minimal padding */
  }
  
  .sponsor-logo-container {
    height: 40px;
  }
}
</style>