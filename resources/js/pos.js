const categoryButtons = document.querySelectorAll('[data-pos-category]');

categoryButtons.forEach((button) => {
    button.addEventListener('click', () => {
        categoryButtons.forEach((categoryButton) => {
            categoryButton.setAttribute('aria-pressed', String(categoryButton === button));
        });
    });
});
