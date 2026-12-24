<?php
$_cover = getCoverUrl($this);
?>
<?php $this->PAGE_WC = calcWordCount($this->content); $this->PAGE_RT = calcReadingTime($this->PAGE_WC); ?>
<div class="card-base onload-animation relative flex w-full flex-col-reverse overflow-hidden rounded-[var(--radius-large)] md:flex-col" style="animation-delay: calc(var(--content-delay) + <?php echo $postIdx ?? 0; ?> * 50ms); --coverWidth: 28%;">
    <div class="relative pb-6 pl-6 pr-6 pt-6 md:pl-9 md:pr-2 md:pt-7<?php if ($_cover): ?> w-full md:w-[calc(100%_-_var(--coverWidth)_-_12px)]<?php else: ?> w-full md:w-[calc(100%_-_52px_-_12px)]<?php endif; ?>">
        <a href="<?php echo $this->permalink; ?>" title="<?php echo $this->title; ?>" class="text-90 group mb-3 block w-full text-3xl font-bold transition before:absolute before:left-[18px] before:top-[35px] before:hidden before:h-5 before:w-1 before:rounded-md before:bg-[var(--primary)] hover:text-[var(--primary)] active:text-[var(--title-active)] dark:hover:text-[var(--primary)] dark:active:text-[var(--title-active)] md:before:block">
            <?php echo $this->title; ?>
            <span class="icon-[material-symbols--chevron-right-rounded] absolute inline translate-y-0.5 text-[2rem] text-[var(--primary)] md:hidden"></span>
            <span class="icon-[material-symbols--chevron-right-rounded] absolute hidden -translate-x-1 translate-y-0.5 text-[2rem] text-[var(--primary)] opacity-0 transition group-hover:translate-x-0 group-hover:opacity-100 md:inline"></span>
        </a>
        <?php $this->need("modules/post-meta.php"); ?>
<?php $_excerpt = trim(preg_replace('/<[^>]+>/', '', $this->excerpt)); ?>
        <div class="text-75 mb-3.5 pr-4 transition<?php if ($_excerpt): ?> line-clamp-2 md:line-clamp-1<?php endif; ?>">
            <?php echo $_excerpt; ?>
        </div>
        <?php
        $_tagObjs = is_array($this->tags) ? array_slice($this->tags, 0, 3) : [];
        if (count($_tagObjs) > 0):
        ?>
        <div class="mt-2 flex flex-wrap justify-start gap-1.5">
            <?php foreach ($_tagObjs as $_to): ?>
            <a href="<?php echo $_to['permalink']; ?>" class="link-lg transition text-50 text-xs font-medium px-2 py-1 rounded-lg whitespace-nowrap hover:text-[var(--primary)] dark:hover:text-[var(--primary)]">
                <span># <?php echo trim($_to['name']); ?></span>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php if (!$_cover): ?>
    <a href="<?php echo $this->permalink; ?>" title="<?php echo $this->title; ?>" aria-label="<?php echo $this->title; ?>" class="btn-regular absolute bottom-3 right-3 top-3 !hidden w-[3.25rem] rounded-xl bg-[var(--enter-btn-bg)] hover:bg-[var(--enter-btn-bg-hover)] active:scale-95 active:bg-[var(--enter-btn-bg-active)] md:!flex">
        <span class="icon-[material-symbols--chevron-right-rounded] mx-auto text-4xl text-[var(--primary)] transition"></span>
    </a>
    <?php else: ?>
    <a href="<?php echo $this->permalink; ?>" title="<?php echo $this->title; ?>" aria-label="<?php echo $this->title; ?>" class="group relative mx-4 -mb-2 mt-4 max-h-[20vh] overflow-hidden rounded-xl active:scale-95 md:absolute md:bottom-3 md:right-3 md:top-3 md:mx-0 md:mb-0 md:mt-0 md:max-h-none md:w-[var(--coverWidth)]">
        <div class="pointer-events-none absolute z-10 h-full w-full transition group-hover:bg-black/30 group-active:bg-black/50"></div>
        <div class="pointer-events-none absolute z-20 flex h-full w-full items-center justify-center">
            <span class="icon-[material-symbols--chevron-right-rounded] scale-50 text-5xl text-white opacity-0 transition group-hover:scale-100 group-hover:opacity-100"></span>
        </div>
        <img src="<?php echo $_cover; ?>" alt="<?php echo $this->title; ?>" class="h-full w-full object-cover" style="object-position: center" loading="lazy">
    </a>
    <?php endif; ?>
</div>
