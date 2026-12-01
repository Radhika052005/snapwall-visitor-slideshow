(() => {
  const SLIDE_DURATION_MS = 8000;
  const POLL_INTERVAL_MS = 3000;

  const stage = document.getElementById('slideshow');
  const counter = document.getElementById('photoCounter');
  const captionAuthor = document.getElementById('captionAuthor');
  const progressBar = document.getElementById('slideProgress');
  const emptyTemplate = document.getElementById('emptyState')?.outerHTML || '';

  if (!stage || !counter || !captionAuthor) {
    return;
  }

  let slides = [];
  let activeIndex = 0;
  let advanceTimer = null;

  const setCounter = () => {
    counter.textContent = slides.length ? `${activeIndex + 1} / ${slides.length}` : '0 / 0';
  };

  const restartProgressBar = () => {
    if (!progressBar) return;
    progressBar.classList.remove('running');
    void progressBar.offsetWidth; // trigger CSS animation restart
    if (slides.length > 0) {
      progressBar.classList.add('running');
    }
  };

  const ensureEmptyState = () => {
    if (slides.length > 0) {
      const existingEmpty = stage.querySelector('.empty-state');
      if (existingEmpty) {
        existingEmpty.remove();
      }
      return;
    }

    if (!stage.querySelector('.empty-state') && emptyTemplate) {
      stage.innerHTML = emptyTemplate;
    }
    captionAuthor.textContent = 'SnapWall Community';
    if (progressBar) {
      progressBar.classList.remove('running');
    }
    setCounter();
  };

  const stopTimer = () => {
    if (advanceTimer) {
      clearInterval(advanceTimer);
      advanceTimer = null;
    }
  };

  const startTimer = () => {
    if (advanceTimer || slides.length === 0) return;
    advanceTimer = setInterval(() => {
      if (slides.length > 1) {
        activate(activeIndex + 1);
      } else if (slides.length === 1) {
        restartProgressBar();
      }
    }, SLIDE_DURATION_MS);
  };

  const activate = (nextIndex) => {
    if (!slides.length) {
      stopTimer();
      ensureEmptyState();
      return;
    }

    activeIndex = ((nextIndex % slides.length) + slides.length) % slides.length;
    slides.forEach((slide, i) => {
      slide.img.classList.toggle('active', i === activeIndex);
    });

    captionAuthor.textContent = slides[activeIndex].visitorName || 'SnapWall Guest';
    setCounter();
    restartProgressBar();
  };

  const removeSlideById = (photoId) => {
    const idx = slides.findIndex((s) => s.id === photoId);
    if (idx < 0) return;

    const wasActive = idx === activeIndex;
    slides[idx].img.remove();
    slides.splice(idx, 1);

    if (slides.length === 0) {
      activeIndex = 0;
      stopTimer();
      ensureEmptyState();
      return;
    }

    if (idx < activeIndex) {
      activeIndex -= 1;
    } else if (activeIndex >= slides.length) {
      activeIndex = 0;
    }

    if (wasActive) {
      activate(activeIndex);
    } else {
      setCounter();
    }
  };

  const addPhoto = (photo) => {
    const id = Number(photo.id);
    if (slides.some((s) => s.id === id)) {
      return;
    }

    const img = document.createElement('img');
    img.className = 'slide-image';
    img.src = window.PHOTO_BASE + encodeURIComponent(photo.filename);
    img.alt = `Photo shared by ${photo.visitor_name || 'visitor'}`;

    img.addEventListener('error', () => {
      removeSlideById(id);
    });

    stage.append(img);
    slides.push({
      id,
      img,
      visitorName: photo.visitor_name,
    });

    ensureEmptyState();

    if (slides.length === 1) {
      activate(0);
      startTimer();
    } else {
      setCounter();
    }
  };

  const syncWithServer = (serverPhotos) => {
    const serverIds = new Set(serverPhotos.map((p) => Number(p.id)));

    // Remove slides deleted by visitors since the last poll
    const toRemove = slides.filter((s) => !serverIds.has(s.id)).map((s) => s.id);
    toRemove.forEach(removeSlideById);

    // Append newly uploaded photos without resetting the active slide
    serverPhotos.forEach(addPhoto);
  };

  const poll = async () => {
    try {
      const response = await fetch(window.SLIDESHOW_API, { cache: 'no-store' });
      if (!response.ok) {
        throw new Error(`HTTP ${response.status}`);
      }
      const data = await response.json();
      syncWithServer(Array.isArray(data.photos) ? data.photos : []);
    } catch (err) {
      console.warn('Slideshow poll failed:', err);
    }
  };

  ensureEmptyState();
  poll();
  setInterval(poll, POLL_INTERVAL_MS);
})();
