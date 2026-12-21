/**
 * Rise O Solution — Frontend Vanilla JavaScript
 * Pure event-driven DOM manipulation. No external libraries or frontend frameworks.
 */
document.addEventListener('DOMContentLoaded', function () {
  'use strict';

  // 1. Sticky Header Transition on Scroll
  const header = document.getElementById('site-header');
  if (header) {
    const handleScroll = () => {
      if (window.scrollY > 20) {
        header.classList.add('nav-scrolled');
        header.classList.remove('py-6');
      } else {
        header.classList.remove('nav-scrolled');
        header.classList.add('py-6');
      }
    };
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
  }

  // 2. Mobile Drawer & Navigation Handling
  const mobileToggle = document.getElementById('mobile-menu-btn');
  const mobileDrawer = document.getElementById('mobile-drawer');
  const mobileBackdrop = document.getElementById('mobile-backdrop');
  const mobileDrawerClose = document.getElementById('mobile-drawer-close');
  const mobileServicesBtn = document.getElementById('mobile-services-accordion-btn');
  const mobileServicesMenu = document.getElementById('mobile-services-menu');
  const mobileServicesChevron = document.getElementById('mobile-services-chevron');

  function openMobileMenu() {
    if (mobileDrawer && mobileBackdrop) {
      mobileDrawer.classList.remove('invisible', 'pointer-events-none');
      requestAnimationFrame(() => {
        mobileDrawer.classList.remove('translate-x-full');
        mobileDrawer.classList.add('translate-x-0');
      });
      mobileBackdrop.classList.remove('opacity-0', 'pointer-events-none');
      mobileBackdrop.classList.add('opacity-100', 'pointer-events-auto');
      document.body.classList.add('overflow-hidden');
      if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'true');
    }
  }

  function closeMobileMenu() {
    if (mobileDrawer && mobileBackdrop) {
      mobileDrawer.classList.add('translate-x-full');
      mobileDrawer.classList.remove('translate-x-0');
      mobileBackdrop.classList.remove('opacity-100', 'pointer-events-auto');
      mobileBackdrop.classList.add('opacity-0', 'pointer-events-none');
      document.body.classList.remove('overflow-hidden');
      if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'false');
      setTimeout(() => {
        if (mobileDrawer.classList.contains('translate-x-full')) {
          mobileDrawer.classList.add('invisible', 'pointer-events-none');
        }
      }, 300);
    }
  }

  if (mobileToggle) {
    mobileToggle.addEventListener('click', function () {
      const isExpanded = mobileToggle.getAttribute('aria-expanded') === 'true';
      if (isExpanded) {
        closeMobileMenu();
      } else {
        openMobileMenu();
      }
    });
  }

  if (mobileDrawerClose) {
    mobileDrawerClose.addEventListener('click', closeMobileMenu);
  }

  if (mobileBackdrop) {
    mobileBackdrop.addEventListener('click', closeMobileMenu);
  }

  // Close when pressing Escape key
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeMobileMenu();
  });

  // Close when clicking nav links inside mobile drawer
  document.querySelectorAll('.mobile-nav-link').forEach(function (link) {
    link.addEventListener('click', closeMobileMenu);
  });

  // Services accordion in mobile drawer
  if (mobileServicesBtn && mobileServicesMenu) {
    mobileServicesBtn.addEventListener('click', function () {
      const isClosed = mobileServicesMenu.classList.contains('hidden');
      if (isClosed) {
        mobileServicesMenu.classList.remove('hidden');
        mobileServicesMenu.classList.add('flex');
        if (mobileServicesChevron) mobileServicesChevron.classList.add('rotate-180');
        mobileServicesBtn.setAttribute('aria-expanded', 'true');
      } else {
        mobileServicesMenu.classList.add('hidden');
        mobileServicesMenu.classList.remove('flex');
        if (mobileServicesChevron) mobileServicesChevron.classList.remove('rotate-180');
        mobileServicesBtn.setAttribute('aria-expanded', 'false');
      }
    });
  }

  // 3. Services Interactive Tab Switching
  const serviceTabs = document.querySelectorAll('.service-tab-btn');
  const serviceContents = document.querySelectorAll('.service-content');
  if (serviceTabs.length && serviceContents.length) {
    serviceTabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        // Reset all tabs
        serviceTabs.forEach(function (t) {
          t.classList.remove('bg-[#17312D]', 'text-white');
          t.classList.add('bg-white', 'text-[#1a2b33]');
        });

        // Activate clicked tab
        tab.classList.remove('bg-white', 'text-[#1a2b33]');
        tab.classList.add('bg-[#17312D]', 'text-white');

        // Hide all contents
        serviceContents.forEach(function (c) {
          c.classList.add('hidden');
          c.classList.remove('block');
        });

        // Show target content
        const targetId = tab.getAttribute('data-target');
        const targetEl = document.getElementById(targetId);
        if (targetEl) {
          targetEl.classList.remove('hidden');
          targetEl.classList.add('block');
        }
      });
    });
  }

  // 4. Case Studies Carousel Switching
  const slides = document.querySelectorAll('.cs-slide');
  const prevBtn = document.getElementById('cs-prev');
  const nextBtn = document.getElementById('cs-next');
  let currentSlide = 0;

  function showSlide(index) {
    if (!slides.length) return;
    slides.forEach(function (slide, i) {
      if (i === index) {
        slide.classList.remove('hidden');
        slide.classList.add('flex');
        slide.style.animation = 'none';
        slide.offsetHeight; /* trigger reflow */
        slide.style.animation = '';
      } else {
        slide.classList.add('hidden');
        slide.classList.remove('flex');
      }
    });
  }

  if (prevBtn && nextBtn && slides.length) {
    prevBtn.addEventListener('click', function () {
      currentSlide = (currentSlide === 0) ? slides.length - 1 : currentSlide - 1;
      showSlide(currentSlide);
    });
    nextBtn.addEventListener('click', function () {
      currentSlide = (currentSlide === slides.length - 1) ? 0 : currentSlide + 1;
      showSlide(currentSlide);
    });
  }

  // 5. Dismissible Flash Alerts
  document.querySelectorAll('[data-alert-dismiss]').forEach(function (button) {
    button.addEventListener('click', function () {
      const alert = button.closest('.alert, [role="alert"]');
      if (alert) {
        alert.style.transition = 'opacity 200ms ease, transform 200ms ease';
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-6px)';
        setTimeout(() => alert.remove(), 200);
      }
    });
  });
});
