<?php
$books = [
    ["id" => 1, "title" => "Lập trình PHP & MySQL", "author" => "Nguyễn Văn A", "category" => "Công nghệ", "price" => 120000],
    ["id" => 2, "title" => "Docker Thực Chiến", "author" => "Trần Minh B", "category" => "DevOps", "price" => 185000],
    ["id" => 3, "title" => "Git & GitHub Cơ Bản", "author" => "Lê Hoàng C", "category" => "Công nghệ", "price" => 95000],
    ["id" => 4, "title" => "Phát Triển Phần Mềm Nguồn Mở", "author" => "Phạm Quốc D", "category" => "Giáo trình", "price" => 110000],
    ["id" => 5, "title" => "Python Flask Cho Người Mới", "author" => "Võ Thanh E", "category" => "Lập trình", "price" => 145000],
];

$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$filteredBooks = array_filter($books, function ($book) use ($keyword) {
    if ($keyword === '') {
        return true;
    }
    $search = function ($text, $q) {
        return function_exists('mb_stripos') ? mb_stripos($text, $q) !== false : stripos($text, $q) !== false;
    };
    return $search($book['title'], $keyword)
        || $search($book['author'], $keyword)
        || $search($book['category'], $keyword);
});
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookstore - DH52300471</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 24px; color: #222; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        h1 { margin-top: 0; color: #1a56db; }
        .meta { color: #555; margin-bottom: 18px; font-size: 14px; }
        form { display: flex; gap: 8px; margin-bottom: 20px; }
        input[type="text"] { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; }
        button { padding: 10px 18px; background: #1a56db; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
        button:hover { background: #1444b0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e2e8f0; padding: 12px; text-align: left; }
        th { background: #1a56db; color: #fff; }
        tr:nth-child(even) { background: #f8fafc; }
        .price { color: #d97706; font-weight: bold; }
        .empty { text-align: center; color: #888; padding: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Bookstore - Quản Lý Sách</h1>
        <p class="meta">
            Sinh viên: <strong>Huỳnh Nhật Anh Hào</strong> | MSSV: <strong>DH52300471</strong> | PHP <?php echo phpversion(); ?>
        </p>

        <form method="GET">
            <input type="text" name="q" placeholder="Tìm theo tên sách, tác giả hoặc thể loại..." value="<?php echo htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8'); ?>">
            <button type="submit">Tìm kiếm</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên sách</th>
                    <th>Tác giả</th>
                    <th>Thể loại</th>
                    <th>Giá bán</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($filteredBooks)): ?>
                    <tr><td colspan="5" class="empty">Không tìm thấy sách phù hợp.</td></tr>
                <?php else: ?>
                    <?php foreach ($filteredBooks as $book): ?>
                        <tr>
                            <td><?php echo $book['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                            <td><?php echo htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars($book['category'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="price"><?php echo number_format($book['price'], 0, ',', '.'); ?> đ</td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>