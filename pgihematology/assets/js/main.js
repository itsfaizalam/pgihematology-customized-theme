/**
 * PGI Hematology Theme JavaScript
 * Handles mobile navigation, hero carousel, accordions, gallery lightbox, and scroll-to-top.
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		// 1. Mobile / Tablet Navigation Toggle (< 1200px)
		var mobileMenuBtn = document.getElementById('pgi-mobile-menu-btn');
		var primaryNav = document.getElementById('pgi-primary-nav');

		if (mobileMenuBtn && primaryNav) {
			mobileMenuBtn.addEventListener('click', function () {
				var isOpen = primaryNav.classList.toggle('is-open');
				mobileMenuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
			});
		}

		function toggleSubmenuItem(parentItem) {
			if (!parentItem) return;
			var submenu = parentItem.querySelector(':scope > .pgi-submenu');
			if (!submenu) return;
			var isOpen = submenu.classList.toggle('is-open');
			var btn = parentItem.querySelector(':scope > .pgi-mobile-submenu-toggle');
			if (btn) {
				btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
				btn.innerHTML = isOpen ? '&#9652;' : '&#9662;';
			}
		}

		// Mobile Submenu Accordions (button + placeholder/parent link clicks below 1200px)
		document.querySelectorAll('.pgi-mobile-submenu-toggle').forEach(function (btn) {
			btn.addEventListener('click', function (e) {
				e.preventDefault();
				e.stopPropagation();
				toggleSubmenuItem(btn.closest('.pgi-menu-item'));
			});
		});

		document.querySelectorAll('.pgi-menu-item.has-children > a').forEach(function (link) {
			link.addEventListener('click', function (e) {
				if (window.innerWidth >= 1200) return;
				var href = (link.getAttribute('href') || '').trim();
				if (href === '' || href === '#' || href.indexOf('#!') === 0) {
					e.preventDefault();
					e.stopPropagation();
					toggleSubmenuItem(link.closest('.pgi-menu-item'));
				}
			});
		});

		// Close mobile nav if clicking outside header on < 1200px
		document.addEventListener('click', function (e) {
			if (!primaryNav || !mobileMenuBtn || window.innerWidth >= 1200) return;
			var header = document.getElementById('masthead');
			if (header && !header.contains(e.target) && primaryNav.classList.contains('is-open')) {
				primaryNav.classList.remove('is-open');
				mobileMenuBtn.setAttribute('aria-expanded', 'false');
			}
		});

		// 2. Hero Carousel
		var heroCarousel = document.getElementById('pgi-hero-carousel');
		if (heroCarousel) {
			var slides = Array.from(heroCarousel.querySelectorAll('.pgi-hero-slide'));
			var dots = Array.from(heroCarousel.querySelectorAll('.pgi-hero-dot'));
			var prevBtn = document.getElementById('pgi-hero-prev');
			var nextBtn = document.getElementById('pgi-hero-next');
			var currentIndex = 0;
			var autoplayTimer = null;

			function showSlide(index) {
				if (!slides.length) return;
				currentIndex = (index + slides.length) % slides.length;
				slides.forEach(function (slide, idx) {
					slide.classList.toggle('is-active', idx === currentIndex);
				});
				dots.forEach(function (dot, idx) {
					dot.classList.toggle('is-active', idx === currentIndex);
				});
			}

			function startAutoplay() {
				stopAutoplay();
				if (slides.length > 1) {
					autoplayTimer = setInterval(function () {
						showSlide(currentIndex + 1);
					}, 7000);
				}
			}

			function stopAutoplay() {
				if (autoplayTimer) {
					clearInterval(autoplayTimer);
					autoplayTimer = null;
				}
			}

			if (prevBtn) {
				prevBtn.addEventListener('click', function () {
					showSlide(currentIndex - 1);
					startAutoplay();
				});
			}

			if (nextBtn) {
				nextBtn.addEventListener('click', function () {
					showSlide(currentIndex + 1);
					startAutoplay();
				});
			}

			dots.forEach(function (dot, idx) {
				dot.addEventListener('click', function () {
					showSlide(idx);
					startAutoplay();
				});
			});

			heroCarousel.addEventListener('mouseenter', stopAutoplay);
			heroCarousel.addEventListener('mouseleave', startAutoplay);
			startAutoplay();
		}

		// 3. Footer Quick Links Accordion
		document.querySelectorAll('.pgi-footer-accordion-btn').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var item = btn.closest('.pgi-footer-accordion-item');
				if (!item) return;
				var panel = item.querySelector('.pgi-footer-accordion-panel');
				var caret = btn.querySelector('.pgi-footer-caret');
				if (!panel) return;
				var isHidden = panel.classList.contains('hidden');
				panel.classList.toggle('hidden', !isHidden);
				btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
				btn.classList.toggle('text-black', isHidden);
				btn.classList.toggle('border-b-0', isHidden);
				if (caret) {
					caret.innerHTML = isHidden ? '&#9652;' : '&#9656;';
					caret.classList.toggle('text-black', isHidden);
				}
			});
		});

		// 4. FAQ Accordion (Upcoming Events)
		document.querySelectorAll('.pgi-faq-btn').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var item = btn.closest('.pgi-faq-item');
				if (!item) return;
				var answer = item.querySelector('.pgi-faq-answer');
				var icon = btn.querySelector('.pgi-faq-icon');
				if (!answer) return;
				var isHidden = answer.classList.contains('hidden');
				answer.classList.toggle('hidden', !isHidden);
				btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
				btn.classList.toggle('text-[#8A0303]', isHidden);
				btn.classList.toggle('text-[#C43131]', !isHidden);
				if (icon) {
					icon.innerHTML = isHidden ? '&#9652;' : '&#9656;';
				}
			});
		});

		// 5. Conditional Registration Fields (Upcoming Events)
		var regForSelect = document.getElementById('pgi-reg-for');
		var workshopWrap = document.getElementById('pgi-workshop-category-wrap');
		if (regForSelect && workshopWrap) {
			function toggleWorkshopField() {
				var val = regForSelect.value;
				workshopWrap.classList.toggle('hidden', val === 'Conference only');
			}
			regForSelect.addEventListener('change', toggleWorkshopField);
			toggleWorkshopField();
		}

		var payTypeSelect = document.getElementById('pgi-payment-applicable');
		var payDetailsWrap = document.getElementById('pgi-payment-fields-wrap');
		if (payTypeSelect && payDetailsWrap) {
			function togglePaymentFields() {
				payDetailsWrap.classList.toggle('hidden', payTypeSelect.value !== 'Applicable');
			}
			payTypeSelect.addEventListener('change', togglePaymentFields);
			togglePaymentFields();
		}

		// 6. Gallery & Image Lightbox Modal
		var lightboxTriggers = document.querySelectorAll('[data-pgi-lightbox]');
		if (lightboxTriggers.length) {
			var modal = document.createElement('div');
			modal.id = 'pgi-lightbox-modal';
			modal.className = 'fixed inset-0 z-[9999] bg-black/85 hidden items-center justify-center p-4';
			modal.innerHTML = '<button type="button" id="pgi-lightbox-close" class="absolute top-4 right-5 text-white text-3xl font-bold leading-none hover:text-[#FFB8B8]" aria-label="Close">&times;</button><img id="pgi-lightbox-img" src="" alt="" class="max-w-full max-h-[90vh] rounded-[6px] shadow-2xl object-contain">';
			document.body.appendChild(modal);

			var modalImg = document.getElementById('pgi-lightbox-img');
			var closeBtn = document.getElementById('pgi-lightbox-close');

			function closeLightbox() {
				modal.classList.add('hidden');
				modal.classList.remove('flex');
				modalImg.src = '';
			}

			lightboxTriggers.forEach(function (link) {
				link.addEventListener('click', function (e) {
					e.preventDefault();
					modalImg.src = link.getAttribute('href') || '';
					modalImg.alt = link.getAttribute('data-pgi-caption') || '';
					modal.classList.remove('hidden');
					modal.classList.add('flex');
				});
			});

			closeBtn.addEventListener('click', closeLightbox);
			modal.addEventListener('click', function (e) {
				if (e.target === modal) closeLightbox();
			});
			document.addEventListener('keydown', function (e) {
				if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeLightbox();
			});
		}

		// 7. Scroll to Top Button
		var scrollBtn = document.getElementById('pgi-scroll-top');
		if (scrollBtn) {
			window.addEventListener('scroll', function () {
				if (window.scrollY > 300) {
					scrollBtn.classList.remove('opacity-0', 'pointer-events-none');
					scrollBtn.classList.add('opacity-100');
				} else {
					scrollBtn.classList.add('opacity-0', 'pointer-events-none');
					scrollBtn.classList.remove('opacity-100');
				}
			});

			scrollBtn.addEventListener('click', function () {
				window.scrollTo({ top: 0, behavior: 'smooth' });
			});
		}
	});
})();
