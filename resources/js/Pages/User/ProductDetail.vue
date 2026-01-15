<template>
  <div class="product-detail">
    <h2 class="product-name">{{ product.ten_san_pham }}</h2>

    <div class="product-body">
      <!-- Hình ảnh sản phẩm (GIỮ NGUYÊN) -->
      <img
        :src="product.hinh"
        :alt="product.ten_san_pham"
        class="product-image"
      />

      <div class="product-info">
        <!-- Giá sản phẩm (GIỮ NGUYÊN) -->
        <p class="product-price">{{ formatPrice(product.gia) }}₫</p>

        <!-- NỘI DUNG LẤY TỪ DATABASE -->
        <p><strong>Hương vị:</strong> {{ product.huong_vi }}</p>

        <p><strong>Cấu trúc bánh:</strong></p>
        <ul>
          <li
            v-for="(layer, index) in product.cau_truc?.split(',')"
            :key="index"
          >
            {{ layer }}
          </li>
        </ul>

        <p><strong>Trang trí:</strong> {{ product.trang_tri }}</p>
        <p><strong>Bảo quản:</strong> {{ product.bao_quan }}</p>
        <p><strong>Phân loại:</strong> {{ product.phan_loai }}</p>

        <div class="add-to-cart">
          <label>Số lượng:</label>
          <input type="number" v-model.number="quantity" min="1" />
          <button @click="addToCart" class="add-cart-btn">
            🛒 Thêm vào giỏ
          </button>
        </div>
      </div>
    </div>

    <Link href="/" class="back-btn">⬅ Quay về trang chủ</Link>
  </div>
</template>

<script setup>
import { ref, defineProps } from 'vue';
import { router, Link } from '@inertiajs/vue3';

const props = defineProps({
  product: {
    type: Object,
    required: true,
  },
});

const quantity = ref(1);

// Thêm vào giỏ hàng
const addToCart = () => {
  router.post(
    route('cart.add'),
    {
      product_id: props.product.id,
      quantity: quantity.value,
    },
    {
      onSuccess: () => {
        router.visit(route('cart.index'));
      },
    }
  );
};

// Định dạng giá (GIỮ NGUYÊN)
const formatPrice = (price) => {
  if (!price) return '';
  const number = parseFloat(price);
  if (isNaN(number)) return '';
  return number.toLocaleString('vi-VN');
};
</script>

<style scoped>
/* GIỮ NGUYÊN STYLE CỦA BẠN */
.product-detail {
  max-width: 900px;
  margin: 0 auto;
  padding: 24px;
  background-color: #fff8f0;
  border-radius: 12px;
}

.product-name {
  font-size: 28px;
  margin-bottom: 16px;
  color: #b85c38;
}

.product-body {
  display: flex;
  gap: 24px;
  align-items: flex-start;
}

.product-image {
  width: 300px;
  border-radius: 12px;
  object-fit: cover;
}

.product-info {
  flex: 1;
}

.product-price {
  font-size: 20px;
  font-weight: bold;
  color: #d94f30;
  margin-bottom: 12px;
}

.product-info p,
.product-info ul {
  margin-bottom: 12px;
  font-size: 16px;
  line-height: 1.6;
}

.back-btn {
  display: inline-block;
  margin-top: 24px;
  padding: 10px 20px;
  background-color: #d94f30;
  color: white;
  border-radius: 8px;
  text-decoration: none;
}

.add-to-cart {
  margin-top: 24px;
  display: flex;
  align-items: center;
  gap: 12px;
}

.add-to-cart input {
  width: 60px;
  padding: 6px 8px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.add-cart-btn {
  padding: 8px 16px;
  background-color: #2e7d32;
  color: white;
  border: none;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
}

.add-cart-btn:hover {
  background-color: #1b5e20;
}
</style>
