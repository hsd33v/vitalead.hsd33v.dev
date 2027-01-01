// Enseña los productos ocultos en móvil
document.addEventListener('DOMContentLoaded', function () {

  const buttons = document.querySelectorAll('#loadMoreFeatured, #loadMoreRelated');
  if (!buttons.length) return;

  buttons.forEach(function (btn) {
    btn.addEventListener('click', function () {

      const block = btn.closest('.vitalR');
      if (!block) return;

      const hiddenProducts = block.querySelectorAll('ul.products > li.product');

      hiddenProducts.forEach(function (product) {
        product.style.display = 'block';
      });

      btn.remove();
    });
  });
});
