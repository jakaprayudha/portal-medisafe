for (const f of document.querySelectorAll('form[data-confirm]')) {
  f.addEventListener('submit', (e) => { if (!confirm(f.dataset.confirm)) e.preventDefault(); else dirty = false; });
}

let dirty = false;
const form = document.getElementById('editor');
if (form) {
  const err = document.getElementById('err');
  const showError = (m) => { err.textContent = m; err.hidden = !m; if (m) err.scrollIntoView({ block: 'center' }); };

  // Token selalu diambil baru, jadi tulisan tetap bisa disimpan setelah login ulang di tab lain.
  async function send(action, data) {
    const read = async (r) => {
      const d = await r.json().catch(() => ({ error: 'Server bermasalah. Coba lagi sebentar lagi.' }));
      if (!r.ok || d.error) throw new Error(d.error || 'Gagal. Coba lagi.');
      return d;
    };
    try {
      const { csrf } = await read(await fetch('/admin/?a=token'));
      return await read(await fetch('/admin/?a=' + action, { method: 'POST', headers: { 'X-CSRF': csrf }, body: data }));
    } catch (e) {
      throw e instanceof TypeError ? new Error('Tidak ada koneksi internet. Tulisan Anda belum tersimpan.') : e;
    }
  }
  const upload = (file) => {
    const d = new FormData();
    d.append('image', file);
    return send('upload', d).then((r) => r.url);
  };

  const pickImage = () => {
    const i = document.createElement('input');
    i.type = 'file';
    i.accept = 'image/jpeg,image/png,image/webp';
    i.onchange = () => i.files[0] && insertImages([i.files[0]]);
    i.click();
  };
  const quill = new Quill('#body', {
    theme: 'snow',
    placeholder: 'Tulis di sini…',
    formats: ['header', 'bold', 'italic', 'underline', 'strike', 'link', 'list', 'blockquote', 'image'],
    modules: {
      toolbar: {
        container: [[{ header: [2, 3, false] }], ['bold', 'italic', 'underline', 'strike'], [{ list: 'ordered' }, { list: 'bullet' }], ['blockquote', 'link', 'image'], ['clean']],
        handlers: { image: pickImage },
      },
      uploader: { mimetypes: ['image/jpeg', 'image/png', 'image/webp'], handler: (_range, files) => insertImages(files) },
    },
  });
  quill.root.setAttribute('aria-labelledby', 'isi');
  const labels = { '.ql-bold': 'Tebal', '.ql-italic': 'Miring', '.ql-underline': 'Garis bawah', '.ql-strike': 'Coret', '.ql-list[value=ordered]': 'Daftar bernomor', '.ql-list[value=bullet]': 'Daftar poin', '.ql-blockquote': 'Kutipan', '.ql-link': 'Link', '.ql-image': 'Gambar', '.ql-clean': 'Hapus format' };
  for (const [sel, t] of Object.entries(labels)) {
    const b = form.querySelector('.ql-toolbar button' + sel);
    b.title = t;
    b.setAttribute('aria-label', t);
  }

  async function insertImages(files) {
    showError('');
    for (const file of files) {
      try {
        const url = await upload(file);
        const at = quill.getSelection(true).index;
        quill.insertEmbed(at, 'image', url, 'user');
        quill.setSelection(at + 1);
      } catch (e) { showError(e.message); }
    }
  }

  const img = document.getElementById('cover-img');
  const del = document.getElementById('cover-del');
  const setCover = (url) => {
    form.elements.cover.value = url;
    img.hidden = del.hidden = !url;
    if (url) img.src = url;
    dirty = true;
  };
  document.getElementById('cover-file').addEventListener('change', async (e) => {
    const file = e.target.files[0];
    if (!file) return;
    showError('');
    try { setCover(await upload(file)); } catch (x) { showError(x.message); }
    e.target.value = '';
  });
  del.addEventListener('click', () => setCover(''));

  quill.on('text-change', (_d, _o, source) => { if (source === 'user') dirty = true; });
  form.addEventListener('input', () => { dirty = true; });
  addEventListener('beforeunload', (e) => { if (dirty) e.preventDefault(); });

  // Enter di kolom teks tidak boleh tanpa sengaja menerbitkan tulisan.
  form.addEventListener('keydown', (e) => { if (e.key === 'Enter' && e.target.matches('input')) e.preventDefault(); });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    showError('');
    const buttons = form.querySelectorAll('button[name=status]');
    const d = new FormData(form);
    d.set('status', e.submitter.value);
    d.set('id', form.dataset.id);
    d.set('body', quill.getSemanticHTML());
    buttons.forEach((b) => { b.disabled = true; });
    try {
      const { url } = await send('save', d);
      dirty = false;
      location.href = url;
    } catch (x) {
      showError(x.message);
      buttons.forEach((b) => { b.disabled = false; });
    }
  });
}
