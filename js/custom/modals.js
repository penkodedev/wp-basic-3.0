document.addEventListener('DOMContentLoaded', function() {
    var modals = [
        { modalId: "myModal",  buttonId: "openModal" },
        { modalId: "myModal2", buttonId: "openModal2" },
    ];

    document.addEventListener('click', function(event) {
        if (!(event.target instanceof Element)) {
            return;
        }

        var modalTrigger = event.target.closest('a[href*="#modal_"], a[href^="#penkode-modal-"]');

        if (modalTrigger) {
            var triggerUrl = new URL(modalTrigger.href, window.location.href);
            var modalMatch = triggerUrl.hash.match(/^#(?:penkode-)?modal[_-]?([1-9][0-9]*)$/);
            var modalTarget = null;

            if (triggerUrl.origin === window.location.origin && modalMatch) {
                modalTarget = document.getElementById('penkode-modal-' + modalMatch[1]);
            }

            if (modalTarget && modalTarget.classList.contains('penkode-dynamic-modal')) {
                event.preventDefault();
                modalTarget.classList.add('show');
                modalTarget.setAttribute('aria-hidden', 'false');
                setTimeout(function() {
                    modalTarget.style.opacity = "1";
                }, 10);
                var closeButton = modalTarget.querySelector('.close');
                if (closeButton) {
                    closeButton.focus();
                }
                return;
            }
        }

        modals.forEach(function(modalConfig) {
            var modal = document.getElementById(modalConfig.modalId);

            if (!modal) {
                return;
            }

            var trigger = event.target.closest('#' + modalConfig.buttonId);

            if (trigger) {
                event.preventDefault();
                modal.classList.add('show');
                setTimeout(function() {
                    modal.style.opacity = "1";
                }, 10);
                return;
            }

            var closeButton = event.target.closest('.close');

            if (event.target === modal || (closeButton && modal.contains(closeButton))) {
                modal.style.opacity = "0";
                setTimeout(function() {
                    modal.classList.remove('show');
                }, 500);
            }
        });

        var dynamicModal = event.target.closest('.penkode-dynamic-modal');

        if (dynamicModal && (event.target === dynamicModal || event.target.closest('.close'))) {
            dynamicModal.style.opacity = "0";
            dynamicModal.setAttribute('aria-hidden', 'true');
            setTimeout(function() {
                dynamicModal.classList.remove('show');
            }, 500);
        }
    });

    document.addEventListener('keydown', function(event) {
        if (event.key !== 'Escape') {
            return;
        }

        document.querySelectorAll('.penkode-dynamic-modal.show').forEach(function(modal) {
            modal.style.opacity = "0";
            modal.setAttribute('aria-hidden', 'true');
            setTimeout(function() {
                modal.classList.remove('show');
            }, 500);
        });
    });
});



// *********************  GIRAR ARROW ACCORDION ***********************************//
document.addEventListener('DOMContentLoaded', function () {
    const accButtons = document.querySelectorAll('.acc-button');
    
    accButtons.forEach(function (button) {
        const icon = button.querySelector('.acc-icon');
        const collapseElement = document.querySelector(button.getAttribute('data-bs-target'));

        // Evento que se activa cuando el acordeón se muestra (abre)
        collapseElement.addEventListener('shown.bs.collapse', function () {
            icon.classList.add('active');
        });

        // Evento que se activa cuando el acordeón se oculta (cierra)
        collapseElement.addEventListener('hidden.bs.collapse', function () {
            icon.classList.remove('active');
        });
    });
});
