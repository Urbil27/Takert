/**
 * Small progressive enhancements driven by data attributes, so views do not
 * need inline scripts.
 */
export function initUi() {
    initConditionalFields();
    initIconPreviews();
    initProvinceSelects();
    initPrintButtons();
    openModalWithErrors();

    // <form data-confirm="..."> asks before submitting (deletions).
    document.addEventListener('submit', (event) => {
        const message = event.target.dataset.confirm;

        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    });
}

// <div data-show-when="type=pdf"> is shown (and its inputs enabled) only
// while the form field `type` has the value `pdf`.
function initConditionalFields() {
    document.querySelectorAll('[data-show-when]').forEach((block) => {
        const [field, expected] = block.dataset.showWhen.split('=');
        const form = block.closest('form');

        const update = () => {
            const visible = new FormData(form).get(field) === expected;
            block.hidden = !visible;
            block.querySelectorAll('input, select, textarea').forEach((input) => {
                input.disabled = !visible;
            });
        };

        form.addEventListener('change', update);
        update();
    });
}

// <select data-icon-preview="#img"> swaps the image to the selected option's data-image.
function initIconPreviews() {
    document.querySelectorAll('select[data-icon-preview]').forEach((select) => {
        const preview = document.querySelector(select.dataset.iconPreview);
        const update = () => {
            preview.src = select.selectedOptions[0].dataset.image;
        };

        select.addEventListener('change', update);
        update();
    });
}

// Province/municipality selects powered by pselect.js (loaded from a CDN).
function initProvinceSelects() {
    document.querySelectorAll('[data-province-select]').forEach((container) => {
        if (typeof window.Pselect === 'undefined') {
            return;
        }

        new window.Pselect().create(
            container.querySelector('[data-province]'),
            container.querySelector('[data-municipality]'),
        );
    });
}

// <button data-print="#element"> prints only that element.
function initPrintButtons() {
    document.querySelectorAll('[data-print]').forEach((button) => {
        button.addEventListener('click', () => {
            const content = document.querySelector(button.dataset.print).innerHTML;
            const printWindow = window.open('', '_blank');

            printWindow.document.write(content);
            printWindow.document.close();
            printWindow.print();
            printWindow.close();
        });
    });
}

// <div data-open-modal="#modal"> re-opens the modal whose form failed validation.
function openModalWithErrors() {
    document.querySelectorAll('[data-open-modal]').forEach((element) => {
        const modal = document.querySelector(element.dataset.openModal);

        if (modal) {
            window.bootstrap.Modal.getOrCreateInstance(modal).show();
        }
    });
}
