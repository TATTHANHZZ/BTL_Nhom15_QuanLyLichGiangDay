<?php
// /views/_templates/_footer.php
?>

    </div> <script>
    // Đặt trong IIFE (Immediately Invoked Function Expression) để tránh xung đột
    (function () {
        
        // --- 1. Xử lý Chế độ Sáng/Tối (Dark Mode) ---
        const themeToggle = document.getElementById('theme-toggle');
        if (themeToggle) {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            if (currentTheme === 'dark') {
                themeToggle.checked = true;
            }
            themeToggle.addEventListener('change', function (e) {
                if (e.target.checked) {
                    document.documentElement.setAttribute('data-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                } else {
                    document.documentElement.setAttribute('data-theme', 'light');
                    localStorage.setItem('theme', 'light');
                }
                document.dispatchEvent(new CustomEvent('themeChanged'));
            });
        }

        // --- 2. Xử lý Bật/Tắt Sidebar (Collapsible Sidebar) ---
        const hamburgerMenu = document.getElementById('hamburger-menu');
        const body = document.body;
        
        if (hamburgerMenu) {
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (window.innerWidth > 768) {
                if (isCollapsed) {
                    body.classList.add('sidebar-collapsed');
                } else {
                    body.classList.remove('sidebar-collapsed');
                }
            } else {
                body.classList.add('sidebar-collapsed');
                body.classList.remove('sidebar-toggled');
            }

            hamburgerMenu.addEventListener('click', function () {
                if (window.innerWidth > 768) {
                    body.classList.toggle('sidebar-collapsed');
                    localStorage.setItem('sidebarCollapsed', body.classList.contains('sidebar-collapsed'));
                } else {
                    body.classList.toggle('sidebar-toggled');
                    body.classList.remove('sidebar-collapsed');
                }
            });
        }

        // --- 3. Xử lý Menu Người dùng (User Profile Dropdown) ---
        const userProfileMenu = document.getElementById('user-profile-menu');
        if (userProfileMenu) {
            const dropdownTrigger = userProfileMenu.querySelector('.user-profile-name');
            
            dropdownTrigger.addEventListener('click', function (e) {
                e.stopPropagation();
                userProfileMenu.classList.toggle('active');
            });

            document.addEventListener('click', function (e) {
                if (!userProfileMenu.contains(e.target) && userProfileMenu.classList.contains('active')) {
                    userProfileMenu.classList.remove('active');
                }
            });
        }

        // --- 4. Xử lý Responsive trên Di động ---
        const mainContent = document.querySelector('.main-content');
        if (mainContent && window.innerWidth <= 768) {
            mainContent.addEventListener('click', function () {
                if (body.classList.contains('sidebar-toggled')) {
                    body.classList.remove('sidebar-toggled');
                }
            });
        }

    })(); // Kết thúc IIFE
    </script>


    <script>
    (function() {
        /**
         * Cập nhật trạng thái "active" trên menu sidebar
         */
        function updateActiveLink(url) {
            const cleanUrl = url.split('?')[0].split('/').pop();
            const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
            
            sidebarLinks.forEach(link => {
                const linkHref = link.getAttribute('href').split('?')[0];
                if (linkHref === cleanUrl) {
                    link.closest('li').classList.add('active');
                } else {
                    link.closest('li').classList.remove('active');
                }
            });
        }
        
        /**
         * Đóng tất cả các modal đang mở
         */
        function closeAllModals() {
            document.querySelectorAll('.modal').forEach(modal => {
                if (modal.style.display === 'block') {
                    modal.style.display = 'none';
                }
            });
        }

        /**
         * Hàm chính để tải nội dung bằng AJAX (Load Content)
         */
        async function loadContent(url, pushToHistory = true) {
            let contentContainer = document.querySelector('.main-content');
            if (!contentContainer) {
                console.error("Không tìm thấy container '.main-content'.");
                window.location.href = url;
                return;
            }

            contentContainer.style.opacity = '0.5';
            
            try {
                // SỬA LỖI 404: Xây dựng URL chuẩn
                const currentUrl = new URL(window.location.href);
                const nextUrl = new URL(url, currentUrl);
                
                const ajaxUrl = new URL(nextUrl.href); // Sao chép URL
                ajaxUrl.searchParams.set('ajax', '1');

                const response = await fetch(ajaxUrl.href);
                if (!response.ok) {
                    // Nếu lỗi 404, tải lại trang bình thường để hiển thị lỗi 404
                    if (response.status === 404) {
                        console.error("Lỗi 404. Đang tải lại trang:", ajaxUrl.href);
                        window.location.href = url;
                        return;
                    }
                    throw new Error(`Lỗi mạng: ${response.statusText}`);
                }
                
                const html = await response.text();
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = html;

                const newMainContent = tempDiv.querySelector('.main-content');
                const newModals = tempDiv.querySelectorAll('.modal');
                const newScripts = tempDiv.querySelectorAll('.main-content script, .main-content + script, .modal + script');
                
                if (newMainContent) {
                    document.querySelectorAll('.modal').forEach(modal => modal.remove());
                    document.querySelectorAll('script[data-ajax="true"]').forEach(s => s.remove());

                    contentContainer.outerHTML = newMainContent.outerHTML;
                    
                    newModals.forEach(modal => document.body.appendChild(modal));

                    contentContainer = document.querySelector('.main-content');
                    newScripts.forEach(script => {
                        const newScript = document.createElement('script');
                        newScript.type = 'text/javascript'; 
                        newScript.setAttribute('data-ajax', 'true'); 
                        
                        if (script.src) {
                            newScript.src = script.src;
                            newScript.async = false; 
                            document.body.appendChild(newScript);
                        } else {
                            newScript.innerHTML = script.innerHTML;
                            document.body.appendChild(newScript); 
                        }
                    });

                    const newTitle = newMainContent.querySelector('h1')?.innerText.trim() || 'Hệ Thống';
                    document.title = `${newTitle} - Đại học Đại Nam`;
                    
                    if (pushToHistory) {
                        history.pushState({ path: nextUrl.href }, '', nextUrl.href);
                    }
                    
                    updateActiveLink(nextUrl.href);
                } else {
                    throw new Error("HTML trả về không hợp lệ (không tìm thấy '.main-content').");
                }
                
            } catch (error) {
                console.error('Lỗi tải trang AJAX:', error);
                window.location.href = url;
            }
        }

        // --- BỘ LẮNG NGHE SỰ KIỆN (EVENT DELEGATION) ---

        // 1. Bắt các cú CLICK
        document.addEventListener('click', function(e) {
            // Link sidebar
            const sidebarLink = e.target.closest('.sidebar-menu a');
            if (sidebarLink && !sidebarLink.href.includes('logout_process.php')) {
                e.preventDefault(); 
                loadContent(sidebarLink.href);
                return;
            }

            // Link phân trang
            const paginationLink = e.target.closest('.main-content .pagination a');
            if (paginationLink) {
                e.preventDefault(); 
                loadContent(paginationLink.href);
                return;
            }

            // Link "Xóa tìm" / "Xóa lọc"
            const clearFilterLink = e.target.closest('.main-content a.btn-secondary');
            if (clearFilterLink && (clearFilterLink.href.includes('manage_') || clearFilterLink.href.includes('dashboard'))) {
                e.preventDefault();
                loadContent(clearFilterLink.href);
                return;
            }

            // === SỬA LỖI FLICKER KHI BẤM LINK HEADER (VÍ DỤ: NÚT CHUÔNG) ===
            // 4. Bắt các link trên header (bất kỳ link nào không ở sidebar/main-content)
            const headerLink = e.target.closest('a');
            
            if (headerLink && 
                !headerLink.href.includes('logout_process.php') && // Loại trừ logout
                headerLink.href && // Đảm bảo có href
                !headerLink.closest('.sidebar-menu') && // Không phải link sidebar
                !headerLink.closest('.main-content') && // Không phải link trong content
                !headerLink.closest('.modal')) // Không phải link trong modal
            {
                
                e.preventDefault(); // Luôn ngăn hành động mặc định
                
                // Lấy URL tuyệt đối của link đã click
                const linkUrl = new URL(headerLink.href);
                // Lấy URL tuyệt đối của trang hiện tại
                const currentUrl = new URL(window.location.href);

                // Chỉ tải lại nội dung nếu URL (cả pathname và search params)
                // THỰC SỰ KHÁC với trang hiện tại.
                if (linkUrl.href !== currentUrl.href) {
                    loadContent(headerLink.href);
                }
                
                // Nếu URL giống hệt nhau (ví dụ: bấm link 'Thông báo'
                // khi đã ở trang 'Thông báo'), thì không làm gì cả.
                // (e.preventDefault() đã ngăn F5 và flicker)
                
                return;
            }
            // === KẾT THÚC SỬA LỖI ===

        });
        
        // 2. BẮT CÁC CÚ SUBMIT FORM (ĐÃ SỬA LỖI CONFIRM)
        document.addEventListener('submit', async function(e) {
            const form = e.target.closest('.main-content form, .modal form');
            if (!form) return;
            
            // Ngăn submit mặc định
            e.preventDefault(); 
            
            // === SỬA LỖI HỦY (BẮT ĐẦU) ===
            // Tự động kiểm tra xem có phải form 'delete' không
            const actionInput = form.querySelector('input[name="action"][value="delete"]');
            
            if (actionInput) {
                // Nếu là form delete, HỎI XÁC NHẬN
                if (!confirm('Bạn có chắc chắn muốn xóa?')) {
                    return; // Người dùng bấm "Hủy", dừng lại ngay
                }
            }
            // === SỬA LỖI HỦY (KẾT THÚC) ===

            // Tương tự, kiểm tra form 'set_active'
            const activeInput = form.querySelector('input[name="action"][value="set_active"]');
            if (activeInput) {
                if (!confirm('Bạn có chắc muốn kích hoạt học kỳ này?')) {
                    return; // Người dùng bấm "Hủy"
                }
            }
            
            // Tương tự, kiểm tra form 'approve' (Duyệt)
            const approveInput = form.querySelector('input[name="action"][value="approve"]');
            if (approveInput) {
                if (!confirm('Bạn có chắc muốn DUYỆT yêu cầu này?')) {
                    return; 
                }
            }
            
            // Tương tự, kiểm tra form 'reject' (Từ chối)
            const rejectInput = form.querySelector('input[name="action"][value="reject"]');
            if (rejectInput) {
                if (!confirm('Bạn có chắc muốn TỪ CHỐI yêu cầu này?')) {
                    return;
                }
            }
            
            // Tương tự, kiểm tra form 'reject_proposal' (Từ chối đề xuất)
            const rejectProposalInput = form.querySelector('input[name="action"][value="reject_proposal"]');
            if (rejectProposalInput) {
                if (!confirm('Bạn có chắc muốn TỪ CHỐI đề xuất này?')) {
                    return;
                }
            }
            
            // Tương tự, kiểm tra form 'approve_proposal' (Duyệt đề xuất)
            const approveProposalInput = form.querySelector('input[name="action"][value="approve_proposal"]');
            if (approveProposalInput) {
                if (!confirm('Bạn có chắc muốn DUYỆT đề xuất này?')) {
                    return;
                }
            }

            const method = form.getAttribute('method') ? form.getAttribute('method').toUpperCase() : 'GET';
            const actionUrl = form.getAttribute('action'); 
            if (!actionUrl) {
                console.error("Form không có thuộc tính 'action'.");
                return;
            }

            if (method === 'GET') {
                // === XỬ LÝ FORM GET (TÌM KIẾM, LỌC) ===
                const formData = new FormData(form);
                const params = new URLSearchParams(formData);
                const url = actionUrl.split('?')[0] + '?' + params.toString();
                loadContent(url);
            
            } else if (method === 'POST') {
                // === XỬ LÝ FORM POST (THÊM, SỬA, XÓA) ===
                const submitButton = form.querySelector('button[type="submit"]');

                const formData = new FormData(form);
                const action = formData.get('action'); // Lấy 'action' từ form
                
                if (submitButton) submitButton.disabled = true;

                formData.append('ajax', '1');
  
                try {
                    const response = await fetch(actionUrl, { 
                        method: 'POST',
                        body: formData
                    });
                    
                    if (!response.ok) {
                        throw new Error(`Lỗi mạng: ${response.status}`);
                    }
                    
                    const result = await response.json(); 
                    
                    if (result.status === 'success') {
                        // SỬA LỖI 404: Xử lý riêng cho 'set_active'
                        // CHỈ chuyển hướng đặc biệt KHI action là 'set_active'.
                        if (action === 'set_active' && result.redirect_url) {
                            // Chuyển hướng đến URL được chỉ định (manage_schedule.php)
                            loadContent(result.redirect_url); 
                        } else {
                            // Tải lại trang hiện tại (cho add, edit, delete)
                            loadContent(window.location.href, false); 
                        }
                        closeAllModals(); 
                        
                    } else {
                        alert('Lỗi: ' + result.message);
                    }
                    
                } catch (error) {
                    console.error('Lỗi khi submit POST:', error);
                    alert('Đã xảy ra lỗi không mong muốn. Vui lòng kiểm tra console.');
                } finally {
                    if (submitButton) submitButton.disabled = false; 
                }
            }
        });

        // 3. Xử lý nút Back/Forward
        window.addEventListener('popstate', function(e) {
            if (e.state && e.state.path) {
                loadContent(e.state.path, false);
            } else if (window.location.pathname.includes('/admin/') || window.location.pathname.includes('/lecturer/')) {
                loadContent(window.location.href, false);
            }
        });

    })();
    </script>
    
    </body>
</html>