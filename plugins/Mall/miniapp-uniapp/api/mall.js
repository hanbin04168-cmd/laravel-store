const BASE_URL = 'http://127.0.0.1:8000'

export function getProducts() {
  return uni.request({ url: `${BASE_URL}/mall/products`, method: 'GET' })
}

export function addCart(product_id, quantity) {
  return uni.request({
    url: `${BASE_URL}/mall/cart/add`,
    method: 'POST',
    data: { product_id, quantity }
  })
}

export function createOrder(payload) {
  return uni.request({
    url: `${BASE_URL}/mall/order/create`,
    method: 'POST',
    data: payload
  })
}
