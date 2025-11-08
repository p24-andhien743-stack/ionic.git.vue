<template>
  <div class="card">
    <div class="header">
      <div class="icon">
        <slot name="icon">🎓</slot>
      </div>
      <div>
        <h3>{{ title }}</h3>
        <p class="subtitle">{{ subtitle }}</p>
      </div>
    </div>
    <p class="desc">{{ description }}</p>
    <div class="skills">
      <span v-for="(skill, index) in skills" :key="index" class="skill">
        {{ skill }}
      </span>
    </div>
    <button @click="$emit('detail-click')">
      Lihat Detail
    </button>
  </div>
</template>

<script>
export default {
  props: {
    title: String,
    subtitle: String,
    description: String,
    skills: Array
  },
  emits: ['detail-click']
}
</script>

<style scoped>
.card {
  background: white;
  padding: 16px;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 12px;
}

.icon {
  width: 36px;
  height: 36px;
  background: #4facfe;
  border-radius: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
}

h3 {
  margin: 0;
  font-size: 1.1rem;
  color: #2c3e50;
}

.subtitle {
  margin: 0;
  font-size: 0.8rem;
  color: #7f8c8d;
}

.desc {
  color: #7f8c8d;
  margin-bottom: 12px;
  font-size: 0.9rem;
}

.skills {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  margin-bottom: 12px;
}

.skill {
  background: #e3f2fd;
  color: #1976d2;
  padding: 4px 8px;
  border-radius: 10px;
  font-size: 0.75rem;
}

button {
  width: 100%;
  padding: 8px;
  background: #4facfe;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

button:hover {
  background: #00f2fe;
}
</style>