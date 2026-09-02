function render() {
    const cart = getCart();
    const listEl = document.getElementById('cart-list');
    const emptyEl = document.getElementById('cart-empty');
    const summaryEl = document.getElementById('cart-summary');

    if (!cart.length) {
      listEl.innerHTML = '';
      emptyEl.style.display = '';
      summaryEl.style.display = 'none';
      return;
    }

    emptyEl.style.display = 'none';
    summaryEl.style.display = '';
    document.getElementById('cart-item-count').textContent = cart.length;

    listEl.innerHTML = cart.map((item, i) => `
      <div class="modal-item" style="margin-bottom:12px;">
        <div class="cover"></div>
        <div class="info" style="flex:1;">
          <h4>${item.title}</h4>
          <p>${item.meta || ''}</p>
        </div>
        <button type="button" class="icon-btn" aria-label="삭제" data-remove="${i}">
          <i class="ti ti-x" aria-hidden="true"></i>
        </button>
      </div>
    `).join('');

    listEl.querySelectorAll('[data-remove]').forEach(btn => {
      btn.addEventListener('click', () => {
        removeFromCart(Number(btn.dataset.remove));
        render();
      });
    });
  }

  document.getElementById('checkout-btn').addEventListener('click', () => {
    saveCart([]);
    document.getElementById('cart-list').style.display = 'none';
    document.getElementById('cart-summary').style.display = 'none';
    document.getElementById('checkout-success').classList.add('show');
  });

  render();
