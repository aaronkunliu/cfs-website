(function () {
  'use strict';
  var delimiters = [
    { left: '$$', right: '$$', display: true },
    { left: '\\[', right: '\\]', display: true },
    { left: '$', right: '$', display: false },
    { left: '\\(', right: '\\)', display: false }
  ];
  function renderTarget(el) {
    if (!el || typeof window.renderMathInElement !== 'function') return;
    try {
      window.renderMathInElement(el, {
        delimiters: delimiters,
        throwOnError: false,
        ignoredTags: ['script', 'noscript', 'style', 'textarea', 'pre', 'code']
      });
    } catch (e) {}
  }
  window.MathJax = window.MathJax || {};
  window.MathJax.typesetPromise = function (elements) {
    var list = Array.isArray(elements) && elements.length ? elements : [document.body];
    if (typeof window.renderMathInElement === 'function') {
      list.forEach(renderTarget);
      return Promise.resolve();
    }
    return new Promise(function (resolve) {
      var tries = 0;
      var timer = setInterval(function () {
        tries++;
        if (typeof window.renderMathInElement === 'function') {
          clearInterval(timer);
          list.forEach(renderTarget);
          resolve();
        } else if (tries >= 50) {
          clearInterval(timer);
          resolve();
        }
      }, 100);
    });
  };
})();
