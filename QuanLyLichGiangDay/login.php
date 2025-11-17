<?php
session_start();
if (isset($_SESSION["user_id"])) { header("location: index.php"); exit; }

$error_message = $_SESSION['login_error'] ?? '';
$success_message = $_SESSION['login_success'] ?? '';
unset($_SESSION['login_error'], $_SESSION['login_success']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="docs/css/auth_style.css" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <title>Đăng Nhập | Hệ Thống Quản Lý</title>
    <style>
        /* Thêm các style đã chỉnh sửa từ trang đăng ký */
        .col-2 {
            padding-bottom: 20px;
        }
        
        /* 1. Tăng kích thước và làm nổi bật tiêu đề */
        .featured-words {
            font-size: 2.8rem; /* Tăng kích thước chữ */
            line-height: 1.2;  /* Điều chỉnh chiều cao dòng cho phù hợp */
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5); /* Thêm bóng để chữ dễ đọc hơn */
        }
        
        /* 2. Làm gọn form để không cần cuộn */
        .login-form .form-title {
            margin-bottom: 20px; /* Tăng khoảng cách một chút cho cân đối vì form ngắn hơn */
        }
        .login-form .input-box {
            margin-bottom: 20px; /* Tăng khoảng cách một chút cho cân đối */
        }

        /* 3. Giảm chiều cao của các ô nhập liệu */
        .input-field {
            height: 45px;
        }

        /* 4. Giảm chiều cao của nút bấm cho đồng bộ */
        .input-submit {
            width: 100%;
            height: 45px; /* Giảm chiều cao từ 50px xuống 45px */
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
            margin-top: 15px; /* Thêm khoảng cách trên nút bấm */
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
                <?php if ($error_message): ?><p style="color: #ff7c7c; text-align: center; margin-bottom: 10px;"><?php echo $error_message; ?></p><?php endif; ?>
                <?php if ($success_message): ?><p style="color: #a6ffae; text-align: center; margin-bottom: 10px;"><?php echo $success_message; ?></p><?php endif; ?>
                
                <form action="handle/login_process.php" method="post" style="width:100%;">
                    <div class="form-inputs">
                        <div class="input-box">
                            <input type="text" name="username" class="input-field" placeholder="Tên đăng nhập" required>
                            <i class='bx bx-user icon'></i>
                        </div>
                        <div class="input-box">
                            <input type="password" name="password" class="input-field" placeholder="Mật khẩu" required>
                            <i class='bx bx-lock-alt icon'></i>
                        </div>
                        <div class="input-box">
                            <button type="submit" class="input-submit">
                                <span>Đăng Nhập</span>
                                <i class="bx bx-right-arrow-alt"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="register-form">
                 <div class="form-title">
                    <span>Đăng Ký</span>
                </div>
                <p style="color:white; text-align:center;">Chuyển sang trang đăng ký để tạo tài khoản mới.</p>
            </div>
        </div>
    </div>
    <script src="docs/js/script.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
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