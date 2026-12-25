// add or remove item
document.addEventListener('DOMContentLoaded', () => {
  const container = document.getElementById('items-container');
  if (!container) return;

  function syncRows() {
    const rows = container.querySelectorAll('.item-row');

    rows.forEach((row, idx) => {
      const rowNumber = idx + 1;
      const isFirst = idx === 0;

      const nameLabel = row.querySelector('.item-label');
      if (nameLabel) {
        nameLabel.textContent = `ITEM ${rowNumber} NAME`;
      }

      const fields = [
        {
          control: row.querySelector('.item-name'),
          label: row.querySelector('.item-label'),
          prefix: 'i_name'
        },
        {
          control: row.querySelector('.item-unit'),
          label: row.querySelector('.item-unit-label'),
          prefix: 'i_unit'
        },
        {
          control: row.querySelector('.item-qty'),
          label: row.querySelector('.item-qty-label'),
          prefix: 'i_qty'
        }
      ];

      fields.forEach((field) => {
        if (!field.control || !field.label) return;

        const id = `${field.prefix}_${rowNumber}`;
        field.control.id = id;
        field.label.htmlFor = id;
      });

      const actionLabel = row.querySelector('.action-label');
      const actionsBox = row.querySelector('.row-actions');
      if (!actionsBox) return;

      if (isFirst) {
        if (actionLabel) actionLabel.textContent = 'ADD ITEM';
        actionsBox.innerHTML = `
          <button type="button" class="btn btn_add br_12 add-item-btn"
            aria-label="Add item">+</button>
        `;
      } else {
        if (actionLabel) actionLabel.textContent = 'ADD / REMOVE ITEM';
        actionsBox.innerHTML = `
          <button type="button" class="btn btn_add br_12 add-item-btn"
            aria-label="Add item">+</button>
          <button type="button" class="btn btn_remove br_12 remove-item-btn"
            aria-label="Remove item">−</button>
        `;
      }
    });
  }

  container.addEventListener('click', (e) => {
    const addBtn = e.target.closest('.add-item-btn');
    if (addBtn) {
      e.preventDefault();
      const currentRow = addBtn.closest('.item-row');
      const templateRow = container.querySelector('.item-row');
      if (!currentRow || !templateRow) return;

      const clone = templateRow.cloneNode(true);
      clone.removeAttribute('id');
      clone.querySelectorAll('[id]').forEach((el) => el.removeAttribute('id'));

      const nameInput = clone.querySelector('.item-name');
      const unitSelect = clone.querySelector('.item-unit');
      const qtyInput = clone.querySelector('.item-qty');

      if (nameInput) nameInput.value = '';
      if (unitSelect) unitSelect.selectedIndex = 0;
      if (qtyInput) qtyInput.value = '1';

      currentRow.insertAdjacentElement('afterend', clone);
      syncRows();
      return;
    }

    const removeBtn = e.target.closest('.remove-item-btn');
    if (removeBtn) {
      e.preventDefault();
      const rows = container.querySelectorAll('.item-row');
      if (rows.length > 1) {
        removeBtn.closest('.item-row')?.remove();
        syncRows();
      }
    }
  });

  syncRows();
});

//preventing form submissions when there are invalid fields
(() => {
  'use strict'

  const forms = document.querySelectorAll('form[data-bs-validate]')

  for (const form of forms) {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }

      for (const control of form.elements) {
        if (control.willValidate) {
          control.setAttribute('aria-invalid', String(!control.validity.valid))
        }
      }
    })

    // Clear aria-invalid as users correct individual fields
    form.addEventListener('input', event => {
      const control = event.target
      if (control.willValidate && control.hasAttribute('aria-invalid')) {
        control.setAttribute('aria-invalid', String(!control.validity.valid))
      }
    })
  }
})()
