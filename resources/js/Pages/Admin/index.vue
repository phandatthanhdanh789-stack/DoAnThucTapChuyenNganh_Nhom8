<template>
  <div class="admin-layout">
    <!-- ================= HEADER ================= -->
    <header class="header">
      <div class="header-left">
        <div class="logo">Sweet Cake</div>
      </div>
      <div class="header-center">
        <div class="welcome">Chào mừng đến với Sweet Cake Admin 🎂</div>
      </div>
      <div class="header-right">
        <Link :href="route('logout')" method="post" as="button" class="btn-logout">
          Đăng xuất
        </Link>
      </div>
    </header>

    <!-- ================= SIDEBAR ================= -->
    <aside class="sidebar">
      <nav>
        <ul>  
          <li class="menu-item" :class="{ active: currentView === 'dashboard' }" @click="showDashboard">
            <span>Trang tổng quan</span><span class="arrow">></span>
          </li>
          <li class="menu-item" :class="{ active: currentView === 'products' }" @click="showProducts">
            <span>Quản lý sản phẩm</span><span class="arrow">></span>
          </li>
          <li class="menu-item" :class="{ active: currentView === 'orders' }" @click="showOrders">
            <span>Quản lý đơn hàng</span><span class="arrow">></span>
          </li>
          <li class="menu-item" :class="{ active: currentView === 'customers' }" @click="showCustomers">
            <span>Quản lý khách hàng</span><span class="arrow">></span>
          </li>
        </ul>
      </nav>
    </aside>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="main-content">
      <div class="content">

        <!-- ===== DASHBOARD ===== -->
        <div v-if="currentView === 'dashboard'">
          <div class="dashboard">
            <div class="stats">
              <div class="stat-card orange">
                <div class="icon">🍰</div>
                <div class="number">{{ products.length }}</div>
                <div class="label">Sản phẩm</div>
                <div class="desc">Tổng số sản phẩm</div>
              </div>
              <div class="stat-card purple">
                <div class="icon">🧍‍♂️</div>
                <div class="number">{{ customers.length }}</div>
                <div class="label">Khách hàng</div>
                <div class="desc">Đã đăng ký</div>
              </div>
              <div class="stat-card green">
                <div class="icon">💰</div>
                <div class="number">{{ Number(revenue).toLocaleString('vi-VN') }}₫</div>
                <div class="desc">Tổng doanh thu</div>
              </div>
            </div>
          </div>
        </div>

        <!-- ===== QUẢN LÝ SẢN PHẨM ===== -->
        <div v-if="currentView === 'products'">

          <!-- Nút thêm sản phẩm -->
          <div style="margin-bottom: 20px; text-align: right;">
            <button class="btn-add" @click="showAddForm = !showAddForm">
              + Thêm sản phẩm
            </button>
          </div>

          <!-- FORM THÊM INLINE -->
          <div v-if="showAddForm" class="mini-edit-form">
            <input type="text" placeholder="Tên sản phẩm" v-model="newProduct.ten_san_pham" />
            <input type="number" placeholder="Giá" v-model="newProduct.gia" />

            <select v-model="newProduct.loai" class="admin-select-input">
              <option value="" disabled selected>-- Chọn loại bánh --</option>
              <option value="banhkem">Bánh kem</option>
              <option value="banhnuong">Bánh nướng</option>
              <option value="banhmay">Bánh mây</option>
            </select>

            <input type="file" @change="e => newProduct.hinh = e.target.files[0]" />
            <div class="mini-edit-actions">
              <button @click="addProduct">Lưu</button>
              <button @click="showAddForm = false">Hủy</button>
            </div>
          </div>

          <!-- Danh sách sản phẩm -->
          <div class="product-list">
            <div class="product-card" v-for="item in products" :key="item.id">
              <img :src="item.hinh" class="product-img" />
              <div class="product-info">
                <h3 class="product-name">{{ item.ten_san_pham }}</h3>
                <p>{{ Number(item.gia).toLocaleString('vi-VN') }}₫</p>
                <div class="product-actions">
                  <button class="edit-btn" @click="openEdit(item)">Sửa</button>
                  <button class="delete-btn" @click="deleteProduct(item.id)">Xóa</button>
                </div>
              </div>

              <!-- FORM SỬA INLINE -->
              <div v-if="editProductId === item.id" class="mini-edit-form">
                <input type="text" v-model="editProductData.ten_san_pham" placeholder="Tên sản phẩm" />
                <input type="number" v-model="editProductData.gia" placeholder="Giá" />

                <select v-model="editProductData.loai" class="admin-select-input">
                  <option value="banhkem">Bánh kem</option>
                  <option value="banhnuong">Bánh nướng</option>
                  <option value="banhmay">Bánh mây</option>
                </select>

                <input type="file" @change="e => editProductData.hinh = e.target.files[0]" />
                <div class="mini-edit-actions">
                  <button @click="updateProduct(item.id)">Lưu</button>
                  <button @click="cancelEdit()">Hủy</button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ===== QUẢN LÝ ĐƠN HÀNG ===== -->
        <div v-if="currentView === 'orders'">
          <table class="order-table">
            <thead>
              <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(o, index) in orders" :key="o.id">
                <td>{{ o.id }}</td>
                <td>{{ o.khach_hang }}</td>
                <td>{{ o.ngay_dat }}</td>
                <td>{{ Number(o.tong_tien).toLocaleString('vi-VN') }}₫</td>
                <td>
                  <span v-if="o.trang_thai === 'pending'">Chờ xử lý</span>
                  <span v-else-if="o.trang_thai === 'paid'">Đã thanh toán</span>
                  <span v-else-if="o.trang_thai === 'cancelled'">Đã hủy</span>
                </td>
                <td>
                  <template v-if="o.trang_thai === 'pending'">
                    <button class="btn btn-pay" @click="updateStatus(o.id, 'paid')"> Thanh toán </button>
                    <button class="btn btn-cancel" @click="updateStatus(o.id, 'cancelled')"> Hủy đơn </button>
                  </template>
                  <span v-else>—</span>
                </td>
              </tr>
              <tr v-if="orders.length === 0">
                <td colspan="6">Chưa có đơn hàng</td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- ===== QUẢN LÝ KHÁCH HÀNG ===== -->
        <div v-if="currentView === 'customers'">
          <table class="order-table">
            <thead>
              <tr>
                <th>STT</th>
                <th>Họ và Tên</th>
                <th>Email</th>
                <th>Ngày tham gia</th>
                <th>Số đơn</th>
                <th>Tổng tiền đã mua</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(c, index) in customers" :key="c.id" @click="viewCustomerDetails(c)" style="cursor: pointer;" title="Bấm để xem lịch sử mua hàng">
                <td>{{ index + 1 }}</td>
                <td>{{ c.ten }}</td>
                <td>{{ c.email }}</td>
                <td>{{ c.ngay_tao }}</td>
                <td>{{ c.so_don }}</td>
                <td>{{ Number(c.tong_tien).toLocaleString('vi-VN') }}₫</td>
              </tr>
              <tr v-if="customers.length === 0">
                <td colspan="6">Chưa có khách hàng</td>
              </tr>
            </tbody>
          </table>
          <div v-if="selectedCustomer" class="customer-modal-overlay" @click.self="selectedCustomer = null">
          <div class="customer-modal">
            <div class="modal-header">
              <h3>Lịch sử mua hàng của: {{ selectedCustomer.ten }}</h3>
              <button @click="selectedCustomer = null" class="btn-close-modal">X</button>
            </div>
            <div class="modal-body">
              <table class="order-table">
                <thead>
                  <tr>
                    <th>Mã đơn</th>
                    <th>Sản phẩm</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="order in customerOrders" :key="order.id">
                    <td>#{{ order.id }}</td>
                    <td style="text-align: left;">{{ order.chi_tiet }}</td>
                    <td>{{ order.ngay_dat }}</td>
                    <td>{{ Number(order.tong_tien).toLocaleString('vi-VN') }}₫</td>
                    <td>{{ order.trang_thai }}</td>
                  </tr>
                  <tr v-if="customerOrders.length === 0">
                    <td colspan="5">Khách hàng này chưa có đơn hàng nào.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        </div>

      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { Link } from '@inertiajs/vue3'
import axios from 'axios'

const currentView = ref('dashboard')
const customers = ref([])
const products = ref([])
const orders = ref([])
const revenue = ref(0)

// Inline Edit
const editProductId = ref(null)
const editProductData = ref({ ten_san_pham:'', gia:'', loai:'', hinh:null })

// Inline Add
const showAddForm = ref(false)
const newProduct = ref({ ten_san_pham:'', gia:'', loai:'', hinh:null })

// API
const fetchProducts = async () => {
  try { 
    const res = await axios.get('/admin/products')
    console.log('Dữ liệu API trả về:', res.data)
    products.value = res.data.data  
    console.log('Sản phẩm đã tải:', products.value)
  } catch(e) { 
    alert('Không tải được sản phẩm') 
  }
}

const fetchCustomers = async () => {
  try {
    const res = await axios.get('/admin/customers')
    customers.value = res.data.data
  } catch (e) {
    alert('Không tải được danh sách khách hàng')
  }
}


const fetchOrders = async () => {
  try{ const res = await axios.get('/admin/orders'); orders.value=res.data }
  catch(e){ alert('Không tải được đơn hàng') }
}

const fetchRevenue = async () => {
  const res = await axios.get('/admin/revenue'); revenue.value=res.data.revenue
}

// Actions
const showDashboard=()=>{ currentView.value='dashboard'; fetchRevenue(); fetchProducts(); fetchCustomers() }
const showProducts=()=>{ currentView.value='products'; fetchProducts() }
const showCustomers=()=>{ currentView.value='customers'; fetchCustomers() }
const showOrders=()=>{ currentView.value='orders'; fetchOrders() }

const deleteProduct=async(id)=>{
  if(!confirm('Bạn có chắc muốn xóa sản phẩm này không?')) return
  try{ await axios.delete(`/admin/products/${id}`); products.value=products.value.filter(p=>p.id!==id)
    if(editProductId.value===id) cancelEdit()
  } catch(e){ alert('Xóa thất bại') }
}

const openEdit=(product)=>{
  editProductId.value = (editProductId.value===product.id)? null : product.id
  editProductData.value = { ...product, hinh:null }
}

const cancelEdit=()=>{ editProductId.value=null; editProductData.value={ten_san_pham:'',gia:'',loai:'',hinh:null} }

const updateProduct=async(id)=>{
  if(!editProductData.value.ten_san_pham || !editProductData.value.gia || !editProductData.value.loai){ alert('Vui lòng nhập đủ'); return }
  try{
    const formData=new FormData()
    formData.append('ten_san_pham', editProductData.value.ten_san_pham)
    formData.append('gia', editProductData.value.gia)
    formData.append('loai', editProductData.value.loai)
    if(editProductData.value.hinh instanceof File) formData.append('hinh', editProductData.value.hinh)
    await axios.post(`/admin/products/${id}?_method=PUT`, formData)
    editProductId.value=null; fetchProducts()
  } catch(e){ alert('Cập nhật thất bại') }
}

const addProduct=async()=>{
  if(!newProduct.value.ten_san_pham || !newProduct.value.gia || !newProduct.value.loai || !newProduct.value.hinh){ alert('Vui lòng nhập đủ'); return }
  try{
    const formData=new FormData()
    formData.append('ten_san_pham', newProduct.value.ten_san_pham)
    formData.append('gia', newProduct.value.gia)
    formData.append('loai', newProduct.value.loai)
    formData.append('hinh', newProduct.value.hinh)
    await axios.post('/admin/products', formData)
    showAddForm.value=false
    newProduct.value={ten_san_pham:'',gia:'',loai:'',hinh:null}
    fetchProducts()
  } catch(e){ alert('Thêm thất bại') }
}

const updateStatus = async (id, status) => {
  try {
    await axios.put(`/admin/orders/${id}/status`, { trang_thai: status });
    fetchOrders(); // refresh danh sách đơn hàng
  } catch (e) {
    console.error(e);
    alert('Cập nhật trạng thái thất bại');
  }
};

const selectedCustomer = ref(null);
const customerOrders = ref([]);

const viewCustomerDetails = async (customer) => {
  selectedCustomer.value = customer;
  try {
    const res = await axios.get(`/admin/customers/${customer.id}/orders`);
    customerOrders.value = res.data;
    console.log('Lịch sử đơn hàng của khách hàng:', customerOrders.value);
  } catch (e) {
    console.error(e);
    alert('Không tải được lịch sử đơn hàng');
  }
};

onMounted(()=>{ showDashboard() })
</script>


  
  
  <style scoped>
  .admin-layout {
    display: flex;
    height: 100vh;
    background-color: #fffaf0/* nền trắng hoặc kem nhạt */
  }
  
  .header {
  display: flex;
  justify-content: space-between; /* chia 3 bên trái - giữa - phải */
  align-items: center;
  background-color: #f5deb3;
  height: 60px;
  padding: 0 20px;
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 1000;
}

/* Giữ phần giữa luôn ở giữa */
.header-left,
.header-right {
  flex: 0 0 auto;
}

.header-center {
  flex: 1;
  text-align: center;
}

.logo {
  font-weight: bold;
  font-size: 20px;
}

.welcome {
  font-size: 16px;
  font-weight: 500;
}

/* Nút logout */
.btn-logout {
  padding: 6px 12px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  background: #e74c3c;
  color: #fff;
  font-weight: 600;
}

.btn-logout:hover {
  opacity: 0.9;
}


  
.sidebar {
  width: 220px;
  background-color: #ffe4e1; /* hồng nhạt */
  padding-top: 80px;
  padding-left: 20px;
  box-shadow: 2px 0 5px rgba(0,0,0,0.05);
  position: fixed;    /* 👈 cố định bên trái */
  top: 0;
  left: 0;
  bottom: 0;
}
  
  .sidebar ul {
    list-style: none;
    padding: 0;
  }
  
  .sidebar li {
    margin-bottom: 20px;
    font-size: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    color: #333;
}

.arrow {
    font-size: 16px;
    color: #888;
    margin-right: 10px;
}
  
  .main-content {
   flex: 1;
  padding: 80px 30px 30px 240px;
  margin-left: 20px; /* thêm dòng này */
  overflow-y: auto;
  display: flex;
  justify-content: center;
  }
  .menu-item:hover {
  background-color: #ffd6dc;
  border-radius: 6px;
}

.menu-item.dashboard:hover {
  background-color: unset;
  border-radius: unset;
}
.menu-item.dashboard .arrow {
  display: none;
}

.dashboard {
  padding: 40px 20px;
  background-color: #f8f9fa;
  display: flex;
  flex-direction: column;
  align-items: center;
  max-width: 900px;
  width: 100%;
}

.menu-item.active {
  background-color: #ffb6c1; 
  font-weight: 600;
  color: #5c4033;
  border-radius: 6px;
}

.menu-item.active .arrow {
  color: #5c4033;
}

.stats {
  display: flex;
  gap: 20px;
  justify-content: center;
  flex-wrap: wrap;
  max-width: 800px;
}

.stat-card {
  background: white;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  padding: 20px;
  width: 250px;
  text-align: center;
  transition: box-shadow 0.3s, transform 0.3s;
}

/* Hiệu ứng khi rê chuột vào */
.stat-card:hover {
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  transform: translateY(-4px);
}

.orange { border-top: 5px solid orange; }
.purple { border-top: 5px solid purple; }
.green  { border-top: 5px solid green; }

.product-list {
  display: grid;
  grid-template-columns: repeat(3, 1fr); /* đúng 3 sản phẩm mỗi hàng */
  gap: 20px;
  max-width: 1200px;
  margin: 0 auto;
  padding: 40px 20px;
  box-sizing: border-box;
}

/* Card sản phẩm */
.product-card {
  width: 260px;           
  background-color: #fff;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  overflow: hidden;
  transition: transform 0.3s, box-shadow 0.3s;
  text-align: center;
  padding: 20px;
  display: flex;
  flex-direction: column;
}

.product-card:hover {
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  transform: translateY(-4px);
}

.product-img {
  width: 100%;
  height: 200px;
  object-fit: cover;
}

.product-info {
  padding: 20px;
  flex: 1;
}

.product-name {
  font-size: 18px;
  font-weight: bold;
  color: #5c4033;
  margin-bottom: 10px;
}

.product-desc {
  font-size: 14px;
  color: #555;
  margin-bottom: 10px;
}

.product-meta {
  display: flex;
  justify-content: space-between;
  font-size: 14px;
  font-weight: 600;
  color: #dc3545;
  margin-bottom: 10px;
}

.product-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
}

.edit-btn, .delete-btn {
  padding: 6px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 14px;
}

.edit-btn {
  background-color: #ffc107;
  color: #333;
}

.delete-btn {
  background-color: #dc3545;
  color: #fff;
}
/*css quan lý đơn hàng */
.order-section {
  padding: 20px;
  max-width: 1100px;   /* thu nhỏ chút để nằm gọn giữa */
  margin: 20px auto;   /* cách header 1 chút + căn giữa */
}

/* Thanh filter */
.filter-bar {
  display: flex;
  gap: 12px;
  margin-bottom: 20px;
  justify-content: flex-start;
  align-items: center;
}

.filter-bar input,
.filter-bar select {
  padding: 8px 12px;
  border-radius: 8px;      /* bo góc mềm hơn tí */
  border: 1px solid #ddd;
  background: #fff;
}

.refresh-btn {
  padding: 8px 12px;
  border: none;
  background-color: #ffebf0; /* hơi hồng hợp theme */
  border-radius: 8px;
  cursor: pointer;
}

/* Bảng đơn hàng */
.order-table {
  width: 100%;
  border-collapse: collapse;
  background-color: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  overflow: hidden;
}

.order-table th,
.order-table td {
  padding: 16px 20px;
  text-align: center;
  border-bottom: 1px solid #eee;
}

.order-table th {
  background-color: #fff6f4;  /* xíu hồng nhẹ cho hợp sidebar */
  font-weight: bold;
}

/* Hover dòng trong bảng (khi có dữ liệu sẽ thấy rõ) */
.order-table tbody tr:hover {
  background-color: #fff9f7;
}
/* Mini edit form hiển thị ngay dưới sản phẩm */
.mini-edit-form {
  margin-top: 12px;
  padding: 12px;
  border: 1px dashed #4caf50;
  border-radius: 8px;
  background-color: #f9f9f9;
  display: flex;
  flex-direction: column;
  gap: 8px;
}

/* Input trong mini form */
.mini-edit-form input[type="text"],
.mini-edit-form input[type="number"],
.mini-edit-form input[type="file"] {
  padding: 6px 8px;
  border: 1px solid #ccc;
  border-radius: 4px;
  font-size: 14px;
}

/* Các nút trong mini form */
.mini-edit-actions {
  display: flex;
  gap: 8px;
  margin-top: 8px;
}

.mini-edit-actions button {
  padding: 6px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 14px;
}

.mini-edit-actions button:first-child {
  background-color: #4caf50;
  color: #fff;
}

.mini-edit-actions button:last-child {
  background-color: #dc3545;
  color: #fff;
}
.mini-edit-form input {
  width: 100%;
  max-width: 220px; 
}

/* Nút icon hành động */
.btn {
  padding: 6px 12px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  font-size: 14px;
  margin-right: 6px;
  transition: 0.2s;
}

.btn-pay {
  background: #22c55e;
  color: #fff;
}

.btn-pay:hover {
  background: #16a34a;
}

.btn-cancel {
  background: #ef4444;
  color: #fff;
}

.btn-cancel:hover {
  background: #dc2626;
}

.text-muted {
  color: #9ca3af;
}

/* Nút thêm sản phẩm */
.btn-add {
  background: #4caf50;
  color: #fff;
  padding: 8px 14px;
  border-radius: 8px;
  border: none;
  font-weight: 600;
  cursor: pointer;
}

.btn-add:hover {
  background: #43a047;
}

.admin-select-input {
  width: 100%;
  max-width: 220px;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 4px;
  background-color: white;
  font-size: 14px;
  outline: none;
}
.admin-select-input:focus {
  border-color: #4caf50;
}

/* CSS cho bảng nổi (Modal) chi tiết khách hàng */
.customer-modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.6); /* Làm mờ nền phía sau */
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999; /* Luôn nằm trên cùng */
}

.customer-modal {
  background: white;
  padding: 25px;
  border-radius: 15px;
  width: 85%;
  max-width: 900px;
  max-height: 85vh;
  overflow-y: auto; /* Cho phép cuộn nếu đơn hàng quá nhiều */
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  border-bottom: 2px solid #f8f9fa;
  padding-bottom: 10px;
}

.btn-close-modal {
  background: #ff4d4d;
  color: white;
  border: none;
  width: 35px;
  height: 35px;
  border-radius: 50%;
  cursor: pointer;
  font-weight: bold;
  font-size: 18px;
  transition: 0.3s;
}

.btn-close-modal:hover {
  background: #cc0000;
  transform: scale(1.1);
}
</style>