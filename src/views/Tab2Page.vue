<template>
  <ion-page>
    <ion-header>
      <ion-toolbar style="--background: #b388eb; color: white;">
        <ion-title>📄 Posts</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content class="ion-padding" style="--background: #f5f0fa;">
      <!-- Form Tambah Post -->
      <ion-card class="ion-margin-bottom form-card">
        <ion-card-header>
          <ion-card-title>Tambah Post Baru</ion-card-title>
        </ion-card-header>
        <ion-card-content>
          <ion-input
            v-model="newPostTitle"
            placeholder="Post title"
            class="input-field"
          ></ion-input>
          <ion-textarea
            v-model="newPostBody"
            placeholder="Post body"
            class="input-field"
          ></ion-textarea>
          <ion-button expand="full" color="primary" @click="addPost">
            Add Post
          </ion-button>
        </ion-card-content>
      </ion-card>

      <!-- List Posts -->
      <ion-card v-for="post in posts" :key="post.id" class="post-card">
        <ion-card-header>
          <ion-card-title>
            <div v-if="editId !== post.id">{{ post.title }}</div>
            <ion-input v-else v-model="editTitle"></ion-input>
          </ion-card-title>
        </ion-card-header>
        <ion-card-content>
          <div v-if="editId !== post.id">{{ post.body }}</div>
          <ion-textarea v-else v-model="editBody"></ion-textarea>

          <div class="action-buttons">
            <ion-button
              size="small"
              color="primary"
              v-if="editId !== post.id"
              @click="startEdit(post)"
            >
              Edit
            </ion-button>
            <ion-button
              size="small"
              color="success"
              v-else
              @click="saveEdit(post)"
            >
              Save
            </ion-button>
            <ion-button
              size="small"
              color="medium"
              v-if="editId === post.id"
              @click="cancelEdit()"
            >
              Cancel
            </ion-button>
            <ion-button
              size="small"
              color="danger"
              @click="deletePost(post.id)"
            >
              Delete
            </ion-button>
          </div>
        </ion-card-content>
      </ion-card>
    </ion-content>
  </ion-page>
</template>

<script>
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
  IonButton,
  IonInput,
  IonTextarea,
} from "@ionic/vue";

import api from "../api.js"; // <- gunakan instance axios dengan token

export default {
  components: {
    IonPage,
    IonHeader,
    IonToolbar,
    IonTitle,
    IonContent,
    IonCard,
    IonCardHeader,
    IonCardTitle,
    IonCardContent,
    IonButton,
    IonInput,
    IonTextarea,
  },
  data() {
    return {
      posts: [],
      newPostTitle: "",
      newPostBody: "",
      editId: null,
      editTitle: "",
      editBody: "",
    };
  },
  mounted() {
    this.loadPosts();
  },
  methods: {
    // ================= GET POSTS =================
    async loadPosts() {
      try {
        const res = await api.get();
        this.posts = res.data;
      } catch (err) {
        console.error("Error loading posts:", err);
        if (err.response && err.response.status === 401) {
          alert("Unauthorized! Token invalid atau tidak disertakan.");
        }
      }
    },

    // ================= ADD POST =================
    async addPost() {
      if (!this.newPostTitle || !this.newPostBody) return;

      try {
        const res = await api.post("", {
          title: this.newPostTitle,
          body: this.newPostBody,
        });
        this.posts.unshift(res.data);
        this.newPostTitle = "";
        this.newPostBody = "";
      } catch (err) {
        console.error("Error adding post:", err);
        if (err.response && err.response.status === 401) {
          alert("Unauthorized! Token invalid atau tidak disertakan.");
        }
      }
    },

    // ================= EDIT POST =================
    startEdit(post) {
      this.editId = post.id;
      this.editTitle = post.title;
      this.editBody = post.body;
    },
    cancelEdit() {
      this.editId = null;
      this.editTitle = "";
      this.editBody = "";
    },
    async saveEdit(post) {
      try {
        await api.put(`?id=${post.id}`, {
          title: this.editTitle,
          body: this.editBody,
        });

        post.title = this.editTitle;
        post.body = this.editBody;

        this.cancelEdit();
      } catch (err) {
        console.error("Error updating post:", err);
        if (err.response && err.response.status === 401) {
          alert("Unauthorized! Token invalid atau tidak disertakan.");
        }
      }
    },

    // ================= DELETE POST =================
    async deletePost(id) {
      try {
        await api.delete(`?id=${id}`);
        this.posts = this.posts.filter((p) => p.id !== id);
      } catch (err) {
        console.error("Error deleting post:", err);
        if (err.response && err.response.status === 401) {
          alert("Unauthorized! Token invalid atau tidak disertakan.");
        }
      }
    },
  },
};
</script>

<style scoped>
.form-card {
  border-radius: 16px;
  background: linear-gradient(135deg, #ffffff 0%, #f2e9fb 100%);
  box-shadow: 0 4px 12px rgba(106, 76, 147, 0.15);
  margin-bottom: 16px;
}

.input-field {
  margin-bottom: 8px;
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
  margin-bottom: 6px;
}

ion-card-content div,
ion-card-content p {
  color: #5c5c5c;
}

.action-buttons {
  margin-top: 8px;
  display: flex;
  gap: 6px;
}
</style>
