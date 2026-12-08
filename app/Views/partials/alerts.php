<?php if (session()->getFlashdata('sukses')): ?>
    <div class="lk-alert lk-alert-success" role="alert">
        <?= esc(session()->getFlashdata('sukses')) ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="lk-alert lk-alert-error" role="alert">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors') && is_array(session()->getFlashdata('errors'))): ?>
    <div class="lk-alert lk-alert-error" role="alert">
        <?php foreach (session()->getFlashdata('errors') as $err): ?>
            <div><?= esc($err) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
