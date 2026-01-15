<template>
  <div class="user-home">
    <!-- Navbar -->
    <nav class="navbar">
      <div class="logo">Sweet cake</div>

      <ul class="menu">
  <li>
    <Link :href="route('home')" @click="currentSection = 'home'">TRANG CHỦ</Link>
  </li>

  <li class="menu-dropdown">
    <!-- Dùng <a> thường, không dùng Link để tránh reload -->
    <a href="#" @click.prevent="goMenuBanh">MENU BÁNH</a>
    <ul class="submenu">
      <li>
        <a href="#" @click.prevent="goSubSection('banhkem', '#banhkem')">Bánh Kem</a>
      </li>
      <li>
        <a href="#" @click.prevent="goSubSection('banhnuong', '#banhnuong')">Bánh Nướng</a>
      </li>
      <li>
        <a href="#" @click.prevent="goSubSection('banhmay', '#banhmay')">Bánh Mây</a>
      </li>
    </ul>
  </li>

  <li><a href="#" @click.prevent="goLienHe">LIÊN HỆ</a></li>
  <!--<li><a href="#" @click.prevent="goCuaHang">CỬA HÀNG</a></li>-->
 <!---<li><a href="#" @click.prevent="goTinTuc">TIN TỨC</a></li>---> 
</ul>


      <div class="menu-right">
  <!-- Nếu chưa đăng nhập -->
  <template v-if="!clientUser">
    <a @click="showLoginForm = true; showRegisterForm = false" class="login-btn">Đăng nhập</a>
    <a @click="showRegisterForm = true; showLoginForm = false" class="register-btn">Đăng ký</a>
  </template>

  <!-- Nếu đã đăng nhập -->
  <template v-else>
    <div class="account-wrapper">
      <div class="account-toggle" @click="showAccountMenu = !showAccountMenu">
        <span class="account-icon">👤</span>
        <span class="account-text">
          Tài khoản {{ clientUser?.name || 'của tôi' }}
        </span>
        <span class="account-arrow">▼</span>
      </div>

      <div class="account-menu" v-if="showAccountMenu">
        <button class="account-item logout" @click="dangXuat">
          Thoát tài khoản
        </button>
      </div>
    </div>
  </template>


      <Link :href="route('cart.index')" class="cart-btn">
        🛒 Giỏ hàng
      </Link>

      </div>
    </nav>

    <!-- Banner -->
    <section v-if="currentSection === 'home'" class="banner-only">
      <img src="img/banner-trai-cay.jpeg" alt="Banner bánh trái cây" />
    </section>

    <!-- Featured Products -->
    <section v-if="currentSection === 'home'" class="featured-products">
      <h2>Sản phẩm nổi bật</h2>
      <div class="product-list">
        <div class="product-card" v-for="product in props.featuredProducts" :key="product.id">
          <Link :href="`/product/${product.slug}`">
            <img :src="product.image" :alt="product.ten_san_pham || product.name" />
            <h3>{{ product.ten_san_pham || product.name }}</h3>
            <p>{{ formatPrice(product.gia) }}₫</p>
          </Link>
        </div>
      </div>
    </section>

    <!-- All Products -->
    <section v-if="currentSection === 'menu-banh'" class="featured-products menu-banh-section">
      <h2>Menu bánh Sweet Cake</h2>
      <div class="product-list">
        <div class="product-card" v-for="product in props.allProducts" :key="product.id">
          <Link :href="`/product/${product.slug}`">
            <img :src="product.image" :alt="product.ten_san_pham || product.name" />
            <h3>{{ product.ten_san_pham || product.name }}</h3>
            <p>{{ formatPrice(product.gia) }}₫</p>
          </Link>
        </div>
      </div>
    </section>

    <!-- Bánh Kem -->
    <section v-if="currentSection === 'banhkem'" class="featured-products">
      <h2>Bánh Kem</h2>
      <div class="product-list">
        <div class="product-card" v-for="product in props.banhKem" :key="product.id">
          <Link :href="`/product/${product.slug}`">
            <img :src="product.image" :alt="product.ten_san_pham || product.name" />
            <h3>{{ product.ten_san_pham || product.name }}</h3>
            <p>{{ formatPrice(product.gia) }}₫</p>
          </Link>
        </div>
      </div>
    </section>

    <!-- Bánh Nướng -->
    <section v-if="currentSection === 'banhnuong'" class="featured-products">
      <h2>Bánh Nướng</h2>
      <div class="product-list">
        <div class="product-card" v-for="product in props.banhNuong" :key="product.id">
          <Link :href="`/product/${product.slug}`">
            <img :src="product.image" :alt="product.ten_san_pham || product.name" />
            <h3>{{ product.ten_san_pham || product.name }}</h3>
            <p>{{ formatPrice(product.gia) }}₫</p>
          </Link>
        </div>
      </div>
    </section>

    <!-- Bánh Mây -->
    <section v-if="currentSection === 'banhmay'" class="featured-products">
      <h2>Bánh Mây</h2>
      <div class="product-list">
        <div class="product-card" v-for="product in props.banhMay" :key="product.id">
          <Link :href="`/product/${product.slug}`">
            <img :src="product.image" :alt="product.ten_san_pham || product.name" />
            <h3>{{ product.ten_san_pham || product.name }}</h3>
            <p>{{ formatPrice(product.gia) }}₫</p>
          </Link>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section v-if="currentSection === 'contact'" class="contact-section">
      <h2>Liên hệ Sweet cake</h2>
      <h3>Các chi nhánh:</h3>
      <ul class="branch-list">
        <li>CN1: 180 Cao Lỗ – P. Chánh Hưng – Quận 8</li>
        <li>CN2: 29 Nguyễn Thái Học – P. Phạm Ngũ Lão – Quận 1</li>
        <li>CN3: 29 Lê Văn Việt – P. Hiệp Phú – TP Thủ Đức</li>
        <li>CN4: 186 Quang Trung – Phường 10 – Quận Gò Vấp</li>
      </ul>
      <h3>Hotline:</h3>
      <p class="hotline">028.8888.3388</p>
      <h3>Phản hồi chất lượng dịch vụ:</h3>
      <p class="hotline">028.8888.3388</p>
    </section>

    <section v-if="currentSection === ''" class="featured-products menu-banh-section">
      <h2>Placeholder</h2>
    </section>

    <!-- Login Popup -->
    <div v-if="showLoginForm" class="login-popup">
      <div class="popup-overlay" @click="showLoginForm = false"></div>
      <div class="popup-content">
        <h2>Đăng nhập tài khoản</h2>
        <p class="form-desc">
          Đăng nhập thành viên để mua hàng và nhận những ưu đãi đặc biệt từ chúng tôi
        </p>
        <label>Email:</label>
        <input type="text" v-model="loginForm.login" placeholder="Nhập số điện thoại hoặc email" />
        <label>Mật khẩu:</label>
        <input type="password" v-model="loginForm.password" placeholder="Nhập mật khẩu" />
        <button class="login-button" @click="dangNhap">ĐĂNG NHẬP</button>
        <p class="register-link">
          Bạn chưa có tài khoản?
          <span style="color: gray; cursor: pointer" @click="showLoginForm=false; showRegisterForm=true">
            Đăng ký ngay
          </span>
        </p>
      </div>
    </div>

    <!-- Register Popup -->
    <div v-if="showRegisterForm" class="login-popup">
      <div class="popup-overlay" @click="showRegisterForm = false"></div>
      <div class="popup-content">
        <h2>Đăng ký tài khoản</h2>
        <p class="form-desc">
          Đăng ký thành viên để mua hàng và nhận những ưu đãi đặc biệt từ chúng tôi
        </p>
        <label>Họ tên:</label>
        <input type="text" v-model="registerForm.name" placeholder="Nhập họ tên" />
        <label>Email:</label>
        <input type="email" v-model="registerForm.email" placeholder="Nhập email" />
        
        <label>Mật khẩu:</label>
        <input type="password" v-model="registerForm.password" placeholder="Tạo mật khẩu" />
        <label>Nhập lại mật khẩu:</label>
        <input type="password" v-model="registerForm.password_confirmation" placeholder="Nhập lại mật khẩu" />
        <button class="register-button" @click="dangKy">ĐĂNG KÝ NGAY</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue';
import { useForm, Link, router } from '@inertiajs/vue3';

const props = defineProps({
  featuredProducts: Array,
  banhKem: Array,
  banhNuong: Array,
  banhMay: Array,
  allProducts: Array,
  authUser: Object,
  canLogin: Boolean,
  canRegister: Boolean,
  laravelVersion: String,
  phpVersion: String,
  currentSection: String,
});

const currentSection = ref(props.currentSection || 'home');
const showLoginForm = ref(false);
const showRegisterForm = ref(false);
const showAccountMenu = ref(false);

// ✅ state login / register form
const loginForm = useForm({ login: '', password: '' });
const registerForm = useForm({ name: '', email: '', phone: '', password: '', password_confirmation: '' });

// ✅ Tạo state user riêng trên client
const clientUser = ref(props.authUser || null);

// Nếu props.authUser thay đổi (do Inertia reload), sync lại vào clientUser
watch(
  () => props.authUser,
  (newVal) => {
    clientUser.value = newVal || null;
  }
);

// 🔹 ĐỌC HASH TRÊN URL ĐỂ CẬP NHẬT currentSection
const updateSectionFromHash = () => {
  const path = window.location.pathname;  // vd: /menu-banh
  const hash = window.location.hash;      // vd: #banhkem

  if (path === '/menu-banh') {
    if (hash === '#banhkem') {
      currentSection.value = 'banhkem';
    } else if (hash === '#banhnuong') {
      currentSection.value = 'banhnuong';
    } else if (hash === '#banhmay') {
      currentSection.value = 'banhmay';
    } else {
      currentSection.value = 'menu-banh';
    }
  }
};

onMounted(() => {
  updateSectionFromHash();                  
  window.addEventListener('hashchange', updateSectionFromHash);
});

onBeforeUnmount(() => {
  window.removeEventListener('hashchange', updateSectionFromHash);
});

const goMenuBanh = () => {
  currentSection.value = 'menu-banh';
  window.history.replaceState(null, '', '/menu-banh');
};

const goSubSection = (section, hash = '') => {
  // section: 'banhkem' | 'banhnuong' | 'banhmay'
  currentSection.value = section;
  window.history.replaceState(null, '', '/menu-banh' + hash);
};

const goLienHe = () => {
  currentSection.value = 'contact';
  window.history.replaceState(null, '', '/lienhe');
};

const goCuaHang = () => {
  currentSection.value = 'shop';
  window.history.replaceState(null, '', '/cua-hang');
};

const goTinTuc = () => {
  currentSection.value = 'news';
  window.history.replaceState(null, '', '/tintuc');
};

const formatPrice = (price) => {
  if (price === null || price === undefined) return '';
  const number = parseFloat(price);
  if (isNaN(number)) return '';
  return number.toLocaleString('vi-VN');
};

const dangNhap = () => {
  loginForm.post(route('login'), {
    onSuccess: () => {
      showLoginForm.value = false;
      currentSection.value = 'home';
    },
    onError: (errors) => alert('Đăng nhập lỗi: ' + JSON.stringify(errors)),
    onFinish: () => loginForm.reset('password'),
  });
};

const dangXuat = () => {
  showAccountMenu.value = false;

  router.post(route('logout'), {
    onSuccess: () => {
      clientUser.value = null;
      currentSection.value = 'home';
    },
  });
};

const dangKy = () => {
  registerForm.post(route('register'), {
    onSuccess: () => {
      showRegisterForm.value = false;              // đóng popup
      alert('Đăng ký thành công! Vui lòng đăng nhập.'); // thông báo thành công
      // KHÔNG cập nhật clientUser
    },
    onError: (errors) => alert('Đăng ký lỗi: ' + JSON.stringify(errors)),
    onFinish: () => registerForm.reset('password', 'password_confirmation'),
  });
};



const cart = ref([]); // mảng lưu các sản phẩm khách hàng thêm
console.log('Giỏ hàng lúc load trang:', cart.value);
</script>







<style scoped>
.user-home {
  font-family: 'Segoe UI', sans-serif;
  background: #fffdf7;
}

/* Thanh điều hướng */
.navbar {
  display: grid;
  grid-template-columns: 1fr auto 1fr; /* trái | giữa | phải */
  align-items: center;
  gap: 16px;
  padding: 12px 24px;
  background-color: #fff8e1;
  border-bottom: 1px solid #eee;
}

.logo {
  font-size: 24px;
  font-weight: bold;
  color: #5c4033;
  justify-self: start;
}

.logo img {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  object-fit: cover;
}

.logo span {
  font-size: 20px;
  color: #333;
}

.menu-wrapper {
  display: flex;
  justify-content: space-between; /* 👈 đẩy trái và phải ra hai bên */
  align-items: center;
  width: 100%;
  padding: 0 24px;
}

.menu {
  display: flex;
  gap: 28px;
  list-style: none;
  margin: 0;
  padding: 0;
  justify-content: center; /* nằm giữa cột giữa */
}

.menu li a {
  cursor: pointer;
}

.menu li a {
  position: relative;
  color: #333;
  text-decoration: none;
  font-size: 17px;
  letter-spacing: 1px;
  line-height: 1.6;
  font-weight: 500;
  transition: color 0.3s ease;
}

/* Hiệu ứng đổi màu khi hover */
.menu li a:hover {
  color: #2e7d32; /* màu xanh lá đậm, bạn có thể đổi */
}

/* Gạch chân trượt ra khi hover */
.menu li a::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: -4px;
  width: 100%;
  height: 2px;
  background-color: #2e7d32;
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.3s ease;
}

.menu li a:hover::after {
  transform: scaleX(1);
}

/* Banner */
.banner-only {
  width: 100%;
  max-height: 320px;      /* giới hạn chiều cao tối đa của vùng banner */
  overflow: hidden;
  margin-top: 8px;        /* cách nhẹ menu 1 chút cho thoáng */
}

.banner-only img {
  width: 100%;
  height:280px;          /* CHỈNH SỐ NÀY tùy bạn: 220–300px thường đẹp */
  display: block;
  object-fit: cover;      /* cắt ảnh cho vừa khung, không méo */
  border-radius: 0 0 8px 8px; /* bo góc dưới cho mềm mắt, thích thì giữ */
}

.featured-products {
  padding: 40px 40px;
  background-color: #fff;
  text-align: center;
}

/* Tiêu đề MENU BÁNH */
.featured-products h2 {
  font-size: 28px;
  margin-bottom: 40px;
  color: #5d4037;
}

/* Lưới sản phẩm 3 cột */
.product-list {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  column-gap: 24px;   /* giảm từ 40px xuống 24px */
  row-gap: 40px;      /* giảm từ 60px xuống 40px */
  justify-items: center;
}

/* Mỗi card chỉ canh giữa, không cần nền khác màu */
.product-card {
  text-align: center;
}

/* Phần hình bánh */
.product-card img {
  width: 100%;
  max-width: 280px;        /* giảm từ 320px xuống 280px */
  height: 200px;
  object-fit: cover;
  border-radius: 12px;
  display: block;
  margin-bottom: 14px;     /* giảm khoảng cách dưới hình */
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  
}
.product-card img:hover {
  transform: scale(1.05); /* phóng to nhẹ */
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); /* bóng đổ */
}

/* Tên bánh (giống chữ xanh phía dưới) */
.product-card h3 {
  font-size: 18px;
  margin: 0;
  color: #2f4f2f;          /* xanh đậm nhẹ giống mẫu */
  font-weight: 600;
}

/*danh sach menu */
.menu-dropdown {
  position: relative;
}

.submenu {
  position: absolute;
  top: 100%;
  left: 0;
  background-color: #fff8e1;
  padding: 10px 12px;         /* giảm padding cho gọn */
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  list-style: none;
  margin: 0;
  display: none;
  z-index: 10;
  min-width: 180px;           /* giảm chiều rộng tối thiểu */
  max-width: 200px;           /* giới hạn chiều rộng tối đa */
  white-space: nowrap;        /* không xuống dòng */
}

.submenu li {
  padding: 6px 0;
}

.submenu li a {
  color: #5d4037;
  font-size: 15px;
  text-decoration: none;
  transition: color 0.3s ease;
}

.submenu li a:hover {
  color: #2e7d32;
}

.menu-banh-section .product-card img {
  margin-top: 24px;
}

/* Hiện submenu khi hover vào mục chính */
.menu-dropdown:hover .submenu {
  display: block;
}

/*---- Phần liên hệ ----*/
.contact-section {
  padding: 24px;
  background-color: #fff8f0;
  border-radius: 12px;
  max-width: 800px;
  margin: 0 auto;
}

.contact-section h2 {
  font-size: 28px;
  margin-bottom: 16px;
  color: #b85c38;
}

.contact-section h3 {
  font-size: 20px;
  margin-top: 20px;
  color: #333;
}

.branch-list {
  list-style: none;
  padding-left: 0;
}

.branch-list li {
  margin-bottom: 8px;
  font-size: 16px;
}

.hotline {
  font-size: 18px;
  font-weight: bold;
  color: #d94f30;
}

.menu-right {
  display: flex;
  gap: 16px;
  align-items: center;
  justify-self: end; /* sát mép phải */
}
.main-nav {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 24px;
  width: 100%;
}

/*----Phần đăng nhập/đăngký---*/
.login-popup {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 999;
}

.popup-overlay {
  position: absolute;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.5);
}

.popup-content {
  position: relative;
  background: #fff;
  padding: 32px 24px;
  border-radius: 8px;
  width: 100%;
  max-width: 400px;
  z-index: 1000;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: scale(0.95);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

.popup-content h2 {
  font-size: 22px;
  margin-bottom: 8px;
  color: #333;
}

.form-desc {
  font-size: 14px;
  margin-bottom: 16px;
  color: #666;
}

.popup-content label {
  display: block;
  margin-top: 12px;
  font-weight: 500;
  color: #444;
}

.popup-content input {
  width: 100%;
  padding: 10px;
  margin-top: 4px;
  border: 1px solid #ccc;
  border-radius: 4px;
}

.login-button {
  width: 100%;
  margin-top: 20px;
  padding: 10px;
  background-color: #d32f2f;
  color: white;
  border: none;
  border-radius: 4px;
  font-weight: bold;
  cursor: pointer;
}

.login-button:hover {
  background-color: #b71c1c;
}

.register-link {
  margin-top: 16px;
  text-align: center;
  font-size: 14px;
}

/*--Hiệu ứng rê chuột vào nút đăng nhập--*/
.login-btn {
  padding: 10px 16px;
  background-color: transparent;
  color: #d32f2f;
  border: 2px solid #d32f2f;
  border-radius: 4px;
  font-weight: bold;
  text-decoration: none;
  transition: all 0.3s ease;
  cursor: pointer;
}

.login-btn:hover {
  background-color: #d32f2f;
  color: white;
}
/*---Nút đăng ký ngoài---*/
.register-btn {
  padding: 10px 16px;
  background-color: transparent;
  color: #388e3c;
  border: 2px solid #388e3c;
  border-radius: 4px;
  font-weight: bold;
  text-decoration: none;
  transition: all 0.3s ease;
  cursor: pointer;
}

.register-btn:hover {
  background-color: #388e3c;
  color: white;
}
/*---Nút đăng ký ngay---*/
.register-button {
  width: 100%;
  margin-top: 20px;
  padding: 10px;
  background-color: #d32f2f;
  color: white;
  border: none;
  border-radius: 4px;
  font-weight: bold;
  cursor: pointer;
}

.register-button:hover {
  background-color: #b71c1c;
}
.account-wrapper {
  position: relative;
  font-size: 14px;
}

.account-toggle {
  display: flex;
  align-items: center;
  gap: 4px;
  padding: 6px 10px;
  border-radius: 999px;
  background: #fff;
  cursor: pointer;
  border: 1px solid #e0e0e0;
}

.account-icon {
  font-size: 16px;
}

.account-text {
  font-weight: 500;
}

.account-arrow {
  font-size: 10px;
  margin-left: 4px;
}

.account-menu {
  position: absolute;
  top: 110%;
  right: 0;
  background: #fff;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.12);
  padding: 4px 0;
  min-width: 160px;
  z-index: 100;
}

.account-item {
  width: 100%;
  text-align: left;
  padding: 8px 14px;
  background: transparent;
  border: none;
  cursor: pointer;
  font-size: 14px;
}

.account-item:hover {
  background: #f5e2d8;
}

.account-item.logout {
  color: #b22222;
  font-weight: 500;
}





</style>
