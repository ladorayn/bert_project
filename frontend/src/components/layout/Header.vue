<template>
  <header class="header-nav">
    <div class="nav-container">
      <div class="nav-logo">
        <router-link to="/new">
          <img src="@/assets/berts-logo-header.png" alt="BERT Points" class="logo-img" />
        </router-link>
      </div>
      <nav class="nav-menu">
        <router-link to="/new" class="nav-link" :class="{ active: $route.path === '/new' }">
          Beranda
        </router-link>
        <router-link to="/komunitas" class="nav-link" :class="{ active: $route.path === '/komunitas' }">
          Komunitas Kami
        </router-link>
        <router-link to="/benefit" class="nav-link" :class="{ active: $route.path === '/benefit' }">
          Benefit BERT Points
        </router-link>
      </nav>
      <div class="nav-auth">
        <bert-button variant="primary" size="md" @click="goToLogin">
          Masuk
        </bert-button>
      </div>
    </div>
  </header>
</template>

<script>
import BertButton from '../ui/Button.vue'

export default {
  name: 'AppHeader',
  components: {
    BertButton
  },
  methods: {
    goToLogin() {
      this.$router.push('/login')
    }
  }
}
</script>

<style scoped>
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
  color: var(--text-dark-grey);
  font-weight: var(--font-medium);
  font-size: var(--text-base);
  transition: color var(--transition-base);
  border-bottom: 2px solid transparent;
  padding-bottom: 4px;
}

.nav-link:hover,
.nav-link.active {
  color: var(--yellow-main);
  border-bottom-color: var(--yellow-main);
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
}
</style>