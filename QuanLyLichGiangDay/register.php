<?php
session_start();
if (isset($_SESSION["user_id"])) {
    header("location: index.php");
    exit;
}
$error_message = $_SESSION['register_error'] ?? '';
unset($_SESSION['register_error']);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="docs/css/auth_style.css" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Đăng Ký | Hệ Thống Quản Lý</title>
    <style>
        .login-form {
            left: 150% !important;
            opacity: 0 !important;
        }

        .register-form {
            left: 50% !important;
            opacity: 1 !important;
        }

        .btn-1 {
            background: rgba(255, 255, 255, 0.2) !important;
        }

        .btn-2 {
            background: var(--background) !important;
        }

        .col-2 {
            padding-bottom: 20px;
        }

        /* --- BẮT ĐẦU PHẦN CHỈNH SỬA MỚI --- */

        /* 1. Giữ nguyên tiêu đề lớn */
        .featured-words {
            font-size: 2.8rem;
            line-height: 1.2;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
        }

        /* 2. Làm gọn form để không cần cuộn */
        .form-title {
            margin-bottom: 12px;
            /* Giảm khoảng cách dưới tiêu đề "Tạo Tài Khoản" */
        }

        .input-box {
            margin-bottom: 10px;
            /* Giảm khoảng cách giữa các ô */
        }

        /* 3. Giảm chiều cao của các ô nhập liệu */
        .input-field {
            height: 45px;
        }

        /* --- KẾT THÚC PHẦN CHỈNH SỬA MỚI --- */

        /* 4. Giảm chiều cao của nút bấm cho đồng bộ */
        .input-submit {
            width: 100%;
            height: 45px;
            /* Giảm chiều cao từ 50px xuống 45px */
            background: linear-gradient(45deg, #4f46e5, #c026d3);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            margin-top: 5px;
        }

        .input-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(192, 38, 211, 0.4);
            background: linear-gradient(45deg, #5a50e6, #d938e0);
        }

        .input-submit i {
            transition: transform 0.3s ease;
        }

        .input-submit:hover i {
            transform: translateX(5px);
        }
    </style>
</head>

<body>
    <div class="form-containet">
        <div class="col col-1">
            <div class="image-layer">
            </div>
            <p class="featured-words">Hệ Thống Quản Lý <span>Lịch Giảng Dạy</span></p>
        </div>
        <div class="col col-2">
            <div class="btn-box">
                <button class="btn btn-1" id="login">Đăng Nhập</button>
                <button class="btn btn-2" id="register">Đăng Ký</button>
            </div>

            <div class="login-form">
                <div class="form-title">
                    <span>Đăng Nhập</span>
                </div>
                <p style="color:white; text-align:center;">Bạn đã có tài khoản? Chuyển sang trang đăng nhập.</p>
            </div>

            <div class="register-form">
                <div class="form-title">
                    <span>Tạo Tài Khoản</span>
                </div>
                <?php if ($error_message): ?>
                    <p style="color: #ff7c7c; text-align: center; margin-bottom: 10px;"><?php echo $error_message; ?></p>
                <?php endif; ?>

                <form action="handle/register_process.php" method="post" style="width:100%;">
                    <div class="form-inputs">
                        <div class="input-box">
                            <input type="text" name="full_name" class="input-field" placeholder="Họ và Tên" required>
                            <i class='bx bx-user icon'></i>
                        </div>
                        <div class="input-box">
                            <input type="text" name="username" class="input-field" placeholder="Tên đăng nhập" required>
                            <i class='bx bx-user-circle icon'></i>
                        </div>
                        <div class="input-box">
                            <input type="email" name="email" class="input-field" placeholder="Email" required>
                            <i class='bx bx-envelope icon'></i>
                        </div>
                        <div class="input-box">
                            <input type="password" name="password" class="input-field" placeholder="Mật khẩu" required>
                            <i class='bx bx-lock-alt icon'></i>
                        </div>
                        <div class="input-box">
                            <input type="password" name="confirm_password" class="input-field"
                                placeholder="Xác nhận Mật khẩu" required>
                            <i class='bx bx-lock-alt icon'></i>
                        </div>
                        <div class="input-box">
                            <button type="submit" class="input-submit">
                                <span>Đăng Ký</span>
                                <i class="bx bx-right-arrow-alt"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="docs/js/script.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const textElement = document.querySelector('.featured-words');
            const spanElement = textElement.querySelector('span');
            const mainText = "Hệ Thống Quản Lý ";
            const spanText = "Lịch Giảng Dạy";
            const typingSpeed = 100;
            const pauseDuration = 5000;

            function typeWriterAnimation() {
                textElement.childNodes[0].nodeValue = '';
                spanElement.textContent = '';
                let i = 0;
                let j = 0;

                function typeMainText() {
                    if (i < mainText.length) {
                        textElement.childNodes[0].nodeValue += mainText.charAt(i);
                        i++;
                        setTimeout(typeMainText, typingSpeed);
                    } else {
                        setTimeout(typeSpanText, typingSpeed);
                    }
                }

                function typeSpanText() {
                    if (j < spanText.length) {
                        spanElement.textContent += spanText.charAt(j);
                        j++;
                        setTimeout(typeSpanText, typingSpeed);
                    } else {
                        setTimeout(typeWriterAnimation, pauseDuration);
                    }
                }
                typeMainText();
            }
            typeWriterAnimation();
        });
    </script>
</body>

</html>