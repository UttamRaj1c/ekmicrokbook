<?= $this->extend('partials/main') ?>

<?= $this->section('content') ?>

<style>
   

    .container {
      max-width: 1000px;
      margin: auto;
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .view-toggle {
      text-align: center;
      margin-bottom: 20px;
    }

    .calendar-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;
    }

    .calendar-header h2 {
      margin: 0;
    }

    .calendar-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 5px;
    }

    .day-name, .day {
      text-align: center;
      padding: 10px;
      font-weight: 500;
    }

    .day-name {
      background-color: #f0f0f0;
      border-radius: 4px;
    }

    .day {
      background-color: #fff;
      border-radius: 6px;
      height: 80px;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      justify-content: flex-start;
      padding: 6px;
      border: 1px solid #e2e2e2;
      cursor: pointer;
      transition: background 0.3s;
      font-size: 14px;
    }

    .day:hover {
      background-color: #e8f0fe;
    }

    .today {
      background-color: #cfe3ff;
      font-weight: bold;
      border: 2px solid #4285f4;
    }

    .list-view {
      display: none;
    }

    .list-item {
      padding: 10px;
      border-bottom: 1px solid #eee;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .event-text {
  font-size: 12px;
  color: #ffffff;
  background-color: #4285f4;
  border-radius: 5px;
  padding: 5px 10px;
  text-align: left;
  width: 100%;
  display: flex;
}


    .active-view {
      display: block;
    }

    .controls {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .controls button {
      margin-left: 5px;
    }

    .list-item {
  display: flex;
  align-items: center;
  padding: 10px;
  margin-bottom: 8px;
  background-color: #f9f9f9;
  border-radius: 8px;
}

.list-date {
  width: 15% !important;
  
  padding-right: 10px;
  font-weight: bold;
  color: #333;
}

.list-separator {
  width: 1%;
  height: 100%;
  background-color: #ccc;
  margin: 0 10px;
}

.list-event {
  width: 84% !important;
  
  padding-left: 10px;
  color: #007bff;
}

  </style>

<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main_background_color">

  <div class="page-content">

    <div class="container-fluid">
      <div class="row">
        <div class="col">
          <div class="h-100">

            <?= $this->include('partials/director_nav') ?>
          </div>
        </div>
      </div>
    </div>
    <div class="container-fluid mt-5 mb-5">
    <div class="view-toggle">
      <button type="button" class="btn btn-success" onclick="setView('calendar')">Month View</button>
      <button type="button" class="btn btn-info" onclick="setView('list')">List View</button>
      
    </div>

    <div id="calendarView" class="active-view">
      <div class="calendar-header">
        <button type="button" class="btn btn-light" onclick="prevMonth()">❮</button>
        <h2 id="monthYearLabel"></h2>
        <button type="button" class="btn btn-light" onclick="nextMonth()">❯</button>
      </div>
      <div class="calendar-grid" id="dayNames"></div>
      <div class="calendar-grid" id="calendarDays"></div>
    </div>

    <div id="listView" class="list-view">
      <div class="calendar-header">
        <button type="button" class="btn btn-light" onclick="prevMonth()">❮</button>
        <h2 id="listMonthYearLabel"></h2>
        <button type="button" class="btn btn-light" onclick="nextMonth()">❯</button>
      </div>
      <div id="listContainer"></div>
    </div>
  </div>
  </div>
</div>

<script>
  const dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
const monthNames = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December'
];

const events = {};

const serverEvents = <?= json_encode($data) ?>;

let currentDate = new Date();
let currentMonth = currentDate.getMonth();
let currentYear = currentDate.getFullYear();

const dayNamesContainer = document.getElementById('dayNames');
const calendarContainer = document.getElementById('calendarDays');
const monthYearLabel = document.getElementById('monthYearLabel');
const listMonthYearLabel = document.getElementById('listMonthYearLabel');
const listContainer = document.getElementById('listContainer');


dayNames.forEach(name => {
  const div = document.createElement('div');
  div.className = 'day-name';
  div.textContent = name;
  dayNamesContainer.appendChild(div);
});


function addEvent(day, title) {
  const dayNum = parseInt(day);
  if (isNaN(dayNum) || dayNum < 1 || dayNum > 31 || !title) return;
  const key = String(dayNum).padStart(2, '0');
  events[key] = title;
}


function loadEventsForMonth(month, year) {
  for (const key in events) {
    delete events[key]; 
  }

  serverEvents.forEach(e => {
    const day = parseInt(e.cc_filling_day);
    const eventMonth = parseInt(e.cc_filling_month) - 1;
    
    const title = e.cc_comp_name;

    if (eventMonth === month) {
      addEvent(day, title);
    }
  });
}


function renderCalendar(month, year) {
  calendarContainer.innerHTML = '';
  monthYearLabel.textContent = `${monthNames[month]} ${year}`;
  const firstDay = new Date(year, month, 1).getDay();
  const daysInMonth = new Date(year, month + 1, 0).getDate();

  for (let i = 0; i < firstDay; i++) {
    const emptyCell = document.createElement('div');
    emptyCell.className = 'day';
    calendarContainer.appendChild(emptyCell);
  }

  for (let day = 1; day <= daysInMonth; day++) {
    const dayCell = document.createElement('div');
    dayCell.className = 'day';
    dayCell.textContent = day;

    if (
      day === currentDate.getDate() &&
      month === currentDate.getMonth() &&
      year === currentDate.getFullYear()
    ) {
      dayCell.classList.add('today');
    }

    const key = `${String(day).padStart(2, '0')}`;
    if (events[key]) {
      const eventText = document.createElement('div');
      eventText.className = 'event-text';
      eventText.textContent = events[key];
      dayCell.appendChild(eventText);
    }

    calendarContainer.appendChild(dayCell);
  }
}


function renderList(month, year) {
  listContainer.innerHTML = '';
  listMonthYearLabel.textContent = `${monthNames[month]} ${year}`;
  const daysInMonth = new Date(year, month + 1, 0).getDate();

  for (let d = 1; d <= daysInMonth; d++) {
    const date = new Date(year, month, d);
    const item = document.createElement('div');
    item.className = 'list-item';

    const key = `${String(d).padStart(2, '0')}`;
    const dateText = `${dayNames[date.getDay()]}, ${monthNames[month]} ${d}, ${year}`;

    const dateDiv = document.createElement('div');
    dateDiv.className = 'list-date';
    dateDiv.textContent = dateText;

    const separator = document.createElement('div');
    separator.className = 'list-separator';

    const eventDiv = document.createElement('div');
    eventDiv.className = 'list-event';
    eventDiv.textContent = events[key] || '';

    item.appendChild(dateDiv);
    item.appendChild(separator);
    item.appendChild(eventDiv);
    listContainer.appendChild(item);
  }
}


function setView(view) {
  loadEventsForMonth(currentMonth, currentYear); 

  document.getElementById('calendarView').style.display = 'none';
  document.getElementById('listView').style.display = 'none';

  if (view === 'calendar') {
    document.getElementById('calendarView').style.display = 'block';
    renderCalendar(currentMonth, currentYear);
  } else if (view === 'list') {
    document.getElementById('listView').style.display = 'block';
    renderList(currentMonth, currentYear);
  }
}


function prevMonth() {
  currentMonth--;
  if (currentMonth < 0) {
    currentMonth = 11;
    currentYear--;
  }
  setView(
    document.getElementById('calendarView').style.display === 'block'
      ? 'calendar'
      : 'list'
  );
}


function nextMonth() {
  currentMonth++;
  if (currentMonth > 11) {
    currentMonth = 0;
    currentYear++;
  }
  setView(
    document.getElementById('calendarView').style.display === 'block'
      ? 'calendar'
      : 'list'
  );
}


setView('calendar');

</script>


<?= $this->endSection() ?>
