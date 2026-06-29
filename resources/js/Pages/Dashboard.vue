<template>
  <div class="dashboard-layout">
    <!-- Sidebar Dummy -->
    <aside class="sidebar skeleton-box"></aside>

    <!-- Main Content -->
    <main class="main-content">
      <!-- Header Dummy -->
      <header class="header skeleton-box"></header>

      <!-- Dashboard Widgets (Lazy Loading / Skeleton) -->
      <div class="widget-grid">
        <div class="widget skeleton-box"></div>
        <div class="widget skeleton-box"></div>
        <div class="widget skeleton-box"></div>
        <div class="widget-large skeleton-box"></div>
      </div>
    </main>

    <!-- Maintenance Modal / Proyek Gedung -->
    <Transition name="fade">
      <div v-if="showModal" class="modal-overlay">
        <div class="modal-card">
          <div class="construction-tape tape-top"></div>
          
          <div class="modal-body">
            <span class="icon-crane">🏗️</span>
            <h2 class="modal-title">Sedang Dalam Pembangunan</h2>
            <p class="modal-text">
              Dashboard ini masih dalam tahap konstruksi. Tukang coding kami sedang menyusun batu bata data dan ngecor logika backend. 
              <br><br>
              Silakan kembali lagi nanti! 🚧
            </p>
            <button @click="closeModal" class="btn-acknowledge">
              Siap, Mandor!
            </button>
          </div>

          <div class="construction-tape tape-bottom"></div>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

// State untuk mengontrol kemunculan modal
const showModal = ref(false);

// Munculkan modal otomatis setelah 1 detik biar efek loadingnya kelihatan dulu
onMounted(() => {
  setTimeout(() => {
    showModal.value = true;
  }, 1000);
});

const closeModal = () => {
  showModal.value = false;
};
</script>

<style scoped>
/* --- Layout Dasar Dashboard --- */
.dashboard-layout {
  display: flex;
  min-height: 100vh;
  background-color: #0d1117; /* Dark theme ala GitHub */
  padding: 20px;
  gap: 20px;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  overflow: hidden;
}

.sidebar {
  width: 250px;
  border-radius: 12px;
  display: none; /* Sembunyikan di mobile */
}

.main-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.header {
  height: 60px;
  border-radius: 12px;
}

.widget-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
}

.widget {
  height: 150px;
  border-radius: 12px;
}

.widget-large {
  grid-column: 1 / -1;
  height: 300px;
  border-radius: 12px;
}

@media (min-width: 768px) {
  .sidebar {
    display: block;
  }
}

/* --- Efek Skeleton Loading (Lazy Load) --- */
.skeleton-box {
  background: #161b22;
  position: relative;
  overflow: hidden;
}

.skeleton-box::after {
  content: "";
  position: absolute;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
  background: linear-gradient(
    90deg,
    rgba(255, 255, 255, 0) 0%,
    rgba(255, 255, 255, 0.05) 50%,
    rgba(255, 255, 255, 0) 100%
  );
  animation: shimmer 2s infinite;
}

@keyframes shimmer {
  0% { transform: translateX(-100%); }
  100% { transform: translateX(100%); }
}

/* --- Modal Maintenance (Proyek Gedung) --- */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(0, 0, 0, 0.7);
  backdrop-filter: blur(5px);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-card {
  background: #1e2430;
  width: 90%;
  max-width: 450px;
  border-radius: 16px;
  position: relative;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
  border: 1px solid #30363d;
}

.modal-body {
  padding: 40px 30px;
  text-align: center;
  color: #c9d1d9;
}

.icon-crane {
  font-size: 4rem;
  display: block;
  margin-bottom: 15px;
  animation: swing 3s ease-in-out infinite;
  transform-origin: top center;
}

.modal-title {
  color: #ffcc00; /* Warna kuning peringatan */
  font-size: 1.5rem;
  margin-bottom: 10px;
  font-weight: bold;
}

.modal-text {
  font-size: 0.95rem;
  line-height: 1.6;
  margin-bottom: 25px;
}

.btn-acknowledge {
  background: #ffcc00;
  color: #000;
  border: none;
  padding: 10px 25px;
  font-size: 1rem;
  font-weight: bold;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-acknowledge:hover {
  background: #e6b800;
  transform: scale(1.05);
}

/* Aksesoris Pita Konstruksi */
.construction-tape {
  height: 15px;
  width: 100%;
  background: repeating-linear-gradient(
    45deg,
    #ffcc00,
    #ffcc00 10px,
    #000000 10px,
    #000000 20px
  );
}

/* Transisi Vue untuk Modal */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.5s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/* Animasi untuk Crane */
@keyframes swing {
  0%, 100% { transform: rotate(-5deg); }
  50% { transform: rotate(5deg); }
}
</style>