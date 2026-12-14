/**
 * RentGeniux — Spring Text Reveal Engine
 * Splits [data-spring-text] elements into masked words with staggered spring physics.
 */
(function () {
  'use strict';

  const STAGGER_MS = 55;

  function wrapWordsInNode(node, counter) {
    if (node.nodeType === Node.TEXT_NODE) {
      const text = node.textContent;
      if (!text.trim()) return;

      const frag = document.createDocumentFragment();
      const parts = text.split(/(\s+)/);

      parts.forEach((part) => {
        if (!part) return;
        if (/^\s+$/.test(part)) {
          frag.appendChild(document.createTextNode(part));
        } else {
          const mask = document.createElement('span');
          mask.className = 'spring-word-mask';

          const word = document.createElement('span');
          word.className = 'spring-word';
          word.textContent = part;
          word.style.setProperty('--spring-delay', `${counter.index * STAGGER_MS}ms`);
          counter.index += 1;

          mask.appendChild(word);
          frag.appendChild(mask);
        }
      });

      node.parentNode.replaceChild(frag, node);
    } else if (node.nodeType === Node.ELEMENT_NODE) {
      Array.from(node.childNodes).forEach((child) => wrapWordsInNode(child, counter));
    }
  }

  function initSpringText() {
    const targets = document.querySelectorAll('[data-spring-text]');
    if (!targets.length) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-revealed');
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.2, rootMargin: '0px 0px -40px 0px' }
    );

    targets.forEach((el) => {
      if (prefersReduced) {
        el.classList.add('is-revealed');
        return;
      }

      const counter = { index: 0 };
      Array.from(el.childNodes).forEach((child) => wrapWordsInNode(child, counter));

      if (el.hasAttribute('data-spring-immediate')) {
        requestAnimationFrame(() => {
          requestAnimationFrame(() => el.classList.add('is-revealed'));
        });
      } else {
        observer.observe(el);
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initSpringText);
  } else {
    initSpringText();
  }
})();
