    </div> <!-- End container -->

    <?php if (isset($_SESSION['user_id'])): ?>
    <div class="bottom-nav">
        <a href="<?= BASE_URL ?>/dashboard" class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false) ? 'active' : '' ?>">
            <i class="fas fa-home"></i>
            <span>Início</span>
        </a>
        <a href="<?= BASE_URL ?>/transactions" class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], 'transactions') !== false) ? 'active' : '' ?>">
            <i class="fas fa-list"></i>
            <span>Transações</span>
        </a>
        <div style="width: 56px;"></div> <!-- Spacer for FAB -->
        <a href="<?= BASE_URL ?>/planning" class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], 'planning') !== false) ? 'active' : '' ?>">
            <i class="fas fa-chart-pie"></i>
            <span>Planos</span>
        </a>
        <a href="<?= BASE_URL ?>/more" class="nav-item <?= (strpos($_SERVER['REQUEST_URI'], 'more') !== false) ? 'active' : '' ?>">
            <i class="fas fa-ellipsis-h"></i>
            <span>Mais</span>
        </a>

        <button class="fab" onclick="location.href='<?= BASE_URL ?>/transactions/add'">
            <i class="fas fa-plus"></i>
        </button>
    </div>
    <?php endif; ?>

    <script src="<?= BASE_URL ?>/js/main.js"></script>
</body>
</html>
