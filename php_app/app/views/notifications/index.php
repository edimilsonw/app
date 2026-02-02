<?php require_once '../app/views/layouts/header.php'; ?>
<div class="card">
    <h2>Notificações</h2>

    <?php if(empty($data['notifications'])): ?>
        <p>Você não tem novas notificações.</p>
    <?php else: ?>
        <ul class="notification-list">
            <?php foreach($data['notifications'] as $notif): ?>
                <li class="notification-item">
                    <p class="notif-msg"><?php echo $notif->message; ?></p>
                    <small class="notif-date"><?php echo date('d/m/Y H:i', strtotime($notif->created_at)); ?></small>
                    <a href="<?php echo BASE_URL; ?>/notifications/mark_read/<?php echo $notif->id; ?>" class="btn btn-sm btn-outline check-btn"><i class="fas fa-check"></i></a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

<style>
.notification-item {
    padding: 15px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.notif-msg { flex: 1; margin-right: 10px; }
.notif-date { color: #888; margin-right: 15px; }
</style>
<?php require_once '../app/views/layouts/footer.php'; ?>
