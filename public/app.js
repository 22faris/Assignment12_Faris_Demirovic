const form = document.querySelector('#search');
const message = document.querySelector('#message');
const card = document.querySelector('#card');

async function searchHolidays(event) {
  if (event) event.preventDefault();
  const country = document.querySelector('#country');
  const year = document.querySelector('#year').value;
  card.hidden = true;
  message.textContent = 'Loading holidays…';
  try {
    const response = await fetch('api/holidays.php?' + new URLSearchParams({country: country.value, year}));
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'Search failed.');
    document.querySelector('#heading').textContent = country.selectedOptions[0].textContent + ' · ' + year;
    const list = document.querySelector('#holidays');
    list.replaceChildren();
    for (const holiday of data.holidays) {
      const item = document.createElement('li');
      const date = document.createElement('time');
      date.dateTime = holiday.date;
      date.textContent = holiday.date;
      const name = document.createElement('span');
      name.textContent = holiday.name + (holiday.localName !== holiday.name ? ' / ' + holiday.localName : '');
      item.append(date, name);
      list.append(item);
    }
    message.textContent = data.holidays.length ? '' : 'No holidays found.';
    card.hidden = !data.holidays.length;
  } catch (error) {
    message.textContent = error.message;
  }
}
form.addEventListener('submit', searchHolidays);
searchHolidays();
