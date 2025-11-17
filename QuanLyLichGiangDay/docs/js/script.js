const loginBtn = document.querySelector("#login");
const registerBtn = document.querySelector("#register");

// Khi người dùng nhấn nút Đăng Nhập, chuyển họ đến trang login.php
loginBtn.addEventListener('click', () => {
    // Chỉ chuyển trang nếu không phải đang ở trang login rồi
    if (!window.location.pathname.endsWith('login.php')) {
        window.location.href = 'login.php';
    }
});

// Khi người dùng nhấn nút Đăng Ký, chuyển họ đến trang register.php
registerBtn.addEventListener('click', () => {
    // Chỉ chuyển trang nếu không phải đang ở trang register rồi
    if (!window.location.pathname.endsWith('register.php')) {
        window.location.href = 'register.php';
    }
});
