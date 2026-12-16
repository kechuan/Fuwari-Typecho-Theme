<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit;

/* properties 翻译 */
if (!function_exists('__t')) {
    function __t(string $key, ...$args): string {
        static $strings = [];
        static $loaded = false;
        if (!$loaded) {
            $loaded = true;
            $lang = 'default';
            if (class_exists('Typecho\\Widget')) {
                try {
                    $opt = \Typecho\Widget::widget('Widget_Options');
                    if (!empty($opt->lang)) $lang = $opt->lang;
                } catch (\Exception $e) {}
            }
            $file = __DIR__ . '/languages/' . $lang . '.properties';
            if (!file_exists($file)) {
                $file = __DIR__ . './languages/default.properties';
            }
            if (file_exists($file)) {
                $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '' || $line[0] === '#') continue;
                    $pos = strpos($line, '=');
                    if ($pos === false) continue;
                    $strings[trim(substr($line, 0, $pos))] = trim(substr($line, $pos + 1));
                }
            }
        }
        $text = $strings[$key] ?? $key;
        return empty($args) ? $text : vsprintf($text, $args);
    }
}
