<template>
  <ion-page>
    <ion-header>
      <ion-toolbar style="--background: #b388eb; color: white;">
        <ion-title>🔐 Login</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content class="ion-padding" style="--background: #f5f0fa;">
      <div class="top-container">
        <ion-card class="login-card animate-fade">
          <ion-card-header class="header-text">
            <p class="subjudul">Masuk untuk melanjutkan</p>
            <h2 class="judul">Selamat Datang Kembali 👋</h2>
          </ion-card-header>

          <ion-card-content>
            <ion-input
              v-model="username"
              label="Username"
              label-placement="floating"
              fill="outline"
              placeholder="Masukkan username"
              class="input-field"
            ></ion-input>

            <ion-input
              v-model="password"
              type="password"
              label="Password"
              label-placement="floating"
              fill="outline"
              placeholder="Masukkan password"
              class="input-field"
            ></ion-input>

            <ion-button expand="block" color="primary" @click="login" class="login-btn">
              Login
            </ion-button>

            <p class="register-text">
              Belum punya akun?
              <a @click="$router.push('/register')">Daftar di sini</a>
            </p>
          </ion-card-content>
        </ion-card>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import axios from "axios";
import {
  IonPage,
  IonHeader,
  IonToolbar,
  IonTitle,
  IonContent,
  IonCard,
  IonCardHeader,
  IonCardContent,
  IonInput,
  IonButton,
} from "@ionic/vue";

const router = useRouter();
const username = ref("");
const password = ref("");

const login = async () => {
  if (!username.value || !password.value) {
    alert("Isi username dan password terlebih dahulu!");
    return;
  }

  try {
    const res = await axios.post("http://localhost/JsonPlaceHolder/server/login.php", {
      username: username.value,
      password: password.value,
    });

    if (res.data.success) {
      alert("Login berhasil!");
      localStorage.setItem("loginToken", "1234567890");
      localStorage.setItem("username", username.value);
      router.push("/tabs/tab1");
    } else {
      alert("Login gagal: " + res.data.message);
    }
  } catch (err) {
    alert("Terjadi kesalahan koneksi ke server");
  }
};
</script>

<style scoped>
/* ===== Layout atas ===== */
.top-container {
  display: flex;
  justify-content: center;
  align-items: flex-start;
  margin-top: 60px;
}

/* ===== Card ===== */
.login-card {
  width: 100%;
  max-width: 380px;
  border-radius: 18px;
  background: linear-gradient(135deg, #ffffff 0%, #f3e9fc 100%);
  box-shadow: 0 8px 18px rgba(106, 76, 147, 0.15);
  padding-bottom: 20px;
  animation: fadeIn 0.6s ease;
}

.header-text {
  text-align: center;
  padding-top: 14px;
}

.judul {
  color: #4a2e70;
  font-weight: 700;
  font-size: 1.4rem;
  margin-top: 6px;
}

.subjudul {
  color: #6b5b95;
  font-size: 0.9rem;
  margin-bottom: 4px;
}

/* ===== Input ===== */
.input-field {
  margin-bottom: 16px;
  --highlight-color-focused: #b388eb;
  --border-color: #d2b7f0;
  --border-radius: 12px;
  --background: #fff;
}

/* ===== Tombol ===== */
.login-btn {
  --background: #b388eb;
  --background-hover: #a175eb;
  border-radius: 12px;
  font-weight: 600;
  margin-top: 4px;
  box-shadow: 0 4px 10px rgba(106, 76, 147, 0.2);
}

/* ===== Teks register ===== */
.register-text {
  margin-top: 18px;
  text-align: center;
  color: #5c5c5c;
  font-size: 0.95rem;
}

.register-text a {
  color: #a272e8;
  font-weight: 500;
  text-decoration: none;
}

.register-text a:hover {
  text-decoration: underline;
}

/* ===== Animasi ===== */
.animate-fade {
  animation: fadeIn 0.6s ease;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(15px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>
