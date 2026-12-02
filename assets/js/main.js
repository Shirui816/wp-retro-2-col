(function () {
  'use strict';

  /* 1. Mobile Folder-Tab Menu Toggle */
  var navToggle = document.querySelector('.rr-nav-toggle');
  var navMenu   = document.querySelector('.rr-tabs-menu');
  if (navToggle && navMenu) {
    navToggle.addEventListener('click', function () {
      var expanded = navToggle.getAttribute('aria-expanded') === 'true';
      navToggle.setAttribute('aria-expanded', String(!expanded));
      navMenu.classList.toggle('is-open');
    });
  }

  /* 2. Retro Browser Back2Top with Live Scroll Progress */
  var backBtn      = document.getElementById('rr-back2top');
  var progressBar  = backBtn ? backBtn.querySelector('.rr-back2top-progress') : null;
  var ticking      = false;

  function updateBackToTop() {
    if (!backBtn) return;
    var scrollTop  = window.pageYOffset || document.documentElement.scrollTop;
    var docHeight  = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    var progress   = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;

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
  var codeBlocks = document.querySelectorAll('.rr-entry-content pre, .rr-comment-body pre');
  codeBlocks.forEach(function (pre) {
    if (pre.parentElement && pre.parentElement.classList.contains('rr-code-window')) {
      return;
    }

    var codeEl = pre.querySelector('code');
    var lang = 'CODE';
    var cls  = (pre.className + ' ' + (codeEl ? codeEl.className : ''));
    var match = cls.match(/language-([a-z0-9_-]+)/i);
    if (match && match[1]) {
      lang = match[1].toUpperCase();
    } else if (codeEl) {
      codeEl.classList.add('language-none');
    }

    var wrapper = document.createElement('div');
    wrapper.className = 'rr-code-window';

    var header = document.createElement('div');
    header.className = 'rr-code-header';
    header.innerHTML =
      '<div class="rr-code-header-left">' +
        '<span class="rr-code-dots" aria-hidden="true"><span></span><span></span><span></span></span>' +
        '<span class="rr-code-lang">' + lang + '</span>' +
      '</div>';

    var copyBtn = document.createElement('button');
    copyBtn.type = 'button';
    copyBtn.className = 'rr-code-copy';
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
