<template>
  <ion-page>
    <ion-header>
      <ion-toolbar style="--background: #b388eb; color: white;">
        <ion-title>📚 Daftar Buku</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content class="ion-padding" style="--background: #f5f0fa;">
      <h2 class="judul">Koleksi Buku Perpustakaan</h2>

      <ion-card
        v-for="buku in daftarBuku"
        :key="buku.id"
        class="buku-card"
      >
        <ion-card-header>
          <ion-card-title>{{ buku.judul }}</ion-card-title>
          <ion-card-subtitle>Penulis: {{ buku.penulis }}</ion-card-subtitle>
        </ion-card-header>

        <ion-card-content>
          <p>Genre: {{ buku.genre }}</p>
          <p>Tahun: {{ buku.tahun }}</p>

          <ion-chip
            :color="buku.status === 'Tersedia' ? 'success' : 'medium'"
            class="status-chip"
          >
            <ion-label>{{ buku.status }}</ion-label>
          </ion-chip>
        </ion-card-content>
      </ion-card>
    </ion-content>

    <!-- FOOTER -->
    <ion-footer>
      <ion-toolbar style="--background: #f5f0fa;">
        <ion-button expand="block" color="danger" @click="logout" class="logout-btn">
          Logout
        </ion-button>
      </ion-toolbar>
    </ion-footer>
  </ion-page>
</template>

<script setup>
import {
  IonPage,
  IonHeader,
  IonToolbar,
  IonTitle,
  IonContent,
  IonFooter,
  IonCard,
  IonCardHeader,
  IonCardTitle,
  IonCardSubtitle,
  IonCardContent,
  IonChip,
  IonLabel,
  IonButton
} from '@ionic/vue'
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const daftarBuku = ref([
  { id: 1, judul: 'Laskar Pelangi', penulis: 'Andrea Hirata', genre: 'Inspiratif', tahun: 2005, status: 'Tersedia' },
  { id: 2, judul: 'Filosofi Kopi', penulis: 'Dee Lestari', genre: 'Fiksi', tahun: 2006, status: 'Tersedia' },
  { id: 3, judul: 'Bumi Manusia', penulis: 'Pramoedya A. Toer', genre: 'Sejarah', tahun: 1980, status: 'Dipinjam' }
])

function logout() {
  localStorage.removeItem("loginToken")
  router.push('/login')
}
</script>

<style scoped>
.judul {
  text-align: center;
  color: #6a4c93;
  font-weight: 600;
  margin-bottom: 16px;
}

.logout-btn {
  margin: 12px;
  border-radius: 12px;
}

.buku-card {
  border-radius: 16px;
  background: linear-gradient(135deg, #ffffff 0%, #f2e9fb 100%);
  box-shadow: 0 4px 12px rgba(106, 76, 147, 0.15);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  margin-bottom: 14px;
}

.buku-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 14px rgba(106, 76, 147, 0.25);
}

ion-card-title {
  color: #4a2e70;
  font-size: 1.2rem;
}

ion-card-subtitle {
  color: #8c75b5;
}

.status-chip {
  margin-top: 8px;
  font-weight: 500;
}

p {
  margin: 4px 0;
  color: #5c5c5c;
}
</style>
