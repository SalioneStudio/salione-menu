(() => {
  const clean = s => s.toLowerCase().replace(/ي/g,'ی').replace(/ك/g,'ک').replace(/[\s\u200c\u064b-\u065f]/g,'');
  for (const host of document.querySelectorAll('.slm[data-items]')) {
    if (host.querySelector('dialog')) continue;
    const rows = JSON.parse(host.dataset.items);
    const ids = new Map(rows.map(row => [row[0], row]));
    const fa = host.dataset.fa === '1';
    const [search, close, back, all, empty, sub] = fa ?
      ['جستجو در دسته‌ها','بستن','بازگشت','همهٔ ','دسته‌ای پیدا نشد','زیرمجموعه‌های '] :
      ['Search categories','Close','Back','All ','No categories found','Subcategories of '];
    const trigger = host.querySelector('button');
    const dialog = document.createElement('dialog');
    dialog.setAttribute('aria-label', trigger.textContent);
    dialog.innerHTML = '<header><button type="button">×</button><strong></strong></header><input type="search"><nav></nav>';
    host.append(dialog);
    const x = dialog.querySelector('button');
    x.setAttribute('aria-label',close);
    const field = dialog.querySelector('input');
    field.placeholder = search;
    field.setAttribute('aria-label',search);
    const list = dialog.querySelector('nav');
    const title = dialog.querySelector('strong');
    const groups = new Map();
    for (const row of rows) {
      const parent = ids.has(row[1]) ? row[1] : 0;
      if (!groups.has(parent)) groups.set(parent,[]);
      groups.get(parent).push(row);
    }
    let current;
    function link(name,url) {
      const a = document.createElement('a');
      a.textContent = name;
      a.href = url;
      return a;
    }
    function button(name,action) {
      const b = document.createElement('button');
      b.type = 'button';
      b.textContent = name;
      b.onclick = action;
      return b;
    }
    function render() {
      const q = clean(field.value);
      list.replaceChildren();
      title.textContent = current && !q ? current[2] : trigger.textContent;
      if (current && !q) {
        list.append(button(back,()=>go(ids.get(current[1]))),link(all+current[2],current[3]));
      }
      const matches = q ? rows.filter(r=>clean(r[2]).includes(q)) : groups.get(current?.[0] || 0) || [];
      if (!matches.length) list.append(empty);
      for (const row of matches) {
        const [id,,name,url] = row;
        const line = document.createElement('div');
        line.append(link(name,url));
        if (groups.has(id)) {
          const more = button(host.dir==='rtl'?'‹':'›',()=>go(row));
          more.setAttribute('aria-label',sub+name);
          line.append(more);
        }
        list.append(line);
      }
      list.scrollTop = 0;
    }
    function go(row) {
      current = row;
      field.value = '';
      render();
      list.querySelector('button,a')?.focus();
    }
    field.oninput = render;
    trigger.onclick = () => {
      current = undefined;
      field.value = '';
      render();
      dialog.showModal();
    };
    x.onclick = () => dialog.close();
    dialog.onclose = () => trigger.focus();
  }
})();
