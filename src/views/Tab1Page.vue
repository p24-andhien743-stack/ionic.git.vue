<template>
  <ion-page>
    <ion-header>
      <ion-toolbar style="--background: #b388eb; color: white;">
        <ion-title>📄 Data API</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content class="ion-padding" style="--background: #f5f0fa;">
      <h2 class="judul">Data Posts</h2>

      <div v-if="loading" class="ion-text-center ion-padding">
        <ion-spinner name="crescent"></ion-spinner>
        <p>Memuat data dari API...</p>
      </div>

      <ion-card v-for="post in posts" :key="post.id" class="post-card">
        <ion-card-header>
          <ion-card-title>{{ post.title }}</ion-card-title>
        </ion-card-header>
        <ion-card-content>
          <p>{{ post.body }}</p>
        </ion-card-content>
      </ion-card>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import {
  IonPage,
  IonHeader,
  IonToolbar,
  IonTitle,
  IonContent,
  IonCard,
  IonCardHeader,
  IonCardTitle,
  IonCardContent,
  IonSpinner
} from '@ionic/vue'

const posts = ref([])
const loading = ref(false)

const loadData = async () => {
  loading.value = true
  try {
    const res = await fetch('https://jsonplaceholder.typicode.com/posts?_limit=5')
    posts.value = await res.json()
  } catch (err) {
    console.error('Gagal memuat data')
  }
  loading.value = false
}

onMounted(loadData)
</script>

<style scoped>
.judul {
  text-align: center;
  color: #6a4c93;
  font-weight: 600;
  margin-bottom: 16px;
}

.post-card {
  border-radius: 16px;
  background: linear-gradient(135deg, #ffffff 0%, #f2e9fb 100%);
  box-shadow: 0 4px 12px rgba(106, 76, 147, 0.15);
  margin-bottom: 16px;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.post-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 14px rgba(106, 76, 147, 0.25);
}

ion-card-title {
  color: #4a2e70;
  font-size: 1.1rem;
}

p {
  color: #5c5c5c;
  margin: 4px 0;
}
</style>
