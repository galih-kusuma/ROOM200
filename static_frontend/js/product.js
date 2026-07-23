document.addEventListener('DOMContentLoaded', function () {
    const sizeInputs = document.querySelectorAll('input[name="size"]');
    const addToCartBtn = document.getElementById('addToCartBtn');

    function updateAddToCartButton() {
        const checkedInput = document.querySelector('input[name="size"]:checked');
        if (checkedInput) {
            addToCartBtn.disabled = false;
            addToCartBtn.textContent = 'Add To Cart';
        }
    }

    // Check on load (for pre-checked inputs like All Size)
    updateAddToCartButton();

    sizeInputs.forEach(input => {
        input.addEventListener('change', function () {
            updateAddToCartButton();
        });
    });
});
