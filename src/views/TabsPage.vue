<template>
  <ion-page>
    <ion-tabs>

      <ion-router-outlet />

      <ion-tab-bar slot="bottom" style="--background: #f5f0fa;">
        <ion-tab-button tab="tab1" href="/tabs/tab1">
          <ion-icon :icon="cloudOutline" />
          <ion-label>API</ion-label>
        </ion-tab-button>

        <ion-tab-button tab="tab2" href="/tabs/tab2">
          <ion-icon :icon="createOutline" />
          <ion-label>CRUD</ion-label>
        </ion-tab-button>

        <ion-tab-button tab="tab3" href="/tabs/tab3">
          <ion-icon :icon="bookOutline" />
          <ion-label>Buku</ion-label>
        </ion-tab-button>
      </ion-tab-bar>

    </ion-tabs>
  </ion-page>
</template>

<script setup lang="ts">
import {
  IonPage,
  IonTabs,
  IonRouterOutlet,
  IonTabBar,
  IonTabButton,
  IonLabel,
  IonIcon
} from '@ionic/vue'

import {
  cloudOutline,
  createOutline,
  bookOutline
} from 'ionicons/icons'
</script>
