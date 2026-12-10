<?php
$installations = $installations ?? $photos ?? [];
?>
<section class="security-gallery section-padding" id="instalaciones" aria-label="Instalaciones realizadas">
  <div class="container">
    <span class="section-badge">Trabajo en campo</span>
    <div class="accordion security-installations" id="securityInstallations">
      <?php foreach ($installations as $installation): ?>
        <?php
        $photosList = $installation['photos'] ?? [];
        $layout = $installation['layout'] ?? 'featured';
        $isUniform = in_array($layout, ['uniform', 'landscape'], true);
        $imageDirectory = $installation['image_directory'] ?? 'assets/img/seguridad';
        ?>
        <div class="accordion-item">
          <h2 class="accordion-header" id="<?= e($installation['header_id']) ?>">
            <button class="accordion-button" type="button" data-bs-toggle="collapse"
              data-bs-target="#<?= e($installation['id']) ?>" aria-expanded="true" aria-controls="<?= e($installation['id']) ?>">
              <span class="security-installations-icon" aria-hidden="true"><i class="bi <?= e($installation['icon']) ?>"></i></span>
              <span class="security-installations-label">
                <span class="security-installations-title"><?= e($installation['title']) ?></span>
                <span class="security-installations-summary"><?= e($installation['summary_prefix'] . ' · ' . count($photosList) . ' fotografías') ?></span>
              </span>
            </button>
          </h2>
          <div id="<?= e($installation['id']) ?>" class="accordion-collapse collapse show" role="region" aria-labelledby="<?= e($installation['header_id']) ?>">
            <div class="accordion-body">
              <p class="mb-4"><?= e($installation['intro']) ?></p>
              <div class="security-gallery-grid<?= $isUniform ? ' security-gallery-grid--uniform' : '' ?><?= $layout === 'landscape' ? ' security-gallery-grid--landscape' : '' ?>">
                <?php foreach ($photosList as $photo): ?>
                  <?php
                  $path = $imageDirectory . '/' . $photo['file'];
                  $full = asset($path . '-960.webp');
                  $small = asset($path . '-480.webp');
                  $desktopSize = $isUniform ? '25vw' : ($photo['id'] === 'monitoreo' ? '60vw' : '40vw');
                  ?>
                  <figure class="security-photo security-photo--<?= e($photo['id']) ?>">
                    <a class="security-photo-link" href="<?= e($full) ?>" data-security-photo aria-label="<?= e('Ampliar fotografía: ' . $photo['title']) ?>">
                      <img src="<?= e($small) ?>" srcset="<?= e($small) ?> 480w, <?= e($full) ?> <?= e((string) $photo['width']) ?>w"
                        sizes="(max-width: 767px) calc(100vw - 24px), (max-width: 991px) 50vw, <?= e($desktopSize) ?>"
                        width="<?= e($photo['width']) ?>" height="<?= e($photo['height']) ?>"
                        alt="<?= e($photo['alt']) ?>" loading="lazy" decoding="async">
                      <span class="security-photo-expand" aria-hidden="true"><i class="bi bi-arrows-fullscreen"></i></span>
                    </a>
                    <figcaption>
                      <h3><?= e($photo['title']) ?></h3>
                      <p><?= e($photo['description']) ?></p>
                    </figcaption>
                  </figure>
                <?php endforeach ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach ?>
    </div>
  </div>
</section>

<div class="modal fade security-photo-modal" id="securityPhotoModal" tabindex="-1" aria-labelledby="securityPhotoTitle" aria-describedby="securityPhotoCaption" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title h5" id="securityPhotoTitle">Fotografía de instalación</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar fotografía"></button>
      </div>
      <div class="modal-body">
        <img class="security-photo-full" alt="" hidden>
        <p id="securityPhotoCaption" class="mt-3 mb-0"></p>
      </div>
    </div>
  </div>
</div>
