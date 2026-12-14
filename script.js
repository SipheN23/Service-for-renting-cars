// Filter cars by type
document.querySelectorAll('.chip').forEach(chip => {
  chip.addEventListener('click', () => {
    document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
    chip.classList.add('active');
    const t = chip.dataset.type;
    document.querySelectorAll('.card').forEach(card => {
      card.hidden = !(t === 'All' || card.dataset.type === t);
    });
  });
});

// Booking modal
const modal = document.getElementById('modal');
const start = document.getElementById('start');
const end = document.getElementById('end');
const totalEl = document.getElementById('total');
const errorEl = document.getElementById('error');
let price = 0;
const today = new Date().toISOString().split('T')[0];

function updateTotal() {
  errorEl.textContent = '';
  if (!start.value || !end.value) { totalEl.textContent = 'Select your dates to see the total.'; return; }
  const days = Math.round((new Date(end.value) - new Date(start.value)) / 86400000);
  if (days < 0) { totalEl.textContent = ''; errorEl.textContent = 'Return date cannot be before pick-up.'; return; }
  const n = Math.max(1, days);
  totalEl.textContent = `${n} day${n > 1 ? 's' : ''} x R${price} = R${(n * price).toLocaleString('en-ZA')}`;
}

document.querySelectorAll('.book-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    price = Number(btn.dataset.price);
    document.getElementById('car_id').value = btn.dataset.id;
    document.getElementById('mtitle').textContent = 'Book ' + btn.dataset.name;
    start.min = end.min = today;
    modal.hidden = false;
    document.querySelector('#form input[name=name]').focus();
    updateTotal();
  });
});
start.addEventListener('change', () => { end.min = start.value || today; updateTotal(); });
end.addEventListener('change', updateTotal);

const closeModal = () => { modal.hidden = true; };
document.getElementById('close').addEventListener('click', closeModal);
modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

document.getElementById('form').addEventListener('submit', e => {
  const f = e.target;
  if (![...f.querySelectorAll('[required]')].every(i => i.value.trim())) {
    e.preventDefault(); errorEl.textContent = 'Please fill in all fields.';
  } else if (new Date(end.value) < new Date(start.value)) {
    e.preventDefault(); errorEl.textContent = 'Return date cannot be before pick-up.';
  }
});
