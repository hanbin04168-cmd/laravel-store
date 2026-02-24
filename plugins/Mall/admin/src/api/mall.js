export async function fetchDashboard() {
  const res = await fetch('/admin/mall/dashboard')
  return res.json()
}

export async function fetchProducts() {
  const res = await fetch('/admin/mall/products')
  return res.json()
}
