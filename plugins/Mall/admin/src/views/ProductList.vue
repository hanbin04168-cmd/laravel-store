<template>
  <section>
    <h2>商品列表</h2>
    <pre>{{ list }}</pre>
  </section>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import { fetchProducts } from '../api/mall'

const list = ref([])

onMounted(async () => {
  list.value = await fetchProducts()
})
</script>
