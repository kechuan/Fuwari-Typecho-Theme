<?php
// Gather nav pages and detect archives page
$_navList = [];
$_archivesUrl = '';
$this->widget('Widget_Contents_Page_List')->to($_navPages);
while ($_navPages->next()):
    $_navList[] = ['permalink' => $_navPages->permalink, 'title' => $_navPages->title];
    if (($_navPages->template ?? '') === 'archives.php') $_archivesUrl = $_navPages->permalink;
endwhile;
if (!$_archivesUrl) $_archivesUrl = $this->options->siteUrl . 'archives/';

// Derive file storage URL from the current request host (e.g. kechuan.net -> https://file.kechuan.net)
$_fileStorageFallback = 'https://file.kechuan.dpdns.org';
$_fileStorageUrl = $_fileStorageFallback;
foreach (['HTTP_X_FORWARDED_HOST', 'HTTP_HOST'] as $_hostKey) {
    if (empty($_SERVER[$_hostKey])) continue;
    $_candidate = strtolower(preg_replace('/:\d+$/', '', trim(explode(',', (string)$_SERVER[$_hostKey])[0])));
    if (
        $_candidate !== ''
        && preg_match('/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]*[a-z0-9])?)+$/', $_candidate)
        && !preg_match('/^\d+(?:\.\d+){3}$/', $_candidate)
        && !preg_match('/(?:^|\.)altare\.global$/', $_candidate)
    ) {
        $_baseHost = preg_replace('/^(?:blog|www)\./', '', $_candidate);
        $_fileStorageUrl = (strpos($_baseHost, 'file.') === 0)
            ? ('https://' . $_baseHost)
            : ('https://file.' . $_baseHost);
        break;
    }
}
$_fileStorageHref = htmlspecialchars($_fileStorageUrl, ENT_QUOTES, 'UTF-8');
?>
<style id="fuwari-pinned-header-style">
  #top-row {
    position: fixed !important;
    top: 0;
    left: 0;
    right: 0;
    z-index: 50;
    width: 100%;
    pointer-events: none;
  }
  #navbar-wrapper {
    position: relative !important;
    top: 0 !important;
    pointer-events: auto;
  }
  #navbar-wrapper.navbar-hidden {
    opacity: 1 !important;
    transform: none !important;
    pointer-events: auto !important;
  }
  #navbar > .card-base {
    transition: box-shadow 0.25s ease, background-color 0.25s ease, backdrop-filter 0.25s ease;
  }
  #top-row.is-pinned-scrolled #navbar > .card-base {
    background-color: color-mix(in srgb, var(--card-bg) 86%, transparent);
    -webkit-backdrop-filter: blur(12px);
    backdrop-filter: blur(12px);
    box-shadow: 0 6px 24px -4px rgba(0, 0, 0, 0.12), 0 1px 0 0 var(--line-color);
  }
  .dark #top-row.is-pinned-scrolled #navbar > .card-base {
    box-shadow: 0 8px 28px -4px rgba(0, 0, 0, 0.42), 0 1px 0 0 var(--line-color);
  }
  /* 左侧吸顶分类/标签栏避让 4.5rem 顶栏 + 1rem 间距 */
  #sidebar-sticky {
    top: 5.5rem !important;
  }
  /* 目录/锚点跳转避让固定顶栏 */
  html {
    scroll-padding-top: 5.5rem;
  }
  .custom-md :is(h1, h2, h3, h4, h5, h6) {
    scroll-margin-top: 5.5rem;
  }
</style>
<div id="top-row" class="pointer-events-none relative z-50 mx-auto max-w-[var(--page-width)] px-0 transition-all duration-700 md:px-4">
  <div id="navbar-wrapper" class="pointer-events-auto sticky top-0 transition-all">
    <div id="navbar" class="onload-animation z-50">
      <div class="absolute -top-8 left-0 right-0 h-8 bg-[var(--card-bg)] transition"></div>
      <div class="card-base relative mx-auto flex h-[4.5rem] max-w-[var(--page-width)] items-center justify-between !overflow-visible !rounded-t-none px-4">
        <a href="/" class="btn-plain scale-animation h-[3.25rem] rounded-lg px-5 font-bold active:scale-95">
          <div class="text-md flex flex-row items-center text-[var(--primary)]">
            <span class="icon-[tabler--smart-home] mb-1 mr-2 text-[1.75rem]"></span> <?php echo $this->options->title; ?>
          </div>
        </a>
        <div class="absolute left-1/2 hidden -translate-x-1/2 md:flex">
          <a href="/" class="btn-plain scale-animation h-11 rounded-lg px-5 font-bold active:scale-95">
            <div class="flex items-center"><?php echo __t('nav.home'); ?></div>
          </a>
          <a href="<?php echo $_archivesUrl; ?>" class="btn-plain scale-animation h-11 rounded-lg px-5 font-bold active:scale-95">
            <div class="flex items-center"><?php echo __t('nav.archives'); ?></div>
          </a>
          <?php foreach ($_navList as $_p): ?>
            <a href="<?php echo $_p['permalink']; ?>" class="btn-plain scale-animation h-11 rounded-lg px-5 font-bold active:scale-95">
              <div class="flex items-center"><?php echo $_p['title']; ?></div>
            </a>
          <?php endforeach; ?>
          <a href="<?php echo $_fileStorageHref; ?>" data-file-storage-link target="_blank" rel="noopener noreferrer" class="btn-plain scale-animation h-11 rounded-lg px-5 font-bold active:scale-95">
            <div class="flex items-center whitespace-nowrap">
              文件存储
              <span class="icon-[tabler--external-link] ml-1 text-[0.9rem] opacity-60"></span>
            </div>
          </a>
        </div>
        <div class="flex items-center">
          <div id="search"></div>
          <?php if (!$this->options->themeColorFixed): ?>
          <button aria-label="Display Settings" class="btn-plain scale-animation h-11 w-11 rounded-lg active:scale-90" id="display-settings-switch">
            <span class="icon-[material-symbols--palette-outline] text-[1.25rem]"></span>
          </button>
          <?php endif; ?>
          <?php if ($this->options->enableChangeColorScheme): ?>
          <button aria-label="Light/Dark Mode" class="btn-plain scale-animation relative h-11 w-11 rounded-lg active:scale-90" id="scheme-switch">
            <span class="icon-[material-symbols--dark-mode-outline] text-[1.25rem]"></span>
          </button>
          <?php endif; ?>
          <button aria-label="Menu" name="Nav Menu" class="btn-plain scale-animation h-11 w-11 rounded-lg active:scale-90 md:!hidden" id="nav-menu-switch">
            <span class="icon-[material-symbols--menu-rounded] text-[1.25rem]"></span>
          </button>
        </div>
        <div id="nav-menu-panel" class="float-panel float-panel-closed absolute right-4 px-2 py-2">
          <a href="/" class="group flex items-center justify-between gap-8 rounded-lg py-2 pl-3 pr-1 transition hover:bg-[var(--btn-plain-bg-hover)] active:bg-[var(--btn-plain-bg-active)]">
            <div class="font-bold text-black/75 transition group-hover:text-[var(--primary)] group-active:text-[var(--primary)] dark:text-white/75">
              <?php echo __t('nav.home'); ?>
            </div>
            <span class="icon-[material-symbols--chevron-right-rounded] ml-1 -translate-y-[1px] text-[1.3rem] text-black/[0.2] transition dark:text-white/[0.2]"></span>
          </a>
          <a href="<?php echo $_archivesUrl; ?>" class="group flex items-center justify-between gap-8 rounded-lg py-2 pl-3 pr-1 transition hover:bg-[var(--btn-plain-bg-hover)] active:bg-[var(--btn-plain-bg-active)]">
            <div class="font-bold text-black/75 transition group-hover:text-[var(--primary)] group-active:text-[var(--primary)] dark:text-white/75">
              <?php echo __t('nav.archives'); ?>
            </div>
            <span class="icon-[material-symbols--chevron-right-rounded] ml-1 -translate-y-[1px] text-[1.3rem] text-black/[0.2] transition dark:text-white/[0.2]"></span>
          </a>
          <?php foreach ($_navList as $_p): ?>
            <a href="<?php echo $_p['permalink']; ?>" class="group flex items-center justify-between gap-8 rounded-lg py-2 pl-3 pr-1 transition hover:bg-[var(--btn-plain-bg-hover)] active:bg-[var(--btn-plain-bg-active)]">
              <div class="font-bold text-black/75 transition group-hover:text-[var(--primary)] group-active:text-[var(--primary)] dark:text-white/75">
                <?php echo $_p['title']; ?>
              </div>
              <span class="icon-[material-symbols--chevron-right-rounded] ml-1 -translate-y-[1px] text-[1.3rem] text-black/[0.2] transition dark:text-white/[0.2]"></span>
            </a>
          <?php endforeach; ?>
          <a href="<?php echo $_fileStorageHref; ?>" data-file-storage-link target="_blank" rel="noopener noreferrer" class="group flex items-center justify-between gap-8 rounded-lg py-2 pl-3 pr-1 transition hover:bg-[var(--btn-plain-bg-hover)] active:bg-[var(--btn-plain-bg-active)]">
            <div class="font-bold text-black/75 transition group-hover:text-[var(--primary)] group-active:text-[var(--primary)] dark:text-white/75">
              文件存储
            </div>
            <span class="icon-[tabler--external-link] ml-1 -translate-y-[1px] text-[1.05rem] text-black/[0.25] transition dark:text-white/[0.25]"></span>
          </a>
        </div>
        <div id="display-setting" class="float-panel float-panel-closed absolute right-4 w-80 px-4 py-4 transition-all"></div>
      </div>
    </div>
  </div>
</div>
<script>
(function () {
  var host = (window.location.hostname || "").toLowerCase();
  if (
    host &&
    /^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]*[a-z0-9])?)+$/.test(host) &&
    !/^\d+(?:\.\d+){3}$/.test(host) &&
    !/(?:^|\.)altare\.global$/.test(host)
  ) {
    var base = host.replace(/^(?:blog|www)\./, "");
    var target = (base.indexOf("file.") === 0 ? "https://" : "https://file.") + base;
    var links = document.querySelectorAll("a[data-file-storage-link]");
    for (var i = 0; i < links.length; i++) {
      links[i].setAttribute("href", target);
    }
  }
})();
(function () {
  if (window.__fuwariPinnedHeaderInit) return;
  window.__fuwariPinnedHeaderInit = true;
  var ticking = false;
  function sync() {
    ticking = false;
    var el = document.getElementById("top-row");
    if (!el) return;
    var y = window.scrollY || document.documentElement.scrollTop || document.body.scrollTop || 0;
    el.classList.toggle("is-pinned-scrolled", y > 12);
  }
  window.addEventListener("scroll", function () {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(sync);
    }
  }, { passive: true });
  sync();
})();
</script>
