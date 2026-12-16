const initialized = new WeakSet<HTMLElement>();

export function initReactions() {
  document.querySelectorAll<HTMLElement>(".gh-reactions").forEach((block) => {
    if (initialized.has(block)) return;
    initialized.add(block);
    setup(block);
  });
}

function setup(block: HTMLElement) {
  const addBtn = block.querySelector<HTMLButtonElement>(".gh-add");
  const panel = block.querySelector<HTMLElement>(".gh-panel");
  if (!addBtn || !panel) return;
  const cid = block.dataset.cid ?? "";
  const url = block.dataset.url ?? "";
  const storeKey = "fuwari_react_" + cid;
  const sel = new Set((localStorage.getItem(storeKey) || "").split(",").filter(Boolean));
  const badges: Record<string, HTMLButtonElement> = {};

  block.querySelectorAll<HTMLButtonElement>(".gh-badge").forEach((b) => {
    badges[b.dataset.key ?? ""] = b;
  });
  block.querySelectorAll<HTMLButtonElement>(".gh-item").forEach((item) => {
    if (sel.has(item.dataset.key ?? "")) item.classList.add("selected");
  });

  function ensureBadge(key: string): HTMLButtonElement | null {
    const existing = badges[key];
    if (existing) return existing;
    const ref = block.querySelector<HTMLButtonElement>('.gh-item[data-key="' + key + '"]');
    if (!ref) return null;
    const badge = ref.cloneNode(true) as HTMLButtonElement;
    badge.classList.remove("gh-item");
    badge.classList.add("gh-badge");
    const countSpan = document.createElement("span");
    countSpan.className = "gh-count";
    badge.appendChild(countSpan);
    badges[key] = badge;
    block.insertBefore(badge, block.querySelector(".relative")?.nextSibling ?? null);
    badge.addEventListener("click", () => react(key));
    return badge;
  }
  if (sel.size) {
    sel.forEach((k) => {
      const b = ensureBadge(k);
      if (b) b.classList.add("selected");
    });
  }

  function closePanel() {
    panel!.classList.remove("open");
    panel!.hidden = true;
    addBtn!.setAttribute("aria-expanded", "false");
  }

  addBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    if (panel.hidden) {
      panel.hidden = false;
      requestAnimationFrame(() => panel.classList.add("open"));
      addBtn.setAttribute("aria-expanded", "true");
    } else {
      closePanel();
    }
  });
  document.addEventListener("click", (e) => {
    if (!block.contains(e.target as Node)) closePanel();
  });
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") closePanel();
  });

  function post(key: string, action: string) {
    return fetch(url + "?reaction=1&cid=" + cid + "&emoji=" + key + "&action=" + action)
      .then((r) => r.json())
      .then((data) => (data && data.ok ? data : null));
  }

  function setBadge(key: string, count: number) {
    const badge = ensureBadge(key);
    if (!badge) return;
    const span = badge.querySelector(".gh-count");
    if (span) span.textContent = String(count);
    badge.hidden = count <= 0;
  }

  function persist() {
    if (sel.size) localStorage.setItem(storeKey, Array.from(sel).join(","));
    else localStorage.removeItem(storeKey);
  }

  function setSelected(key: string, on: boolean) {
    if (on) sel.add(key);
    else sel.delete(key);
    block.querySelectorAll<HTMLButtonElement>(".gh-item").forEach((item) => {
      item.classList.toggle("selected", sel.has(item.dataset.key ?? ""));
    });
    Object.keys(badges).forEach((k) => {
      badges[k].classList.toggle("selected", sel.has(k));
    });
    persist();
  }

  function react(key: string) {
    if (block.dataset.busy) return;
    const on = !sel.has(key);
    block.dataset.busy = "1";
    post(key, on ? "add" : "remove")
      .then((data) => {
        if (data) {
          setBadge(key, data.count);
          setSelected(key, on);
        }
      })
      .finally(() => {
        delete block.dataset.busy;
      });
  }

  block.querySelectorAll<HTMLButtonElement>(".gh-item").forEach((btn) => {
    btn.addEventListener("click", () => react(btn.dataset.key ?? ""));
  });
  block.querySelectorAll<HTMLButtonElement>(".gh-badge").forEach((btn) => {
    btn.addEventListener("click", () => react(btn.dataset.key ?? ""));
  });
}
