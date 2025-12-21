<template>
  <footer class="footer-section">
    <div class="footer-container">
      <div class="footer-content">
        <div class="footer-brand">
          <div class="footer-logo">
            <img src="@/assets/berts-logo-header.png" alt="BERT Points" class="footer-logo-img" />
          </div>
        </div>
        
        <div class="footer-links">
          <div class="footer-column">
            <h4 class="footer-column-title">Links</h4>
            <router-link to="/new" class="footer-link">Beranda</router-link>
            <router-link to="/komunitas" class="footer-link">Komunitas Kami</router-link>
            <router-link to="/benefit" class="footer-link">Benefit Bert Points</router-link>
            <a href="#faq" class="footer-link">FAQ</a>
            <a href="#privacy" class="footer-link">Kebijakan Privasi</a>
          </div>
          
          <div class="footer-column">
            <h4 class="footer-column-title">Partner with us!</h4>
            <div class="footer-contact">
              <a href="https://wa.me/your-number" class="contact-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
              </a>
              <a href="mailto:contact@bertpoints.com" class="contact-item">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                  <polyline points="22,6 12,13 2,6"></polyline>
                </svg>
              </a>
            </div>
          </div>
          
          <div class="footer-column">
            <h4 class="footer-column-title">Find Us</h4>
            <p class="footer-address">
              LEGALO, 16 Office Park Lt. 10 Unit A<br>
              Jl. T. B. Simatupang No. 16 Kebagusan - Pasar Minggu<br>
              Jakarta Selatan, 12560
            </p>
          </div>
        </div>
      </div>
      
      <div class="footer-bottom">
        <p>&copy; Copyright 2025 Bert Solution All rights reserved.</p>
      </div>
    </div>
  </footer>
</template>

<script>
export default {
  name: 'AppFooter'
}
</script>

<style scoped>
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

/* Responsive Design */
@media (max-width: 768px) {
  .footer-content {
    grid-template-columns: 1fr;
    gap: var(--space-8);
  }
  
  .footer-links {
    grid-template-columns: 1fr;
  }
}
</style>