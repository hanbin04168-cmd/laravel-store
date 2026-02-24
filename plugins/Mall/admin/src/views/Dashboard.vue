<template>
  <section>
    <h2>商城看板</h2>
    <pre>{{ data }}</pre>
  </section>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { fetchDashboard } from '../api/mall'

const data = ref({})

onMounted(async () => {
  data.value = await fetchDashboard()
})
</script>
