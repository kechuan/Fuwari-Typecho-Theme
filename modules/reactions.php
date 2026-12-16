<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>

<?php $this->need("functions.php"); ?>

<?php
$_rc = getReactionsConfig($this->options);
$_rcCounts = getReactionCounts($this);
$_rcDisabled = @$this->fields->reactionsDisable;
if (empty($_rc) || !empty($_rcDisabled)) return;
$_rcPerma = $this->permalink;
$_rcAdd = __t('reactions.add');
?>
<div class="gh-reactions mt-6" data-cid="<?php echo $this->cid; ?>" data-url="<?php echo $_rcPerma; ?>">
  <div class="relative">
    <button type="button" class="gh-add" aria-expanded="false" aria-label="<?php echo $_rcAdd; ?>" title="<?php echo $_rcAdd; ?>">
      <svg viewBox="0 0 16 16" width="14" height="14" fill="currentColor" aria-hidden="true">
        <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0Zm0 1.5a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13ZM8 4.5a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Zm-3.75 5.25a4.75 4.75 0 0 0 7.5 0 .75.75 0 0 0-1.203-.897 3.25 3.25 0 0 1-5.094 0 .75.75 0 0 0-1.203.897Z"></path>
      </svg>
    </button>
    <div class="gh-panel" hidden>
      <div class="gh-items">
        <?php foreach ($_rc as $_key => $_item): ?>
        <button type="button" class="gh-item" data-key="<?php echo $_key; ?>" aria-label="React <?php echo $_key; ?>">
          <?php if ($_item['type'] === 'svg'): ?>
            <?php echo $_item['value']; ?>
          <?php elseif ($_item['type'] === 'img'): ?>
            <img src="<?php echo $_item['value']; ?>" alt="" class="gh-emoji">
          <?php else: ?>
            <span class="gh-emoji"><?php echo $_item['value']; ?></span>
          <?php endif; ?>
        </button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php foreach ($_rc as $_key => $_item): ?>
  <?php if (empty($_rcCounts[$_key])) continue; ?>
  <button type="button" class="gh-badge" data-key="<?php echo $_key; ?>" aria-label="React <?php echo $_key; ?>">
    <?php if ($_item['type'] === 'svg'): ?>
      <?php echo $_item['value']; ?>
    <?php elseif ($_item['type'] === 'img'): ?>
      <img src="<?php echo $_item['value']; ?>" alt="" class="gh-emoji">
    <?php else: ?>
      <span class="gh-emoji"><?php echo $_item['value']; ?></span>
    <?php endif; ?>
    <span class="gh-count"><?php echo (int)($_rcCounts[$_key] ?? 0); ?></span>
  </button>
  <?php endforeach; ?>
</div>
