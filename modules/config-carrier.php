<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>

<?php
$themeConfig = [
    'siteUrl' => rtrim($this->options->siteUrl, '/'),
    'base' => [
        'themeColor' => [
            'hue' => (int)$this->options->themeColorHue,
            'fixed' => (bool)$this->options->themeColorFixed,
        ],
        'banner' => [
            'enable' => ($this->BANNER_MODE ?? 'banner') !== 'hidden',
            'mode' => $this->BANNER_MODE ?? 'banner',
            'src' => $this->options->bannerSrc,
            'position' => $this->options->bannerPosition,
        ],
    ],
    'style' => [
        'color_scheme' => $this->options->colorScheme,
        'enable_change_color_scheme' => (bool)$this->options->enableChangeColorScheme,
    ],
];
?>
<script id="theme-config" type="application/json"><?php echo json_encode($themeConfig, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE); ?></script>
