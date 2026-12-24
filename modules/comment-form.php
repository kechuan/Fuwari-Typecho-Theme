<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit;
require_once __DIR__ . '/comment-util.php';
$_cOptions = $this->options;
$_cUser = $this->user;
$_cLogin = $_cUser->hasLogin();
$_cGhBtn = comment_github_button($_cOptions, $this->permalink);
$_cAuthor = \Typecho\Cookie::get('__typecho_remember_author', '');
$_cMail = \Typecho\Cookie::get('__typecho_remember_mail', '');
$_cUrl = \Typecho\Cookie::get('__typecho_remember_url', '');
?>
<form class="comma-form" id="comma-form">
  <input type="hidden" name="parent" value="0">

  <?php if ($_cLogin): ?>
  <!-- 已登录（站点账号 / GitHub） -->
  <div class="comma-identity-box">
    <img class="comma-identity-avatar" src="<?php echo htmlspecialchars(comment_avatar($_cUser->mail, '', $_cUser->screenName)); ?>" alt="" width="28" height="28" onerror="this.onerror=null;this.src=this.dataset.fallback" data-fallback="<?php echo htmlspecialchars(comment_letter_avatar($_cUser->screenName)); ?>">
    <span class="comma-identity-name"><?php echo htmlspecialchars($_cUser->screenName); ?></span>
  </div>
  <?php else: ?>
  <!-- 游客：实时身份（JS 更新，直角容器） -->
  <div class="comma-identity-box" data-guest hidden>
    <img class="comma-identity-avatar" src="" alt="" width="28" height="28">
    <span class="comma-identity-name"></span>
  </div>
  <?php endif; ?>

  <textarea id="comma-text" name="text" rows="4" maxlength="3000" required
            class="comma-textarea" placeholder="<?php echo __t('comments.contentPlaceholder'); ?>"></textarea>
  <div class="comma-toolbar">
    <span class="comma-hint"><?php echo __t('comments.mdHint'); ?></span>
    <span class="comma-count">0/3000</span>
  </div>

  <?php if (!$_cLogin): ?>
  <div class="comma-fields">
    <input type="text" id="comma-author" name="author" maxlength="150" required
           class="comma-input" value="<?php echo htmlspecialchars($_cAuthor); ?>" placeholder="<?php echo __t('comments.name'); ?>">
    <div class="comma-mail-wrap">
      <input type="email" id="comma-mail" name="mail" maxlength="150" required autocomplete="off"
             class="comma-input" value="<?php echo htmlspecialchars($_cMail); ?>" placeholder="<?php echo __t('comments.mail'); ?>">
      <ul class="comma-mail-menu" id="comma-mail-menu" role="listbox" hidden></ul>
    </div>
    <input type="url" id="comma-url" name="url" maxlength="255"
           class="comma-input" value="<?php echo htmlspecialchars($_cUrl); ?>" placeholder="<?php echo __t('comments.url'); ?>">
  </div>
  <?php endif; ?>

  <div class="comma-bottom">
    <?php if (!$_cLogin && $_cGhBtn !== ''): ?>
      <?php echo $_cGhBtn; ?>
    <?php endif; ?>
    <span class="comma-spacer"></span>
    <button type="submit" class="comma-submit-btn"><?php echo __t('comments.submit'); ?></button>
  </div>
</form>

<?php if (!$_cLogin): ?>
<style>
.fuwari-comments { overflow: visible !important; }
.comma-mail-wrap { position: relative; width: 100%; }
.comma-mail-menu {
  position: absolute;
  left: 0;
  right: 0;
  top: calc(100% + 4px);
  z-index: 60;
  margin: 0;
  padding: 4px;
  list-style: none;
  background: var(--card-bg);
  border: 1px solid var(--line-color);
  border-radius: 10px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.16);
  max-height: 220px;
  overflow-y: auto;
}
.comma-mail-item {
  display: flex;
  align-items: center;
  padding: 6px 10px;
  border-radius: 6px;
  font-size: 0.8125rem;
  color: var(--btn-content);
  cursor: pointer;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  transition: background 0.12s, color 0.12s;
}
.comma-mail-item .comma-mail-suffix {
  color: var(--primary);
  font-weight: 600;
}
.comma-mail-item:hover,
.comma-mail-item.is-active {
  background: var(--btn-plain-bg-hover);
  color: var(--primary);
}
</style>
<script>
(function () {
  var input = document.getElementById("comma-mail");
  var menu = document.getElementById("comma-mail-menu");
  if (!input || !menu || input.dataset.mailAcBound) return;
  input.dataset.mailAcBound = "1";

  var DOMAINS = [
    "qq.com",
    "gmail.com",
    "outlook.com",
    "163.com",
    "126.com",
    "icloud.com",
    "foxmail.com",
    "hotmail.com",
    "proton.me",
    "yeah.net"
  ];
  var activeIdx = -1;
  var items = [];

  function hide() {
    menu.hidden = true;
    menu.innerHTML = "";
    items = [];
    activeIdx = -1;
  }

  function setActive(idx) {
    if (!items.length) return;
    activeIdx = (idx + items.length) % items.length;
    items.forEach(function (el, i) {
      var on = i === activeIdx;
      el.classList.toggle("is-active", on);
      el.setAttribute("aria-selected", on ? "true" : "false");
      if (on) el.scrollIntoView({ block: "nearest" });
    });
  }

  function pick(email) {
    input.value = email;
    hide();
    input.dispatchEvent(new Event("input", { bubbles: true }));
    input.dispatchEvent(new Event("change", { bubbles: true }));
    input.focus();
  }

  function render() {
    var val = input.value.trim();
    var at = val.indexOf("@");
    if (at <= 0 || /\s/.test(val)) return hide();

    var local = val.slice(0, at);
    var typed = val.slice(at + 1).toLowerCase();
    var matched = DOMAINS.filter(function (d) { return d.indexOf(typed) === 0; });
    if (!matched.length && typed) {
      matched = DOMAINS.filter(function (d) { return d.indexOf(typed) !== -1; });
    }
    if (!matched.length || (matched.length === 1 && matched[0] === typed)) {
      return hide();
    }

    menu.innerHTML = "";
    items = matched.map(function (domain) {
      var full = local + "@" + domain;
      var li = document.createElement("li");
      li.className = "comma-mail-item";
      li.setAttribute("role", "option");
      var pre = document.createElement("span");
      pre.textContent = local + "@";
      var suf = document.createElement("span");
      suf.className = "comma-mail-suffix";
      suf.textContent = domain;
      li.appendChild(pre);
      li.appendChild(suf);
      li.addEventListener("mousedown", function (e) {
        e.preventDefault();
        pick(full);
      });
      menu.appendChild(li);
      return li;
    });
    activeIdx = 0;
    setActive(0);
    menu.hidden = false;
  }

  input.addEventListener("input", render);
  input.addEventListener("focus", render);
  input.addEventListener("blur", function () { setTimeout(hide, 120); });
  input.addEventListener("keydown", function (e) {
    if (menu.hidden || !items.length) return;
    if (e.key === "ArrowDown") {
      e.preventDefault();
      setActive(activeIdx + 1);
    } else if (e.key === "ArrowUp") {
      e.preventDefault();
      setActive(activeIdx - 1);
    } else if (e.key === "Enter" || e.key === "Tab") {
      if (activeIdx >= 0 && items[activeIdx]) {
        e.preventDefault();
        pick(items[activeIdx].textContent);
      }
    } else if (e.key === "Escape") {
      hide();
    }
  });
})();
</script>
<?php endif; ?>
