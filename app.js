// بحث وتصفية بسيطة للبطاقات الموجودة بالفعل في الصفحة.
const searchInput = document.querySelector('#search');
const filterButtons = document.querySelectorAll('.filter');
const cards = document.querySelectorAll('.item-card');
const noResults = document.querySelector('#no-results');
let selectedFilter = 'all';

function updateCards() {
  const query = searchInput.value.trim().toLocaleLowerCase('ar');
  let visibleCount = 0;

  cards.forEach((card) => {
    const matchesType = selectedFilter === 'all' || card.dataset.type === selectedFilter;
    const matchesText = card.dataset.search.toLocaleLowerCase('ar').includes(query);
    const visible = matchesType && matchesText;
    card.hidden = !visible;
    if (visible) visibleCount += 1;
  });

  noResults.hidden = visibleCount !== 0 || cards.length === 0;
}

filterButtons.forEach((button) => {
  button.addEventListener('click', () => {
    selectedFilter = button.dataset.filter;
    filterButtons.forEach((filter) => filter.classList.toggle('active', filter === button));
    updateCards();
  });
});

searchInput.addEventListener('input', updateCards);
document.addEventListener('keydown', (event) => {
  if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
    event.preventDefault();
    searchInput.focus();
  }
});
