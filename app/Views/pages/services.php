<?php
$servicePages = array_values(array_filter($pages, static fn ($item) => isset($item['service'])));
$byFile = [];
foreach ($servicePages as $item) {
    $byFile[$item['file']] = $item;
}
$cctv = $byFile['seguridad.html'] ?? null;
$support = $byFile['soporte-tecnico.html'] ?? null;
$web = $byFile['desarrollo-web.html'] ?? null;
$compact = array_values(array_filter([
    $byFile['redes.html'] ?? null,
    $byFile['desarrollo-software.html'] ?? null,
    $byFile['consultoria-ti.html'] ?? null,
]));
$waBase = 'https://wa.me/' . ltrim($site['telephone'], '+');
?>
<section class="services-section section-padding" id="servicios">
  <div class="container">
    <div class="section-header">
      <span class="section-badge"><i class="bi bi-grid-1x2" aria-hidden="true"></i> Nuestros servicios</span>
      <h2>Cámaras, computadoras y <span class="text-gradient">presencia en línea</span></h2>
      <p>Elige el servicio que necesitas en Córdoba, Veracruz. Revisa su alcance y la información necesaria para cotizar.</p>
    </div>

    <div class="bento-grid stagger-children">
      <?php if ($cctv): ?>
        <div class="bento-item bento-item--cctv">
          <article class="service-card bento-card bento-card--cctv h-100">
            <div class="bento-card-head">
              <div class="service-card-icon"><i class="bi bi-camera-video" aria-hidden="true"></i></div>
              <span class="bento-pill">Instalación en campo</span>
            </div>
            <h3 class="h4"><?= e($cctv['label']) ?></h3>
            <p><?= e($cctv['description']) ?></p>
            <div class="bento-photos">
              <figure class="bento-photo">
                <img src="<?= e(asset('assets/img/seguridad/monitor-vigilancia-480.webp')) ?>" width="480" height="271" loading="lazy" decoding="async" alt="Monitor de videovigilancia con múltiples canales instalados por Clicomputer.">
              </figure>
              <figure class="bento-photo">
                <img src="<?= e(asset('assets/img/seguridad/camara-detalle-480.webp')) ?>" width="480" height="639" loading="lazy" decoding="async" alt="Cámara de seguridad montada con caja de conexiones bajo estructura metálica.">
              </figure>
            </div>
            <ul class="bento-checklist">
              <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> NVR / DVR y respaldo</li>
              <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Vista remota en celular</li>
              <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Hogar, comercio e industria</li>
            </ul>
            <a class="service-card-link" href="/<?= e($cctv['file']) ?>">Ver <?= e($cctv['label']) ?> e instalaciones <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </article>
        </div>
      <?php endif ?>

      <?php if ($support): ?>
        <div class="bento-item bento-item--support">
          <article class="service-card bento-card h-100">
            <div class="bento-card-head">
              <div class="service-card-icon"><i class="bi <?= e($support['icon'] ?? 'bi-tools') ?>" aria-hidden="true"></i></div>
              <span class="bento-pill">Diagnóstico previo</span>
            </div>
            <h3 class="h4"><?= e($support['label']) ?></h3>
            <p><?= e($support['description']) ?></p>
            <div class="bento-terminal" aria-hidden="true">
              <div class="bento-terminal-cmd">$ clicomputer diagnostico --equipo</div>
              <div><span class="bento-terminal-ok">[OK]</span> Revisión de hardware y temperatura</div>
              <div><span class="bento-terminal-ok">[OK]</span> Evaluación SSD / RAM y sistema</div>
              <div><span class="bento-terminal-ok">[OK]</span> Mantenimiento y respaldo acordado</div>
            </div>
            <ul class="bento-checklist">
              <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Equipos lentos o con fallas</li>
              <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Mejora de SSD y memoria</li>
            </ul>
            <a class="service-card-link" href="/<?= e($support['file']) ?>">Ver <?= e($support['label']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </article>
        </div>
      <?php endif ?>

      <?php if ($web): ?>
        <div class="bento-item bento-item--web">
          <article class="service-card bento-card h-100">
            <div class="bento-web-layout">
              <div>
                <div class="bento-card-head">
                  <div class="service-card-icon"><i class="bi <?= e($web['icon'] ?? 'bi-globe2') ?>" aria-hidden="true"></i></div>
                  <span class="bento-pill">Presencia digital</span>
                </div>
                <h3 class="h4"><?= e($web['label']) ?></h3>
                <p><?= e($web['description']) ?></p>
                <ul class="bento-checklist">
                  <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Diseño adaptable a móviles</li>
                  <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Estructura SEO local</li>
                  <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Contacto directo a WhatsApp</li>
                </ul>
                <a class="service-card-link" href="/<?= e($web['file']) ?>">Ver <?= e($web['label']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
              </div>
              <div class="bento-browser" aria-hidden="true">
                <div class="bento-browser-top">
                  <div class="hero-visual-dots"><span></span><span></span><span></span></div>
                  <div class="bento-browser-url">https://tunegocio.com</div>
                </div>
                <div class="bento-browser-body">
                  <div class="bento-metric-box"><strong>Móvil</strong><span>Lectura clara en cualquier pantalla</span></div>
                  <div class="bento-metric-box"><strong>SEO</strong><span>Servicios visibles en buscadores</span></div>
                  <div class="bento-metric-box"><strong>Directo</strong><span>Botón rápido a tu WhatsApp</span></div>
                </div>
              </div>
            </div>
          </article>
        </div>
      <?php endif ?>

      <?php foreach ($compact as $service): ?>
        <div class="bento-item bento-item--compact">
          <article class="service-card bento-card h-100">
            <div class="bento-card-head">
              <div class="service-card-icon"><i class="bi <?= e($service['icon'] ?? 'bi-gear') ?>" aria-hidden="true"></i></div>
            </div>
            <h3 class="h4"><?= e($service['label']) ?></h3>
            <p><?= e($service['description']) ?></p>
            <a class="service-card-link" href="/<?= e($service['file']) ?>">Ver <?= e($service['label']) ?> <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
          </article>
        </div>
      <?php endforeach ?>
    </div>

    <div class="usecase-box" data-usecase-switcher>
      <div class="usecase-header">
        <h3>¿Para qué tipo de espacio buscas solución?</h3>
        <div class="usecase-tabs" role="tablist" aria-label="Soluciones según tipo de espacio">
          <button type="button" class="usecase-tab" role="tab" id="tab-hogar" aria-selected="true" aria-controls="panel-hogar">
            <i class="bi bi-house-door" aria-hidden="true"></i> Hogar
          </button>
          <button type="button" class="usecase-tab" role="tab" id="tab-negocio" aria-selected="false" aria-controls="panel-negocio" tabindex="-1">
            <i class="bi bi-shop" aria-hidden="true"></i> Negocio y oficina
          </button>
          <button type="button" class="usecase-tab" role="tab" id="tab-industria" aria-selected="false" aria-controls="panel-industria" tabindex="-1">
            <i class="bi bi-building" aria-hidden="true"></i> Industria y bodega
          </button>
        </div>
      </div>

      <div class="usecase-panel" role="tabpanel" id="panel-hogar" aria-labelledby="tab-hogar">
        <div>
          <h4>Protección y equipos listos en casa</h4>
          <ul class="usecase-list">
            <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Cámaras exteriores con vista en tu teléfono y alertas de movimiento.</li>
            <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Mantenimiento y optimización de laptops o PCs de estudio y trabajo.</li>
            <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Mejora de cobertura Wi-Fi en habitaciones y áreas de trabajo en casa.</li>
          </ul>
          <div class="usecase-actions">
            <a class="btn btn-primary-custom" href="<?= e($waBase) ?>?text=<?= rawurlencode('Hola, me gustaría cotizar una solución para mi hogar en Córdoba.') ?>" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp" aria-hidden="true"></i> Cotizar para hogar</a>
            <a class="btn btn-outline-custom" href="/seguridad.html#aeropistaPhotos">Ver instalación residencial</a>
          </div>
        </div>
        <aside class="usecase-side-card">
          <small>Caso real en Córdoba</small>
          <strong>Vivienda en Zona Aeropista</strong>
          <p>Instalación de cámaras exteriores de doble lente y domo en techo con cajas de registro protegidas.</p>
          <a class="usecase-side-link" href="/seguridad.html#aeropistaPhotos">Explorar galería residencial <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </aside>
      </div>

      <div class="usecase-panel" role="tabpanel" id="panel-negocio" aria-labelledby="tab-negocio" hidden>
        <div>
          <h4>Operación continua y presencia profesional</h4>
          <ul class="usecase-list">
            <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Videovigilancia de accesos, caja y áreas de atención con grabación continua.</li>
            <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Página web enfocada en tus servicios y contacto directo con clientes locales.</li>
            <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Red cableada y Wi-Fi ordenado para equipos de oficina y puntos de venta.</li>
          </ul>
          <div class="usecase-actions">
            <a class="btn btn-primary-custom" href="<?= e($waBase) ?>?text=<?= rawurlencode('Hola, me gustaría cotizar un servicio para mi negocio en Córdoba.') ?>" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp" aria-hidden="true"></i> Cotizar para negocio</a>
            <a class="btn btn-outline-custom" href="/desarrollo-web.html">Ver desarrollo web</a>
          </div>
        </div>
        <aside class="usecase-side-card">
          <small>Proyecto destacado</small>
          <strong>Sitio web y sistemas empresariales</strong>
          <p>Desde páginas informativas claras hasta sistemas de inventarios y control operativo a la medida.</p>
          <a class="usecase-side-link" href="/proyectos.html">Ver portafolio de proyectos <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </aside>
      </div>

      <div class="usecase-panel" role="tabpanel" id="panel-industria" aria-labelledby="tab-industria" hidden>
        <div>
          <h4>Cobertura amplia y cableado estructurado</h4>
          <ul class="usecase-list">
            <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Montaje en estructuras metálicas, naves y patios con canalización protegida.</li>
            <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Monitoreo multicanal en sitio y respaldo en grabadores NVR/DVR.</li>
            <li><i class="bi bi-check2-circle" aria-hidden="true"></i> Software de inventarios, reportes e infraestructura de red empresarial.</li>
          </ul>
          <div class="usecase-actions">
            <a class="btn btn-primary-custom" href="<?= e($waBase) ?>?text=<?= rawurlencode('Hola, necesito cotizar un proyecto para empresa o bodega.') ?>" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp" aria-hidden="true"></i> Cotizar proyecto industrial</a>
            <a class="btn btn-outline-custom" href="/seguridad.html#industrialPhotos">Ver instalación industrial</a>
          </div>
        </div>
        <aside class="usecase-side-card">
          <small>Caso real en campo</small>
          <strong>Instalaciones industriales</strong>
          <p>Cámaras montadas bajo cubierta y en viga con tubería conduit y centro de monitoreo multicanal.</p>
          <a class="usecase-side-link" href="/seguridad.html#industrialPhotos">Explorar galería industrial <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        </aside>
      </div>
    </div>
  </div>
</section>
