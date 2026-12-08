<section class="hero-section brand-hero" id="inicio">
      <div class="bg-gradient-radial"></div>
      <div class="bg-dots-pattern"></div>
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-6">
            <div class="hero-content">
              <div class="hero-meta-row">
                <p class="brand-eyebrow">Clicomputer <span aria-hidden="true">/</span> <?= e($site['locality'] . ', ' . $site['region']) ?></p>
                <span class="hero-status-pill"><span class="hero-status-dot" aria-hidden="true"></span><?= e($site['hours_display']) ?></span>
              </div>
              <h1 class="hero-title">Cámaras, soporte y páginas web <span class="text-brand">en Córdoba.</span></h1>
              <p class="hero-subtitle">Instalamos cámaras de seguridad, damos soporte a tus computadoras y creamos la página web de tu negocio en Córdoba, Veracruz, con atención directa y alcance claro.</p>
              <div class="hero-actions fade-in-up">
                <a href="/#contacto" class="btn btn-primary-custom">Cuéntanos qué necesitas <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                <a href="/#servicios" class="btn btn-outline-custom">Explorar servicios</a>
              </div>
              <nav class="priority-links" aria-label="Servicios principales">
                <a href="/seguridad.html"><i class="bi bi-camera-video" aria-hidden="true"></i> Instalación de cámaras</a>
                <a href="/soporte-tecnico.html"><i class="bi bi-tools" aria-hidden="true"></i> Soporte técnico</a>
                <a href="/desarrollo-web.html"><i class="bi bi-globe2" aria-hidden="true"></i> Páginas web</a>
              </nav>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="hero-visual-panel">
              <div class="hero-visual-bar" aria-hidden="true">
                <div class="hero-visual-dots"><span></span><span></span><span></span></div>
                <span>clicomputer // cordoba-ver</span>
                <span class="hero-visual-tag"><i class="bi bi-broadcast"></i> 5 áreas</span>
              </div>
              <?= $view->render('partials/global-network', ['services' => $site['network_services']]) ?>
            </div>
          </div>
        </div>
      </div>
    </section>
    <div class="trust-strip" aria-label="Capacidades y cobertura">
      <div class="container trust-strip-inner">
        <p class="trust-strip-label">Soluciones integrales para hogares, comercios e industria en Córdoba y la región</p>
        <ul class="trust-strip-items">
          <li><i class="bi bi-shield-check" aria-hidden="true"></i> Videovigilancia Hikvision y Dahua</li>
          <li><i class="bi bi-pc-display" aria-hidden="true"></i> Diagnóstico y mantenimiento PC</li>
          <li><i class="bi bi-wifi" aria-hidden="true"></i> Cableado y Wi-Fi empresarial</li>
          <li><i class="bi bi-window-stack" aria-hidden="true"></i> Sitios web rápidos y SEO local</li>
          <li><i class="bi bi-code-square" aria-hidden="true"></i> Software a la medida</li>
        </ul>
      </div>
    </div>
