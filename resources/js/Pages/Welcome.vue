<template>
  <div class="welcome-section">
    <div class="background-overlay"></div>
    <div class="content-wrapper">
      <div class="icon-group top-left">
        <span class="icon rocket">🚀</span>
      </div>
      
      <div class="main-text-box">
        <h1 class="glitch-text">nanti disini bakal jadi welcomenyaa</h1>
        <p class="subtitle">Explore the new interface. We're getting things ready for you.</p>
      </div>

      <div class="icon-group bottom-right">
        <span class="icon gear">⚙️</span>
      </div>
    </div>
  </div>
</template>

<script setup>
// Belum ada logika khusus, siap untuk pengembangan selanjutnya.
</script>

<style scoped>
/* Styling Utama dengan Tema Dark Mode Futuristik */
.welcome-section {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  background: radial-gradient(circle at center, #1a1a2e 0%, #0d0d15 100%);
  color: #fff;
  font-family: 'Poppins', sans-serif; /* Pastikan font ini terinstal atau gunakan sans-serif standar */
  position: relative;
  overflow: hidden;
  margin: 0;
  padding: 20px;
}

/* Overlay Latar Belakang untuk Kedalaman */
.background-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: repeating-linear-gradient(
    45deg,
    rgba(255, 255, 255, 0.03) 0px,
    rgba(255, 255, 255, 0.03) 1px,
    transparent 1px,
    transparent 10px
  );
  opacity: 0.5;
  z-index: 1;
}

/* Wrapper Konten */
.content-wrapper {
  position: relative;
  z-index: 2;
  text-align: center;
  max-width: 800px;
}

/* Styling Teks Utama dengan Efek Neon */
.glitch-text {
  font-size: 3rem;
  font-weight: 700;
  background: linear-gradient(90deg, #00f2fe, #4facfe, #ff00c8, #ff0081);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
  animation: neon-glow 3s linear infinite;
  text-shadow: 0 0 10px rgba(79, 172, 254, 0.5),
               0 0 20px rgba(255, 0, 129, 0.3);
  margin-bottom: 10px;
}

.subtitle {
  font-size: 1.2rem;
  color: rgba(255, 255, 255, 0.7);
  font-weight: 300;
}

/* Ornamen Ikon */
.icon-group {
  position: absolute;
  opacity: 0.6;
}

.icon-group.top-left {
  top: -60px;
  left: -80px;
}

.icon-group.bottom-right {
  bottom: -60px;
  right: -80px;
}

.icon {
  font-size: 2.5rem;
  filter: drop-shadow(0 0 5px rgba(0, 242, 254, 0.8));
}

/* Animasi untuk Efek Glow */
@keyframes neon-glow {
  0%, 100% {
    filter: hue-rotate(0deg);
  }
  50% {
    filter: hue-rotate(15deg);
  }
}

/* Responsivitas untuk Layar Kecil */
@media (max-width: 768px) {
  .glitch-text {
    font-size: 2rem;
  }
  .subtitle {
    font-size: 1rem;
  }
  .icon {
    font-size: 2rem;
  }
}
</style>