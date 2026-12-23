<?php if (in_array('/administrator', session()->get('roles')) || in_array('dosen', session()->get('roles')) || in_array('karyawan', session()->get('roles'))): ?>
<script>
window.NotifUI = (() => {
    const esc = (s) => String(s ?? "")
        .replaceAll("&", "&amp;").replaceAll("<", "&lt;").replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;").replaceAll("'", "&#039;");

    const buildItem = ({
        iconClass,
        title,
        subtitle,
        href
    }) => `
    <div class="text-reset notification-item d-block dropdown-item position-relative">
      <div class="d-flex">
        <div class="avatar-xs me-3 flex-shrink-0">
          <span class="avatar-title bg-info-subtle text-info rounded-circle fs-16">
            <i class="${esc(iconClass)}"></i>
          </span>
        </div>
        <div class="flex-grow-1">
          <a href="${esc(href || "#!")}" class="stretched-link">
            <h6 class="mt-0 mb-1 lh-base">${esc(title)}</h6>
          </a>
          <p class="mb-0 fs-12 text-muted">${esc(subtitle)}</p>
        </div>
      </div>
    </div>
  `;

    const getCount = () => {
        const el = document.getElementById("notifBadgeCount");
        const n = parseInt(el?.textContent ?? "0", 10);
        return Number.isFinite(n) ? n : 0;
    };

    const setCount = (count) => {
        const badge = document.getElementById("notifBadge");
        const badgeCount = document.getElementById("notifBadgeCount");
        const newText = document.getElementById("notifNewText");
        const allCount = document.getElementById("notifAllCount");

        if (badgeCount) badgeCount.textContent = String(count);
        if (newText) newText.textContent = `${count} Baru`;
        if (allCount) allCount.textContent = String(count);

        if (badge) badge.classList.toggle("d-none", count <= 0);
    };

    const addCount = (delta) => setCount(getCount() + delta);

    const hideEmpty = () => document.getElementById("notificationEmpty")?.classList.add("d-none");

    return {
        buildItem,
        getCount,
        setCount,
        addCount,
        hideEmpty
    };
})();
</script>

<?php
  $pic = session('pic');
  $mustUpdateProfile = (empty($pic) || strpos($pic, 'uploads/pp/') !== false);
?>
<script>
(() => {
    const MUST_UPDATE_PROFILE = <?= $mustUpdateProfile ? 'true' : 'false' ?>;
    const URL_PROFILE = "<?= base_url('profile'); ?>";

    function inject() {
        const listEl = document.getElementById("notificationList");
        if (!MUST_UPDATE_PROFILE || !listEl || !window.NotifUI) return;

        if (document.getElementById("profilePhotoNotifItem")) return;

        listEl.insertAdjacentHTML("afterbegin", `
      <div id="profilePhotoNotifItem">
        ${NotifUI.buildItem({
          iconClass: "bx bx-user-circle",
          title: "Anda belum update foto profil",
          subtitle: "Klik untuk update foto profil",
          href: URL_PROFILE
        })}
      </div>
    `);

        NotifUI.addCount(1);
        NotifUI.hideEmpty();
    }

    document.addEventListener("DOMContentLoaded", inject);
})();
</script>
<?= $this->include('partials/fcm_setup') ?>
<?php endif; ?>


<?php if (in_array('mahasiswa', session()->get('roles'))): ?>
<script>
window.NotifUI = (() => {
    const esc = (s) => String(s ?? "")
        .replaceAll("&", "&amp;").replaceAll("<", "&lt;").replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;").replaceAll("'", "&#039;");

    const buildItem = ({
        iconClass,
        title,
        subtitle,
        href
    }) => `
    <div class="text-reset notification-item d-block dropdown-item position-relative">
      <div class="d-flex">
        <div class="avatar-xs me-3 flex-shrink-0">
          <span class="avatar-title bg-info-subtle text-info rounded-circle fs-16">
            <i class="${esc(iconClass)}"></i>
          </span>
        </div>
        <div class="flex-grow-1">
          <a href="${esc(href || "#!")}" class="stretched-link">
            <h6 class="mt-0 mb-1 lh-base">${esc(title)}</h6>
          </a>
          <p class="mb-0 fs-12 text-muted">${esc(subtitle)}</p>
        </div>
      </div>
    </div>
  `;

    const getCount = () => {
        const el = document.getElementById("notifBadgeCount");
        const n = parseInt(el?.textContent ?? "0", 10);
        return Number.isFinite(n) ? n : 0;
    };

    const setCount = (count) => {
        const badge = document.getElementById("notifBadge");
        const badgeCount = document.getElementById("notifBadgeCount");
        const newText = document.getElementById("notifNewText");
        const allCount = document.getElementById("notifAllCount");

        if (badgeCount) badgeCount.textContent = String(count);
        if (newText) newText.textContent = `${count} Baru`;
        if (allCount) allCount.textContent = String(count);

        if (badge) badge.classList.toggle("d-none", count <= 0);
    };

    const addCount = (delta) => setCount(getCount() + delta);

    const hideEmpty = () => document.getElementById("notificationEmpty")?.classList.add("d-none");

    return {
        buildItem,
        getCount,
        setCount,
        addCount,
        hideEmpty
    };
})();
</script>

<?= $this->include('partials/fcm_setup') ?>
<?php endif; ?>