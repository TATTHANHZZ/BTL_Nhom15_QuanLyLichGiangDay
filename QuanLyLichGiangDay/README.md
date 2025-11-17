<h2 align="center">
    <a href="https://dainam.edu.vn/vi/khoa-cong-nghe-thong-tin">
    🎓 Faculty of Information Technology (DaiNam University)
    </a>
</h2>
<h2 align="center">
    Open Source Software Development
</h2>
<div align="center">
    <p align="center">
        <img src="docs/logo/aiotlab_logo.png" alt="AIoTLab Logo" width="170"/>
        <img src="docs/logo/fitdnu_logo.png" alt="FITDNU Logo" width="180"/>
        <img src="docs/logo/dnu_logo.png" alt="DaiNam University Logo" width="200"/>
    </p>

[![AIoTLab](https://img.shields.io/badge/AIoTLab-green?style=for-the-badge)](https://www.facebook.com/DNUAIoTLab)
[![Faculty of Information Technology](https://img.shields.io/badge/Faculty%20of%20Information%20Technology-blue?style=for-the-badge)](https://dainam.edu.vn/vi/khoa-cong-nghe-thong-tin)
[![DaiNam University](https://img.shields.io/badge/DaiNam%20University-orange?style=for-the-badge)](https://dainam.edu.vn)

</div>

# 📘 HỆ THỐNG QUẢN LÝ LỊCH GIẢNG DẠY – NHÓM 15

**Website hỗ trợ quản lý – xếp lịch – theo dõi giảng dạy dành cho Giảng viên và Quản trị viên**

<p align="center">
  <img src="img/imgReadme/Login.png" width="60%">
</p>

---

## 📑 **Mục lục**

1. [Giới thiệu đề tài](#-giới-thiệu-đề-tài)
2. [Chức năng hệ thống](#-chức-năng-hệ-thống)
3. [Hướng dẫn cài đặt](#-hướng-dẫn-cài-đặt)
4. [Công nghệ sử dụng](#-công-nghệ-sử-dụng)
5. [Cơ sở dữ liệu](#-cơ-sở-dữ-liệu)
6. [Thông tin nhóm thực hiện](#-thông-tin-nhóm-thực-hiện)
7. [Hình ảnh giao diện](#-hình-ảnh-giao-diện)

---

## 🎯 **Giới thiệu đề tài**

### **Tên đề tài:**

🔹 _Xây dựng ứng dụng web quản lý lịch giảng dạy của giảng viên_

### **Lý do chọn đề tài**

- Việc quản lý thủ công bằng Excel dễ gây sai sót.
- Thông báo qua Zalo/email không đồng bộ.
- Cần một hệ thống chuyên nghiệp giúp tối ưu hóa quá trình xếp lịch.

### **Mục tiêu hệ thống**

- Tự động hóa việc lập & cập nhật lịch giảng dạy.
- Giảm xung đột phòng – giảng viên – môn học.
- Hỗ trợ đề xuất lịch & yêu cầu thay đổi.
- Tối ưu và minh bạch hóa quy trình quản lý.

### **Đối tượng sử dụng**

| Vai trò    | Quyền                          |
| ---------- | ------------------------------ |
| Khách      | Chưa đăng nhập                 |
| Giảng viên | Xem lịch, gửi đề xuất, yêu cầu |
| Admin      | Quản trị toàn bộ hệ thống      |

---

## 🧩 **Chức năng hệ thống**

### 🔐 1. **Chức năng Admin**

- Quản lý người dùng
- Quản lý khoa
- Quản lý lớp
- Quản lý môn
- Quản lý phòng
- Quản lý học kỳ
- Xếp lịch dạy
- Duyệt đề xuất & yêu cầu
- Gửi thông báo
- Dashboard thống kê

---

### 👨‍🏫 2. **Chức năng Giảng viên**

- Xem lịch cá nhân (FullCalendar)
- Gửi đề xuất lịch mới
- Gửi yêu cầu điều chỉnh lịch
- Xem thông báo
- Cập nhật hồ sơ

---

## 🛠️ **Hướng dẫn cài đặt**

### Yêu cầu:

- PHP ≥ 8.0
- MySQL 8.x
- XAMPP (Apache + MySQL)

### Khởi tạo database:

1. Mở phpMyAdmin
2. Tạo DB
3. Import file
4. Cấu hình kết nối

---

## 🔧 **Công nghệ sử dụng**

### Backend

- PHP thuần
- Module-based structure (functions/, handle/, views/)

### Frontend

- HTML – CSS – JS ES6+
- FullCalendar.js
- Darkmode + Lightmode

### Database

- MySQL
- Chuẩn hóa 3NF
- Dùng khóa ngoại đầy đủ

---

## 🧬 **Cơ sở dữ liệu**

### Tổng số bảng: **12**

(users, faculties, classes, subjects, rooms, semesters, schedules, proposals, requests, announcements, user_last_seen)

---

## 👥 **Nhóm thực hiện – Nhóm 15**

| STT | MSSV       | Họ tên           | Ngày sinh  | Lớp        |
| --- | ---------- | ---------------- | ---------- | ---------- |
| 1   | 1771020482 | Hoàng Anh Minh   | 05/02/2005 | CNTT 17–05 |
| 2   | 1771020637 | Lê Cao Tất Thành | 14/10/2005 | CNTT 17–05 |

---

## 🖼️ **Hình ảnh giao diện**

> _Ảnh nằm trong thư mục `img/imgReadme/`_

---

### 🔐 **Login**

<p align="center">
<img src="img/imgReadme/Login.png" width="70%">
</p>

### 📝 **Register**

<p align="center">
<img src="img/imgReadme/Register.png" width="70%">
</p>

---

### 🏠 **Dashboard Admin (Dark / Light)**

<p align="center">
<img src="img/imgReadme/admin_dashboard.png" width="80%">
</p>

<p align="center">
<img src="img/imgReadme/admin_lightMode_Dashboard.png" width="80%">
</p>

---

### 👤 **Quản lý người dùng**

<p align="center">
<img src="img/imgReadme/admin_manage_users.png" width="80%">
</p>

### 🏫 **Quản lý khoa**

<p align="center">
<img src="img/imgReadme/admin_manage_faculties.png" width="80%">
</p>

### 🏷️ **Quản lý lớp**

<p align="center">
<img src="img/imgReadme/admin_manage_classes.png" width="80%">
</p>

### 📚 **Quản lý môn**

<p align="center">
<img src="img/imgReadme/admin_manage_subject.png" width="80%">
</p>

### 🏢 **Quản lý phòng**

<p align="center">
<img src="img/imgReadme/admin_manage_rooms.png" width="80%">
</p>

### 📆 **Quản lý học kỳ**

<p align="center">
<img src="img/imgReadme/admin_manage_semesters.png" width="80%">
</p>

### 🕒 **Quản lý lịch**

<p align="center">
<img src="img/imgReadme/admin_manage_schedule.png" width="80%">
</p>

### 📝 **Quản lý đề xuất**

<p align="center">
<img src="img/imgReadme/admin_manage_proposals.png" width="80%">
</p>

### 🔧 **Quản lý yêu cầu**

<p align="center">
<img src="img/imgReadme/admin_manage_requests.png" width="80%">
</p>

### 🔔 **Quản lý thông báo**

<p align="center">
<img src="img/imgReadme/admin_manage_announcements.png" width="80%">
</p>

---

## 👨‍🏫 **Giao diện Giảng viên**

### 🏠 Dashboard

<p align="center">
<img src="img/imgReadme/lecturer_dashboard.png" width="80%">
</p>

### 🔄 FullCalendar – Lịch cá nhân

<p align="center">
<img src="img/imgReadme/lecturer_my_schedule.png" width="80%">
</p>

### Chi tiết lịch

<p align="center">
<img src="img/imgReadme/lecturer_detail_my_schedule.png" width="80%">
</p>

### 📝 Gửi đề xuất

<p align="center">
<img src="img/imgReadme/lecturer_register_schedule.png" width="80%">
</p>

### 🔧 Gửi yêu cầu thay đổi

<p align="center">
<img src="img/imgReadme/lecturer_request_to_admin.png" width="80%">
</p>

### 👤 Hồ sơ cá nhân

<p align="center">
<img src="img/imgReadme/lecturer_my_profile.png" width="80%">
</p>

### 🔔 Thông báo

<p align="center">
<img src="img/imgReadme/lecturer_announcements.png" width="80%">
</p>

---

# 🎉 Cảm ơn thầy/cô và hội đồng đã xem xét bài làm của nhóm 15!
