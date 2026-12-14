</main>

<footer class="eiser-footer">
  <div class="store-container">
    <div class="eiser-footer-grid">
      <div>
        <div class="eiser-brand" style="margin-bottom: 14px;">
          <span class="eiser-brand-badge">
            <?= kv_icon('brand-shoe') ?>
          </span>
          <span class="eiser-brand-wordmark" style="color: #ffffff;">Kitro<span>Varotra</span></span>
        </div>
        <p style="font-size: 13.5px; line-height: 1.65; margin: 0;">
          Votre boutique de chaussures sélectionnées pour toute la famille : modèles urbains, cuir classique, sport et enfant.
        </p>
      </div>

      <div>
        <h3 class="eiser-footer-title">Collections</h3>
        <ul class="eiser-footer-links">
          <li><a href="/produits">Tous les produits</a></li>
          <li><a href="/produits?sort=prix&amp;direction=asc">Prix croissants</a></li>
          <li><a href="/produits?sort=prix&amp;direction=desc">Prix décroissants</a></li>
          <li><a href="/produits?sort=nom&amp;direction=asc">Ordre alphabétique</a></li>
        </ul>
      </div>

      <div>
        <h3 class="eiser-footer-title">Navigation</h3>
        <ul class="eiser-footer-links">
          <li><a href="/produits">Catalogue boutique</a></li>
          <?php if (AuthController::can('orders.create')): ?>
            <li><a href="/panier">Mon panier</a></li>
          <?php endif; ?>
          <?php if (AuthController::isAuthenticated()): ?>
            <li><a href="/profil">Mon profil</a></li>
          <?php else: ?>
            <li><a href="/login">Se connecter</a></li>
          <?php endif; ?>
          <?php if (AuthController::can('dashboard.view')): ?>
            <li><a href="/dashboard">Back-office Admin</a></li>
          <?php endif; ?>
        </ul>
      </div>

      <div>
        <h3 class="eiser-footer-title">Informations</h3>
        <ul class="eiser-footer-links">
          <li>Devise : Ariary (Ar)</li>
          <li>Catalogue dynamique en temps réel</li>
          <li>Support client &amp; suivi commandes</li>
        </ul>
      </div>
    </div>

    <div class="eiser-footer-bottom">
      <span>&copy; <?= date('Y') ?> KitroVarotra — Tous droits réservés.</span>
      <span>Interface Boutique</span>
    </div>
  </div>
</footer>

</body>
</html>
