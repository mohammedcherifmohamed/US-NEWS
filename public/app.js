// YASRA TEX CRM Prototype - Shared Data & Layout Helpers (In-Memory Only, No localStorage)
const $ = s => document.querySelector(s);
const $$ = s => document.querySelectorAll(s);
const I = (n, c = 'w-4 h-4') => `<i data-lucide="${n}" class="${c}"></i>`;
const CARD = 'bg-sf border border-ln rounded-lg';

const BADGE_MAP = {
  'Actif': 'ok', 'Livrée': 'ok', 'Réglée': 'ok', 'Validé': 'ok', 'Disponible': 'ok',
  'Échec': 'ko', 'Non réglée': 'ko', 'Rupture': 'ko',
  'En cours': 'bl', 'En tournée': 'bl',
  'Assignée': 'wa', 'En attente': 'wa', 'À valider': 'wa', 'À corriger': 'wa', 'Stock faible': 'wa',
  'Reportée': 'mu', 'Inactif': 'mu'
};
const bd = t => `<span class="bd inline-block px-2 py-0.5 rounded text-xs font-medium text-${BADGE_MAP[t] || 'mu'}">${t}</span>`;

// Role management via URL query param (?role=Admin|Commerciale|Livreur)
function getRole() {
  const p = new URLSearchParams(window.location.search).get('role');
  return ['Admin', 'Commerciale', 'Livreur'].includes(p) ? p : 'Commerciale';
}
function roleUrl(page, role = getRole()) {
  return `${page}?role=${encodeURIComponent(role)}`;
}

const ROLE_INFO = {
  Admin: { name: 'Yasmine K.', title: 'Administrateur', org: 'YASRA TEX' },
  Commerciale: { name: 'Sara B.', title: 'Commerciale', org: 'YASRA TEX' },
  Livreur: { name: 'Ahmed M.', title: 'Livreur', org: 'Équipe Terrain' }
};

const ROLE_MENUS = {
  Admin: [
    { id: '/', label: 'Dashboard', icon: 'layout-dashboard' },
    { id: '/hotels', label: 'Hôtels & Produits', icon: 'building-2' },
    { id: '/deliveries', label: 'Employés & Livraisons', icon: 'truck' },
    { id: '/reports', label: 'Rapports terrain', icon: 'file-text' },
    { id: '/invoices', label: 'Factures & Rappels', icon: 'receipt' }
  ],
  Commerciale: [
    { id: '/', label: 'Dashboard', icon: 'layout-dashboard' },
    { id: '/hotels', label: 'Hôtels & Produits', icon: 'building-2' },
    { id: '/deliveries', label: 'Livraisons', icon: 'truck' },
    { id: '/reports', label: 'Rapports terrain', icon: 'file-text' },
    { id: '/invoices', label: 'Factures & Rappels', icon: 'receipt' }
  ],
  Livreur: [
    { id: '/deliveries', label: 'Mes Livraisons', icon: 'truck' },
    { id: '/reports', label: 'Nouveau Rapport', icon: 'file-plus' }
  ]
};

// Mockup Data (resets on page refresh)
const hotels = [
  { id: 1, n: 'Hôtel Royal', k: 4, v: 'Tipaza', c: 'M. Benali', t: '0550 12 34 56', st: 'Actif', agent: 'Sara B.', l: '15/09/2026', nx: 'Février 2027', hi: [['15/09/2026', 'Linge de lit Premium', 20], ['12/02/2026', 'Linge de lit Premium', 15], ['20/08/2025', 'Serviettes Spa 600g', 30]] },
  { id: 2, n: 'Hôtel Les Pins', k: 3, v: 'Koléa', c: 'Mme Haddad', t: '0661 23 45 67', st: 'Actif', agent: 'Sara B.', l: '02/11/2026', nx: 'Mai 2027', hi: [['02/11/2026', 'Linge de lit Premium', 12], ['14/03/2026', 'Peignoirs Coton', 8]] },
  { id: 3, n: 'Hôtel La Corniche', k: 5, v: 'Tipaza', c: 'M. Messaoud', t: '0770 34 56 78', st: 'Actif', agent: 'Yasmine K.', l: '28/10/2026', nx: 'Avril 2027', hi: [['28/10/2026', 'Linge de lit Premium', 30], ['05/04/2026', 'Linge de lit Premium', 25], ['11/10/2025', 'Peignoirs Coton', 18]] },
  { id: 4, n: 'Hôtel Le Phare', k: 3, v: 'Cherchell', c: 'M. Zerrouki', t: '0555 45 67 89', st: 'Inactif', agent: 'Sara B.', l: '19/06/2025', nx: 'À définir', hi: [['19/06/2025', 'Serviettes Spa 600g', 8]] },
  { id: 5, n: 'Hôtel Le Rivage', k: 4, v: 'Tipaza', c: 'Mme Amrani', t: '0671 56 78 90', st: 'Actif', agent: 'Yasmine K.', l: '30/11/2026', nx: 'Juin 2027', hi: [['30/11/2026', 'Peignoirs Coton', 14]] }
];

const products = [
  { id: 'PRD-01', n: 'Linge de lit Premium', cat: 'Literie', price: '4 500 DA', stock: 120, st: 'Disponible' },
  { id: 'PRD-02', n: 'Serviettes Spa 600g', cat: 'Bain', price: '1 800 DA', stock: 18, st: 'Stock faible' },
  { id: 'PRD-03', n: 'Peignoirs Coton', cat: 'Bain', price: '6 200 DA', stock: 45, st: 'Disponible' },
  { id: 'PRD-04', n: 'Oreillers Ergonomiques', cat: 'Literie', price: '2 400 DA', stock: 0, st: 'Rupture' }
];

const employees = [
  { id: 'EMP-01', n: 'Ahmed M.', role: 'Livreur', tel: '0551 11 22 33', zone: 'Tipaza', st: 'En tournée' },
  { id: 'EMP-02', n: 'Karim B.', role: 'Livreur', tel: '0662 22 33 44', zone: 'Koléa / Alger', st: 'Disponible' },
  { id: 'EMP-03', n: 'Mohamed L.', role: 'Livreur', tel: '0773 33 44 55', zone: 'Cherchell', st: 'Disponible' }
];

const deliveries = [
  { id: 'DEL-018', h: 'Hôtel Le Rivage', e: 'Karim B.', q: 14, p: 'Peignoirs Coton', d: '30/11/2026', s: 'Livrée', proof: 'photo_del018.jpg' },
  { id: 'DEL-017', h: 'Hôtel Royal', e: 'Ahmed M.', q: 20, p: 'Linge de lit Premium', d: '10/12/2026', s: 'Livrée', proof: 'photo_del017.jpg' },
  { id: 'DEL-016', h: 'Hôtel Les Pins', e: 'Karim B.', q: 12, p: 'Linge de lit Premium', d: '12/12/2026', s: 'En cours', proof: '' },
  { id: 'DEL-015', h: 'Hôtel Le Phare', e: 'Ahmed M.', q: 8, p: 'Serviettes Spa 600g', d: '08/12/2026', s: 'Échec', proof: '' },
  { id: 'DEL-014', h: 'Hôtel La Corniche', e: 'Mohamed L.', q: 30, p: 'Linge de lit Premium', d: '14/12/2026', s: 'Assignée', proof: '' },
  { id: 'DEL-013', h: 'Hôtel Royal', e: 'Karim B.', q: 15, p: 'Serviettes Spa 600g', d: '16/12/2026', s: 'En attente', proof: '' },
  { id: 'DEL-012', h: 'Hôtel Les Pins', e: 'Mohamed L.', q: 10, p: 'Peignoirs Coton', d: '20/12/2026', s: 'Reportée', proof: '' }
];

const reports = [
  { id: 'RAP-031', l: 'DEL-017', e: 'Ahmed M.', h: 'Hôtel Royal', d: '10/12/2026', q: 20, s: 'À valider', fb: 'L’hôtel est satisfait, la livraison est conforme.', ob: 'Produit remis au responsable. Installation faite en salle technique.', att: ['bon_livraison_017.pdf', 'photo_stock.jpg'] },
  { id: 'RAP-030', l: 'DEL-018', e: 'Karim B.', h: 'Hôtel Le Rivage', d: '30/11/2026', q: 14, s: 'Validé', fb: 'Aucune remarque.', ob: 'Livraison à la réception, signature obtenue.', att: ['signature_rivage.jpg'] },
  { id: 'RAP-029', l: 'DEL-015', e: 'Ahmed M.', h: 'Hôtel Le Phare', d: '08/12/2026', q: 8, s: 'À valider', fb: 'Responsable absent.', ob: 'Hôtel fermé pour travaux, nouvelle visite à prévoir.', att: [] },
  { id: 'RAP-028', l: 'DEL-014', e: 'Mohamed L.', h: 'Hôtel La Corniche', d: '28/10/2026', q: 30, s: 'À corriger', fb: 'Quantité à confirmer.', ob: 'Rapport incomplet : photos manquantes.', att: [] }
];

const invoices = [
  { c: 'INV-2026-0042', h: 'Hôtel Royal', amount: '90 000 DA', date: '10/12/2026', p: false },
  { c: 'INV-2026-0041', h: 'Hôtel Le Rivage', amount: '86 800 DA', date: '30/11/2026', p: true },
  { c: 'INV-2026-0040', h: 'Hôtel Les Pins', amount: '54 000 DA', date: '02/11/2026', p: false },
  { c: 'INV-2026-0039', h: 'Hôtel La Corniche', amount: '135 000 DA', date: '28/10/2026', p: true },
  { c: 'INV-2026-0038', h: 'Hôtel Le Phare', amount: '14 400 DA', date: '19/06/2025', p: true }
];

const reminders = [
  { id: 'REM-1', type: 'Réapprovisionnement', h: 'Hôtel Royal', msg: 'Prochaine commande estimée : Février 2027 (Linge de lit)', due: 'Dans 2 mois', urgent: false },
  { id: 'REM-2', type: 'Relance facture', h: 'Hôtel Les Pins', msg: 'Facture INV-2026-0040 non réglée depuis 35 jours', due: 'Urgent', urgent: true },
  { id: 'REM-3', type: 'Suivi échec', h: 'Hôtel Le Phare', msg: 'Replanifier livraison DEL-015 (hôtel fermé)', due: 'Cette semaine', urgent: true }
];

const notifications = [
  { id: 1, text: 'Nouveau rapport RAP-031 envoyé par Ahmed M.', time: 'il y a 5 min', link: '/reports', unread: true },
  { id: 2, text: 'Livraison DEL-015 en échec (Hôtel Le Phare)', time: 'il y a 2 h', link: '/deliveries', unread: true },
  { id: 3, text: 'Facture INV-2026-0042 en attente de règlement', time: 'hier', link: '/invoices', unread: false }
];

const activityLog = [
  ['Ahmed M. a envoyé le rapport RAP-031', 'il y a 5 min'],
  ['Livraison DEL-018 terminée par Karim B.', 'hier'],
  ['Facture INV-2026-0042 créée (90 000 DA)', 'hier'],
  ['Karim B. a mis DEL-016 en cours', 'il y a 2 jours']
];

function addActivity(msg) {
  activityLog.unshift([msg, 'à l’instant']);
}

function toast(msg) {
  const t = $('#ts');
  if (!t) return;
  t.textContent = msg;
  t.classList.remove('opacity-0');
  clearTimeout(toast.h);
  toast.h = setTimeout(() => t.classList.add('opacity-0'), 2400);
}

function renderNotifications() {
  const unreadCount = notifications.filter(n => n.unread).length;
  const bc = $('#bc');
  if (bc) {
    bc.innerHTML = unreadCount > 0 ? `<span class="ml-1 px-1.5 py-0.5 text-[11px] rounded-full bg-ac text-white">${unreadCount}</span>` : '';
  }
  const bp = $('#bp');
  if (bp) {
    bp.innerHTML = `
      <div class="flex items-center justify-between px-3 py-2 border-b border-ln">
        <span class="font-medium text-xs text-mu">Notifications (${unreadCount})</span>
        <button onclick="markAllRead()" class="text-xs text-ac hover:underline">Tout lire</button>
      </div>
      <div class="max-h-64 overflow-y-auto">
        ${notifications.map(n => `
          <a href="${roleUrl(n.link)}" class="block px-3 py-2 text-xs hover:bg-bg border-b border-ln last:border-0 ${n.unread ? 'font-medium' : 'text-mu'}">
            <div>${n.text}</div>
            <div class="text-[11px] text-mu mt-0.5">${n.time}</div>
          </a>
        `).join('')}
      </div>
    `;
  }
}

function markAllRead() {
  notifications.forEach(n => n.unread = false);
  renderNotifications();
  toast('Notifications marquées comme lues');
}

function initLayout(pageTitle, activePage) {
  const role = getRole();
  const info = ROLE_INFO[role];
  const menu = ROLE_MENUS[role];

  const tl = $('#tl');
  if (tl) tl.textContent = pageTitle;

  const nv = $('#nv');
  if (nv) {
    nv.innerHTML = menu.map(m => {
      const isActive = m.id === activePage;
      return `<a href="${roleUrl(m.id)}" class="flex items-center gap-2.5 px-3 py-2 rounded-md text-sm whitespace-nowrap transition-colors ${isActive ? 'on font-medium' : 'text-mu hover:bg-bg hover:text-ink'}">${I(m.icon)}<span>${m.label}</span></a>`;
    }).join('');
  }

  const userBox = $('#user-box');
  if (userBox) {
    userBox.innerHTML = `
      <div class="flex items-center justify-between w-full">
        <div class="flex items-center gap-2 min-w-0">
          <div class="w-8 h-8 rounded-full bg-as text-ac flex items-center justify-center shrink-0">${I('user', 'w-4 h-4')}</div>
          <div class="min-w-0">
            <div class="font-medium text-sm truncate">${info.name}</div>
            <div class="text-xs text-mu truncate">${info.title} · ${info.org}</div>
          </div>
        </div>
        <a href="/yasratex/login" title="Changer de rôle" class="p-1.5 rounded hover:bg-bg text-mu hover:text-ink">${I('log-out', 'w-4 h-4')}</a>
      </div>
    `;
  }

  renderNotifications();
  if (window.lucide) lucide.createIcons();
}

function openDrawer(html) {
  const dr = $('#dr');
  dr.innerHTML = html;
  dr.classList.remove('translate-x-full');
  if (window.lucide) lucide.createIcons();
}

function closeDrawer() {
  $('#dr').classList.add('translate-x-full');
}

function openModal(html) {
  const dg = $('#dg');
  dg.innerHTML = html;
  dg.showModal();
  if (window.lucide) lucide.createIcons();
}

function closeModal() {
  $('#dg').close();
}

