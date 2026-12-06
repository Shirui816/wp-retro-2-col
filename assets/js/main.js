(function () {
  'use strict';

  /* 1. Firefox-Style Scrollable Browser Tab Strip
        - Shows left/right arrows ONLY when tabs overflow the toolbar width
        - Smooth arrow scrolling, boundary disabled states, edge fade,
          mouse wheel horizontal scroll, and initial auto-focus on active tab */
  var toolbar    = document.querySelector('.r2c-toolbar');
  var navMenu    = document.querySelector('.r2c-tabs-menu');
  var arrowsWrap = toolbar ? toolbar.querySelector('.r2c-toolbar-arrows') : null;
  var prevBtn    = toolbar ? toolbar.querySelector('.r2c-tabs-prev') : null;
  var nextBtn    = toolbar ? toolbar.querySelector('.r2c-tabs-next') : null;

  if (toolbar && navMenu && arrowsWrap && prevBtn && nextBtn) {
    var cachedArrowsWidth = 64;
    var userScrolledTabs  = false;

    function updateArrowButtons() {
      var maxScroll = Math.max(0, navMenu.scrollWidth - navMenu.clientWidth);
      var canLeft   = navMenu.scrollLeft > 2;
      var canRight  = navMenu.scrollLeft < maxScroll - 2;

      prevBtn.disabled = !canLeft;
      nextBtn.disabled = !canRight;

      navMenu.classList.toggle('can-scroll-left', canLeft);
      navMenu.classList.toggle('can-scroll-right', canRight);
    }

    function ensureActiveTabVisible() {
      if (userScrolledTabs || !toolbar.classList.contains('has-tabs-overflow')) return;
      var activeTab = navMenu.querySelector('.r2c-tab-current, .current-menu-item, .current_page_item');
      if (!activeTab) return;

      var tabLeft   = activeTab.offsetLeft;
      var tabRight  = tabLeft + activeTab.offsetWidth;
      var viewLeft  = navMenu.scrollLeft;
      var viewRight = viewLeft + navMenu.clientWidth;

      if (tabLeft < viewLeft) {
        navMenu.scrollLeft = Math.max(0, tabLeft - 12);
      } else if (tabRight > viewRight) {
        navMenu.scrollLeft = tabRight - navMenu.clientWidth + 12;
      }
      updateArrowButtons();
    }

    function updateTabOverflow() {
      var isShowing = toolbar.classList.contains('has-tabs-overflow');
      if (isShowing && arrowsWrap.offsetWidth > 0) {
        var cs  = window.getComputedStyle(toolbar);
        var gap = parseFloat(cs.columnGap || cs.gap) || 10;
        cachedArrowsWidth = arrowsWrap.offsetWidth + gap;
      }

      // Hysteresis-free check: compare total tab width against available width if arrows were hidden
      var availableIfHidden = navMenu.clientWidth + (isShowing ? cachedArrowsWidth : 0);
      var needsOverflow     = navMenu.scrollWidth > availableIfHidden + 2;

      if (needsOverflow !== isShowing) {
        toolbar.classList.toggle('has-tabs-overflow', needsOverflow);
      }

      if (needsOverflow) {
        updateArrowButtons();
      } else {
        navMenu.scrollLeft = 0;
        navMenu.classList.remove('can-scroll-left', 'can-scroll-right');
        prevBtn.disabled = true;
        nextBtn.disabled = true;
      }
    }

    function scrollTabsBy(direction) {
      userScrolledTabs = true;
      var step = Math.max(140, Math.round(navMenu.clientWidth * 0.65));
      navMenu.scrollBy({ left: direction * step, behavior: 'smooth' });
    }

    prevBtn.addEventListener('click', function () {
      scrollTabsBy(-1);
    });

    nextBtn.addEventListener('click', function () {
      scrollTabsBy(1);
    });

    navMenu.addEventListener('scroll', updateArrowButtons, { passive: true });
    navMenu.addEventListener('touchstart', function () {
      userScrolledTabs = true;
    }, { passive: true });

    // Firefox-style mouse wheel over tab bar scrolls horizontally when overflowing
    navMenu.addEventListener('wheel', function (e) {
      if (!toolbar.classList.contains('has-tabs-overflow')) return;
      if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
        e.preventDefault();
        userScrolledTabs = true;
        navMenu.scrollLeft += e.deltaY;
      }
    }, { passive: false });

    window.addEventListener('resize', updateTabOverflow, { passive: true });
    if (window.ResizeObserver) {
      var ro = new ResizeObserver(updateTabOverflow);
      ro.observe(toolbar);
      ro.observe(navMenu);
    }
    if (document.fonts && document.fonts.ready) {
      document.fonts.ready.then(function () {
        updateTabOverflow();
        ensureActiveTabVisible();
      });
    }

    updateTabOverflow();
    ensureActiveTabVisible();
  }

  /* 2. Retro Browser Back2Top with Live Scroll Progress */
  var backBtn     = document.getElementById('r2c-back2top');
  var progressBar = backBtn ? backBtn.querySelector('.r2c-back2top-progress') : null;
  var ticking     = false;

  function updateBackToTop() {
    if (!backBtn) return;
    var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    var docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    var progress  = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;

    if (scrollTop > 260) {
      backBtn.classList.add('is-visible');
    } else {
      backBtn.classList.remove('is-visible');
    }

    if (progressBar) {
      progressBar.style.width = progress.toFixed(1) + '%';
    }
    ticking = false;
  }

  if (backBtn) {
    window.addEventListener('scroll', function () {
      if (!ticking) {
        window.requestAnimationFrame(updateBackToTop);
        ticking = true;
      }
    }, { passive: true });

    backBtn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    updateBackToTop();
  }

  /* 3. Retro Code Window Wrapper & Copy Button for Prism / Gutenberg Code Blocks */
  var codeBlocks = document.querySelectorAll('.r2c-entry-content pre, .r2c-comment-body pre');
  codeBlocks.forEach(function (pre) {
    if (pre.parentElement && pre.parentElement.classList.contains('r2c-code-window')) {
      return;
    }

    var codeEl = pre.querySelector('code');
    var lang   = 'CODE';
    var cls    = (pre.className + ' ' + (codeEl ? codeEl.className : ''));
    var match  = cls.match(/language-([a-z0-9_-]+)/i);
    if (match && match[1]) {
      lang = match[1].toUpperCase();
    } else if (codeEl) {
      codeEl.classList.add('language-none');
    }

    var wrapper = document.createElement('div');
    wrapper.className = 'r2c-code-window';

    var header = document.createElement('div');
    header.className = 'r2c-code-header';
    header.innerHTML =
      '<div class="r2c-code-header-left">' +
        '<span class="r2c-code-dots" aria-hidden="true"><span></span><span></span><span></span></span>' +
        '<span class="r2c-code-lang">' + lang + '</span>' +
      '</div>';

    var copyBtn = document.createElement('button');
    copyBtn.type = 'button';
    copyBtn.className = 'r2c-code-copy';
    copyBtn.textContent = 'COPY';
    copyBtn.addEventListener('click', function () {
      var text = codeEl ? codeEl.innerText : pre.innerText;
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(function () {
          showCopied(copyBtn);
        });
      } else {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try { document.execCommand('copy'); } catch (e) {}
        document.body.removeChild(ta);
        showCopied(copyBtn);
      }
    });

    header.appendChild(copyBtn);
    pre.parentNode.insertBefore(wrapper, pre);
    wrapper.appendChild(header);
    wrapper.appendChild(pre);
  });

  function showCopied(btn) {
    btn.textContent = 'COPIED!';
    btn.classList.add('is-copied');
    window.setTimeout(function () {
      btn.textContent = 'COPY';
      btn.classList.remove('is-copied');
    }, 1600);
  }
})();
