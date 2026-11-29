(function () {
  function init() {
    var shared = document.querySelector('[data-sei-sticky]');
    if (!shared) return;
    // Old imports contain per-page copies. Keep exactly one outside Elementor.
    document.querySelectorAll('.challenge-bar').forEach(function (bar) {
      if (bar !== shared) bar.remove();
    });
    var top = shared.querySelector('[data-sei-top]');
    if (top) top.addEventListener('click', function () {
      window.scrollTo({top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'});
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();