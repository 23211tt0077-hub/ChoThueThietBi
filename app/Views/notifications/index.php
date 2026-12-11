<?php
/**
 * @var string $pageTitle
 * @var array $notifications
 * @var int $unreadCount
 * @var int $currentPage
 * @var int $totalPages
 * @var int $totalRecords
 * @var int $limit
 */
require_once __DIR__ . '/../layouts/header.php';

$currentPage  = max(1, (int)($currentPage ?? 1));
$totalPages   = max(1, (int)($totalPages ?? 1));
$totalRecords = (int)($totalRecords ?? 0);
$unreadCount  = (int)($unreadCount ?? 0);
?>

<style>
    .noti-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }
    .noti-meta {
        color: #7f8c8d;
        font-size: 13.5px;
        margin-top: 4px;
    }
    .noti-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .btn-mark-all {
        padding: 9px 15px;
        background: #27ae60;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-size: 13.5px;
        font-weight: bold;
        display: inline-block;
        border: 1px solid #27ae60;
    }
    .btn-mark-all:hover {
        background: #219150;
        border-color: #219150;
    }
    .btn-delete-all {
        padding: 9px 15px;
        background: #fff;
        color: #e74c3c;
        border: 1px solid #e74c3c;
        text-decoration: none;
        border-radius: 5px;
        font-size: 13.5px;
        font-weight: bold;
        display: inline-block;
    }
    .btn-delete-all:hover {
        background: #e74c3c;
        color: #fff;
    }

    .noti-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .noti-card {
        background: #fff;
        border: 1px solid #e1e4e8;
        border-left: 4px solid #cbd5e1;
        border-radius: 8px;
        padding: 16px 20px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
    }
    .noti-card.unread {
        background: #f0f7ff;
        border-color: #bfdbfe;
        border-left: 4px solid #2980b9;
    }
    .noti-content {
        flex: 1;
        min-width: 240px;
    }
    .noti-title-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 6px;
    }
    .noti-title {
        font-size: 15.5px;
        font-weight: 700;
        color: #2c3e50;
        margin: 0;
    }
    .badge-new {
        background: #e74c3c;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
    }
    .noti-message {
        color: #475569;
        font-size: 14px;
        margin: 0 0 8px 0;
        line-height: 1.5;
    }
    .noti-time {
        font-size: 12.5px;
        color: #94a3b8;
    }

    .noti-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .btn-noti-view {
        padding: 7px 12px;
        background: #2980b9;
        color: #fff;
        text-decoration: none;
        border-radius: 5px;
        font-size: 12.5px;
        font-weight: bold;
    }
    .btn-noti-view:hover {
        background: #1f6391;
    }
    .btn-noti-read {
        padding: 7px 11px;
        background: #ecf0f1;
        color: #2c3e50;
        text-decoration: none;
        border-radius: 5px;
        font-size: 12.5px;
        font-weight: 600;
    }
    .btn-noti-read:hover {
        background: #dfe6e9;
    }
    .btn-noti-del {
        padding: 7px 11px;
        background: #fff;
        color: #e74c3c;
        border: 1px solid #f5c6cb;
        text-decoration: none;
        border-radius: 5px;
        font-size: 12.5px;
        font-weight: 600;
    }
    .btn-noti-del:hover {
        background: #e74c3c;
        color: #fff;
    }

    .empty-noti {
        background: #fff;
        padding: 45px 20px;
        text-align: center;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        color: #7f8c8d;
    }

    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 26px;
        flex-wrap: wrap;
    }
    .page-link {
        padding: 8px 14px;
        background: #fff;
        border: 1px solid #dcdde1;
        color: #2c3e50;
        text-decoration: none;
        border-radius: 5px;
        font-weight: bold;
        font-size: 13.5px;
    }
    .page-link:hover {
        background: #f1f5f9;
    }
    .page-link.active {
        background: #2980b9;
        color: #fff;
        border-color: #2980b9;
    }
</style>

<div class="noti-header">
    <div>
        <h2 style="margin: 0; color: #2c3e50;">🔔 <?= htmlspecialchars($pageTitle ?? 'Thông báo của bạn') ?></h2>
        <div class="noti-meta">
            Tổng cộng <strong><?= $totalRecords ?></strong> thông báo
            <?php if ($unreadCount > 0): ?>
                • <span style="color: #e74c3c; font-weight: bold;"><?= $unreadCount ?> chưa đọc</span>
            <?php endif; ?>
            • Trang <strong><?= $currentPage ?></strong> / <strong><?= $totalPages ?></strong>
        </div>
    </div>

    <?php if ($totalRecords > 0): ?>
        <div class="noti-header-actions">
            <a href="/DOANBe1/notification/markAllRead?page=<?= $currentPage ?>" class="btn-mark-all">
                ✓ Đánh dấu đã đọc tất cả
            </a>
            <a href="/DOANBe1/notification/deleteAll"
               class="btn-delete-all"
               onclick="return confirm('Bạn có chắc chắn muốn xóa toàn bộ thông báo không?')">
                🗑 Xóa tất cả
            </a>
        </div>
    <?php endif; ?>
</div>

<?php if (!empty($notifications)): ?>
    <div class="noti-list">
        <?php foreach ($notifications as $noti): ?>
            <?php
                $isRead    = (int)($noti['is_read'] ?? 0) === 1;
                $notiLink  = trim($noti['link'] ?? $noti['url'] ?? '');
                $notiMsg   = $noti['message'] ?? $noti['content'] ?? '';
                $createdAt = !empty($noti['created_at']) ? date('H:i - d/m/Y', strtotime($noti['created_at'])) : '';
            ?>
            <div class="noti-card <?= $isRead ? '' : 'unread' ?>">
                <div class="noti-content">
                    <div class="noti-title-row">
                        <h3 class="noti-title"><?= htmlspecialchars($noti['title'] ?? 'Thông báo hệ thống') ?></h3>
                        <?php if (!$isRead): ?>
                            <span class="badge-new">Mới</span>
                        <?php endif; ?>
                    </div>

                    <p class="noti-message"><?= nl2br(htmlspecialchars($notiMsg)) ?></p>

                    <?php if ($createdAt !== ''): ?>
                        <div class="noti-time">🕒 <?= htmlspecialchars($createdAt) ?></div>
                    <?php endif; ?>
                </div>

                <div class="noti-actions">
                    <?php if ($notiLink !== ''): ?>
                        <a href="/DOANBe1/notification/read/<?= (int)$noti['id'] ?>?page=<?= $currentPage ?>" class="btn-noti-view">
                            Xem chi tiết →
                        </a>
                    <?php endif; ?>

                    <?php if (!$isRead): ?>
                        <a href="/DOANBe1/notification/read/<?= (int)$noti['id'] ?>?stay=1&page=<?= $currentPage ?>" class="btn-noti-read">
                            ✓ Đã đọc
                        </a>
                    <?php endif; ?>

                    <a href="/DOANBe1/notification/delete/<?= (int)$noti['id'] ?>?page=<?= $currentPage ?>"
                       class="btn-noti-del"
                       onclick="return confirm('Bạn muốn xóa thông báo này?')">
                        Xóa
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($currentPage > 1): ?>
                <a href="/DOANBe1/notification?page=<?= $currentPage - 1 ?>" class="page-link">« Trước</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="/DOANBe1/notification?page=<?= $i ?>" class="page-link <?= ($i === $currentPage) ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a href="/DOANBe1/notification?page=<?= $currentPage + 1 ?>" class="page-link">Sau »</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php else: ?>
    <div class="empty-noti">
        <h3 style="margin-bottom: 8px; color: #2c3e50;">Bạn chưa có thông báo nào</h3>
        <p style="margin-bottom: 18px;">Các cập nhật về đơn hàng, thanh toán và ưu đãi sẽ hiển thị tại đây.</p>
        <a href="/DOANBe1" class="btn-noti-view">Quay về trang chủ</a>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>