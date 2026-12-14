<?php require_once VIEW_ROOT . '/includes/header.php'; ?>

<div class="results">
    <h2>Favorites</h2>

    <?php if(!$uploads): ?>
        <p class="site-notice">You don't have any favorites.</p>
    <?php else: ?>
        <?php foreach($uploads as $upload): ?>
            <div class="result">
                <div id="profile-picture">
                    <?php if(is_video($upload->upload_file)): ?>
                        <img src="<?php echo BASE_URL; ?>/uploads/thumbnails/<?php echo escape($upload->upload_thumbnail); ?>" alt="<?php echo escape($upload->upload_title); ?>">
                    <?php else: ?>
                        <img src="<?php echo BASE_URL; ?>/uploads/uploads/<?php echo escape($upload->upload_file); ?>" alt="<?php echo escape($upload->upload_file); ?>">
                    <?php endif; ?>
                </div>
                <div id="user-info">
                    <h3><a href="<?= base_url('/view?id=' . escape($upload->upload_id)) ?>"><?= escape($upload->upload_title) ?></a></h3>
                    <h5>
                        By <a href="<?= base_url('/profile?u=' . escape($upload->user_username)) ?>"><?= escape($upload->user_username) ?></a>
                        on <?= Core\Date::format($upload->upload_date) ?>
                    </h5>
                    <h5><?= ($upload->upload_views == 1) ? escape($upload->upload_views) . ' View' : escape($upload->upload_views) . ' Views' ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once VIEW_ROOT . '/includes/footer.php'; ?>
