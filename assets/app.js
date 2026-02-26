import './bootstrap.js';
// Le CSS est chargé directement via <link> dans base.html.twig (compilé par Tailwind CLI)
// import './styles/app.css';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import * as Turbo from '@hotwired/turbo';

// Désactiver Turbo Drive car il entre en conflit avec Alpine.js
Turbo.session.drive = false;

Alpine.plugin(collapse);
window.Alpine = Alpine;
Alpine.start();
