type ThemeConfig = {
  base: {
    themeColor: { hue: number; fixed: boolean };
    banner: { enable: boolean; mode: string; src: string; position: string };
  };
  style: { color_scheme: string; enable_change_color_scheme: boolean };
};

const el = document.getElementById("theme-config");
let cfg: Partial<ThemeConfig> = {};
try {
  cfg = JSON.parse(el?.textContent || "{}");
} catch (e) {
  console.error("解析 theme-config 失败:", e);
}

(() => {
  const DEFAULT_THEME = cfg.style?.color_scheme || "auto";
  const LIGHT_MODE = "light";
  const DARK_MODE = "dark";
  const AUTO_MODE = "auto";
  const fullscreen = cfg.base?.banner.mode === "fullscreen";
  const BANNER_HEIGHT = fullscreen ? 100 : 35;
  const BANNER_HEIGHT_EXTEND = fullscreen ? 0 : 30;
  const BANNER_HEIGHT_HOME = fullscreen ? 100 : 65;
  const PAGE_WIDTH = 75;
  const configHue = cfg.base?.themeColor.hue || 250;
  const banner_position = cfg.base?.banner.position || "center";
  const bannerOffsetByPosition: Record<string, string> = {
    top: `${BANNER_HEIGHT_EXTEND}vh`,
    center: `${BANNER_HEIGHT_EXTEND / 2}vh`,
    bottom: "0",
  };
  const bannerOffset = bannerOffsetByPosition[banner_position || "center"];
  const theme = localStorage.getItem("color-scheme-fuwari") || DEFAULT_THEME;
  switch (theme) {
    case LIGHT_MODE:
      document.documentElement.classList.remove("dark");
      break;
    case DARK_MODE:
      document.documentElement.classList.add("dark");
      break;
    case AUTO_MODE:
      if (window.matchMedia("(prefers-color-scheme: dark)").matches) {
        document.documentElement.classList.add("dark");
      } else {
        document.documentElement.classList.remove("dark");
      }
  }

  const storedHue = localStorage.getItem("hue");
  const hue = storedHue && parseInt(storedHue) === configHue ? storedHue : String(configHue);
  if (!storedHue || parseInt(storedHue) !== configHue) {
    localStorage.setItem("hue", String(configHue));
  }
  document.documentElement.style.setProperty("--hue", hue);

  let offset = Math.floor(window.innerHeight * (BANNER_HEIGHT_EXTEND / 100));
  offset = offset - (offset % 4);
  document.documentElement.style.setProperty("--banner-height-extend", `${offset}px`);
  document.documentElement.style.setProperty("--page-width", `${PAGE_WIDTH}rem`);
  document.documentElement.style.setProperty("--configHue", `${configHue}`);
  document.documentElement.style.setProperty("--banner-height", `${BANNER_HEIGHT}vh`);
  document.documentElement.style.setProperty("--banner-height-home", `${BANNER_HEIGHT_HOME}vh`);
  document.documentElement.style.setProperty("--bannerOffset", bannerOffset);
})();
