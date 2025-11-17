<?php
// /functions/pagination_functions.php

/**
 * Hiển thị các nút điều khiển phân trang HTML.
 *
 * @param mixed $current_page Trang hiện tại (sẽ được ép kiểu thành int)
 * @param mixed $total_pages Tổng số trang (sẽ được ép kiểu thành int)
 * @param string $base_url URL cơ sở (ví dụ: 'manage_users.php')
 * @param int $links_to_show Số lượng link hiển thị xung quanh trang hiện tại
 * @return string HTML của các nút phân trang
 */
function render_pagination_controls($current_page, $total_pages, string $base_url = '', int $links_to_show = 2)
{
    // Ép kiểu để đảm bảo tham số đúng type
    $current_page = (int) $current_page;
    $total_pages = (int) $total_pages;

    if ($total_pages <= 1) {
        return '';
    }

    $query_params = $_GET;
    unset($query_params['page']); // Xóa tham số 'page' cũ
    $query_string = http_build_query($query_params);

    // Đảm bảo base_url có dấu ? và query_string có dấu & (nếu cần)
    $base_url = rtrim($base_url, '?') . '?';
    if (!empty($query_string)) {
        $base_url .= $query_string . '&';
    }

    $html = '<nav class="pagination-wrapper" aria-label="Page navigation">';
    $html .= '<ul class="pagination">';

    // Nút "Trang Trước"
    if ($current_page > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $base_url . 'page=' . ($current_page - 1) . '">&laquo;</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">&laquo;</span></li>';
    }

    // Nút trang 1 và dấu "..."
    if ($current_page > ($links_to_show + 1)) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $base_url . 'page=1">1</a></li>';
        if ($current_page > ($links_to_show + 2)) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }

    // Vòng lặp các trang xung quanh trang hiện tại
    for ($i = max(1, $current_page - $links_to_show); $i <= min($total_pages, $current_page + $links_to_show); $i++) {
        if ($i == $current_page) {
            $html .= '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
        } else {
            $html .= '<li class="page-item"><a class="page-link" href="' . $base_url . 'page=' . $i . '">' . $i . '</a></li>';
        }
    }

    // Nút trang cuối và dấu "..."
    if ($current_page < ($total_pages - $links_to_show)) {
        if ($current_page < ($total_pages - $links_to_show - 1)) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        $html .= '<li class="page-item"><a class="page-link" href="' . $base_url . 'page=' . $total_pages . '">' . $total_pages . '</a></li>';
    }

    // Nút "Trang Sau"
    if ($current_page < $total_pages) {
$html .= '<li class="page-item"><a class="page-link" href="' . $base_url . 'page=' . ($current_page + 1) . '">&raquo;</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">&raquo;</span></li>';
    }

    $html .= '</ul></nav>';
    return $html;
}
?>
