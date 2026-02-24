<template>
  <view>
    <view v-for="item in products" :key="item.id">{{ item.title }} - ¥{{ item.price / 100 }}</view>
  </view>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { getProducts } from '../../api/mall'

const products = ref([])

onMounted(async () => {
  const { data } = await getProducts()
  products.value = data.products || []
})
</script>
