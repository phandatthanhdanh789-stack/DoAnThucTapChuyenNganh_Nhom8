<template>
  <div class="cart-page">
    <h2>Giỏ hàng của bạn</h2>

    <!-- Bảng hiển thị sản phẩm trong giỏ -->
    <table v-if="cartItems.length" class="cart-table">
      <thead>
        <tr>
          <th>Sản phẩm</th>
          <th>Giá</th>
          <th>Số lượng</th>
          <th>Thành tiền</th>
          <th>Xóa</th>
        </tr>
      </thead>
      <tbody>
        <!-- Lặp từng item trong cartItems -->
        <tr v-for="item in cartItems" :key="item.id">
          <td>{{ item.name }}</td>
          <td>{{ formatPrice(item.price) }}₫</td>
          <td>
            <!-- Input số lượng -->
            <input
              type="number"
              v-model.number="item.quantity"
              min="1"
              @change="updateCart(item)" 
            />
          </td>
          <td>{{ formatPrice(item.price * item.quantity) }}₫</td>
          <td>
            <!-- Nút xóa sản phẩm -->
            <button @click="removeCart(item.id)">Xóa</button>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Thông báo khi giỏ hàng trống -->
    <p v-else>Giỏ hàng trống!</p>

    <!-- Tổng tiền và nút thanh toán -->
    <div v-if="cartItems.length" class="cart-total-section">
      <strong>Tổng tiền:</strong> {{ formatPrice(total) }}₫

      <div style="margin-top: 20px;">
        <!-- Nút thanh toán -->
        <button @click="checkoutCart" class="checkout-btn">
          Thanh toán
        </button>
      </div>
    </div>

    <!-- Quay về trang chủ -->
    <Link href="/" class="back-btn">⬅ Quay về trang chủ</Link>
  </div>
</template>

<script setup>
// --------------------------- Imports ---------------------------
import { computed } from 'vue'; // để tạo biến tính toán
import { router, Link } from '@inertiajs/vue3'; // router để gửi request tới backend, Link để chuyển trang
import axios from 'axios'; // axios gọi API backend

// --------------------------- Props ---------------------------
// Nhận dữ liệu giỏ hàng từ backend
const props = defineProps({
  cartItems: {
    type: Array,
    default: () => [],
  },
});

// --------------------------- Format số tiền ---------------------------
const formatPrice = (price) => {
  if (!price && price !== 0) return '';
  return Number(price).toLocaleString('vi-VN'); // ví dụ: 1000000 → 1,000,000
};

// --------------------------- Tính tổng tiền ---------------------------
const total = computed(() => {
  // cộng tất cả giá * số lượng
  return props.cartItems.reduce((sum, item) => sum + item.price * item.quantity, 0);
});

// --------------------------- Cập nhật số lượng sản phẩm ---------------------------
const updateCart = (item) => {
  router.post(route('cart.update', item.id), { quantity: item.quantity })
    .then(() => {
      // reload lại trang sau khi update để dữ liệu mới hiển thị
      router.reload();
    })
    .catch((err) => {
      alert(err.response?.data?.error || 'Có lỗi khi cập nhật số lượng');
    });
};

// --------------------------- Xóa sản phẩm khỏi giỏ ---------------------------
const removeCart = (id) => {
  router.delete(route('cart.remove', id))
    .then(() => {
      // reload lại trang sau khi xóa để dữ liệu mới hiển thị
      router.reload();
    })
    .catch((err) => {
      alert(err.response?.data?.error || 'Có lỗi khi xóa sản phẩm');
    });
};

// --------------------------- Thanh toán ---------------------------
const checkoutCart = async () => {
  try {
    // Gọi API backend để tạo đơn hàng từ giỏ hàng của user
    const res = await axios.post(route('checkout'));

    // Thông báo thành công
    alert(res.data.success);

    // Redirect sang trang chi tiết đơn hàng vừa tạo
    window.location.href = '/';
  } catch (err) {
    // Hiển thị lỗi nếu có
    alert(err.response?.data?.error || 'Có lỗi xảy ra khi thanh toán');
  }
};
</script>

<style scoped>
.cart-total-section {
  text-align: right;
  font-size: 18px;
  font-weight: bold;
}

.cart-page {
  max-width: 900px;
  margin: 20px auto;
  padding: 20px;
  background: #fff8f0;
  border-radius: 12px;
}

.cart-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 20px;
}

.cart-table th,
.cart-table td {
  border: 1px solid #ccc;
  padding: 10px;
  text-align: center;
}

/* Nút thanh toán */
.checkout-btn {
  display: inline-block;
  padding: 10px 20px;
  background-color: #d94f30;
  color: white;
  border-radius: 8px;
  text-decoration: none;
  font-weight: bold;
}

/* Nút quay về trang chủ */
.back-btn {
  display: inline-block;
  margin-top: 24px;
  padding: 10px 20px;
  background-color: #d94f30;
  color: white;
  border-radius: 8px;
  text-decoration: none;
}
</style>
