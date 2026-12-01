document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('photoInput');
  const zone = document.getElementById('dropZone');
  const grid = document.getElementById('previewGrid');
  const message = document.getElementById('selectionMessage');
  const form = document.getElementById('uploadForm');

  if (!input || !zone || !grid || !message) {
    return;
  }

  const VALID_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
  const MAX_FILES = 10;
  const MAX_BYTES = 5 * 1024 * 1024;
  let selected = [];
  let previewUrls = [];

  const revokePreviews = () => {
    previewUrls.forEach((url) => URL.revokeObjectURL(url));
    previewUrls = [];
  };

  const syncInput = () => {
    const dt = new DataTransfer();
    selected.forEach((file) => dt.items.add(file));
    input.files = dt.files;
  };

  const formatSize = (bytes) => {
    if (bytes < 1024 * 1024) {
      return `${Math.max(1, Math.round(bytes / 1024))} KB`;
    }
    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
  };

  const render = (customMessage = null) => {
    revokePreviews();
    grid.innerHTML = '';

    selected.forEach((file, index) => {
      const item = document.createElement('div');
      item.className = 'preview-item';

      const objectUrl = URL.createObjectURL(file);
      previewUrls.push(objectUrl);

      const img = document.createElement('img');
      img.src = objectUrl;
      img.alt = file.name;

      const removeBtn = document.createElement('button');
      removeBtn.type = 'button';
      removeBtn.textContent = '×';
      removeBtn.setAttribute('aria-label', `Remove ${file.name}`);
      removeBtn.addEventListener('click', () => {
        selected.splice(index, 1);
        syncInput();
        render();
      });

      const name = document.createElement('small');
      name.className = 'preview-name';
      name.textContent = `${file.name} (${formatSize(file.size)})`;

      item.append(img, removeBtn, name);
      grid.append(item);
    });

    if (customMessage) {
      message.textContent = customMessage;
    } else {
      message.textContent = selected.length
        ? `${selected.length} of ${MAX_FILES} photo(s) ready to publish.`
        : 'No photos selected yet.';
    }
  };

  const addFiles = (files) => {
    const problems = [];
    [...files].forEach((file) => {
      if (!VALID_TYPES.includes(file.type)) {
        problems.push(`${file.name}: only JPG, PNG, or WEBP allowed.`);
        return;
      }
      if (file.size > MAX_BYTES) {
        problems.push(`${file.name}: exceeds 5 MB limit.`);
        return;
      }
      if (selected.some((f) => f.name === file.name && f.size === file.size)) {
        return;
      }
      if (selected.length >= MAX_FILES) {
        problems.push(`Maximum ${MAX_FILES} photos per upload.`);
        return;
      }
      selected.push(file);
    });

    syncInput();
    render(problems.length ? problems.join(' ') : null);
  };

  input.addEventListener('change', (e) => addFiles(e.target.files));

  zone.addEventListener('click', (e) => {
    if (e.target !== input) {
      input.click();
    }
  });

  zone.addEventListener('dragover', (e) => {
    e.preventDefault();
    zone.classList.add('dragging');
  });

  zone.addEventListener('dragleave', () => {
    zone.classList.remove('dragging');
  });

  zone.addEventListener('drop', (e) => {
    e.preventDefault();
    zone.classList.remove('dragging');
    addFiles(e.dataTransfer.files);
  });

  if (form) {
    form.addEventListener('submit', (e) => {
      if (!selected.length) {
        e.preventDefault();
        message.textContent = 'Please select at least one valid photo before publishing.';
      }
    });
  }
});
