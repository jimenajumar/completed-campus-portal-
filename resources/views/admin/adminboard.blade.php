
@extends('layouts.admin')

@section('title', 'Admin Dashboard - ACES')

@section('content')

<div class="max-w-7xl mx-auto">

    <!-- Welcome Section -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-blue-950">Admin Dashboard</h1>
        <p class="text-gray-500 mt-2">
            Welcome to the ACES Tagum College Inc. Administration Portal.
        </p>
    </div>

    <!-- Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-red-700">
            <p class="text-gray-500 text-sm">Total Students</p>
            <h2 class="text-3xl font-bold text-blue-950 mt-2">{{ $totalStudents }}</h2>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-700">
            <p class="text-gray-500 text-sm">Pending Events</p>
            <h2 class="text-3xl font-bold text-blue-950 mt-2">{{ $pendingEvents }}</h2>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-600">
            <p class="text-gray-500 text-sm">Announcements</p>
            <h2 class="text-3xl font-bold text-blue-950 mt-2">{{ $totalAnnouncements }}</h2>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-purple-600">
            <p class="text-gray-500 text-sm">Total Clubs</p>
            <h2 class="text-3xl font-bold text-blue-950 mt-2">{{ $totalClubs }}</h2>
        </div>

    </div>

    <!-- Management Section -->
    <div class="mt-10">
        <h2 class="text-xl font-bold text-blue-950 mb-5">Management Center</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <a href="{{ url('/admin/users') }}"
               class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                <h3 class="font-bold text-lg text-blue-950">User Management</h3>
                <p class="text-gray-500 text-sm mt-2">Manage student, club advisors and admin accounts.</p>
            </a>

            <a href="{{ url('/admin/events') }}"
               class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                <h3 class="font-bold text-lg text-blue-950">Events Management</h3>
                <p class="text-gray-500 text-sm mt-2">Review and manage campus events.</p>
            </a>

            <a href="{{ url('/admin/announcements') }}"
               class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                <h3 class="font-bold text-lg text-blue-950">Announcements</h3>
                <p class="text-gray-500 text-sm mt-2">Publish and manage announcements.</p>
            </a>

            <a href="{{ url('/admin/clubs') }}"
               class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                <h3 class="font-bold text-lg text-blue-950">Club Management</h3>
                <p class="text-gray-500 text-sm mt-2">Manage campus organizations.</p>
            </a>

            <a href="{{ url('/admin/rooms') }}"
               class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                <h3 class="font-bold text-lg text-blue-950">Room Management</h3>
                <p class="text-gray-500 text-sm mt-2">Manage classrooms and facilities.</p>
            </a>

            <a href="{{ url('/admin/room-assignments') }}"
               class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                <h3 class="font-bold text-lg text-blue-950">Room Assignments</h3>
                <p class="text-gray-500 text-sm mt-2">View classroom assignments.</p>
            </a>

        </div>
    </div>

    <!-- ADMIN CAMPUS CALENDAR -->
    <div class="mt-10 bg-white rounded-2xl shadow-sm border border-gray-100 p-5 md:p-7">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold text-blue-950">Campus Calendar</h2>
                <p class="text-sm text-gray-500 mt-1">
                    Monitor campus events and Philippine holidays.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" id="adminPrevMonth"
                    class="px-3 py-2 rounded-lg border hover:bg-gray-100 text-gray-700">
                    &larr;
                </button>

                <h3 id="adminCalendarMonth"
                    class="font-bold text-blue-950 min-w-36 text-center"></h3>

                <button type="button" id="adminNextMonth"
                    class="px-3 py-2 rounded-lg border hover:bg-gray-100 text-gray-700">
                    &rarr;
                </button>

                <button type="button" id="adminToday"
                    class="px-3 py-2 rounded-lg bg-blue-950 text-white text-sm hover:bg-blue-900">
                    Today
                </button>
            </div>
        </div>

        <!-- Calendar Legend -->
        <div class="flex flex-wrap gap-4 mb-5 text-sm">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-blue-600"></span>
                <span class="text-gray-600">Campus Events</span>
            </div>

            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-red-500"></span>
                <span class="text-gray-600">Philippine Holidays</span>
            </div>
        </div>

        <!-- Calendar Grid -->
        <div class="grid grid-cols-7 border-t border-l border-gray-200">
            <div class="text-center py-3 font-semibold text-sm text-gray-600 border-r border-b bg-gray-50">Sun</div>
            <div class="text-center py-3 font-semibold text-sm text-gray-600 border-r border-b bg-gray-50">Mon</div>
            <div class="text-center py-3 font-semibold text-sm text-gray-600 border-r border-b bg-gray-50">Tue</div>
            <div class="text-center py-3 font-semibold text-sm text-gray-600 border-r border-b bg-gray-50">Wed</div>
            <div class="text-center py-3 font-semibold text-sm text-gray-600 border-r border-b bg-gray-50">Thu</div>
            <div class="text-center py-3 font-semibold text-sm text-gray-600 border-r border-b bg-gray-50">Fri</div>
            <div class="text-center py-3 font-semibold text-sm text-gray-600 border-r border-b bg-gray-50">Sat</div>
        </div>

        <div id="adminCalendarDays" class="grid grid-cols-7 border-l border-gray-200">
            <div class="col-span-7 p-6 text-center text-gray-400">
                Loading calendar...
            </div>
        </div>

        <!-- Selected Date Details -->
        <div class="mt-7 border-t pt-5">
            <h3 id="adminSelectedDate"
                class="font-bold text-lg text-blue-950 mb-3">
                Select a date
            </h3>

            <div id="adminSelectedDetails" class="space-y-3">
                <p class="text-sm text-gray-500">
                    Select a date on the calendar to view its events and holidays.
                </p>
            </div>
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const monthLabel = document.getElementById('adminCalendarMonth');
    const daysContainer = document.getElementById('adminCalendarDays');
    const selectedDateLabel = document.getElementById('adminSelectedDate');
    const selectedDetails = document.getElementById('adminSelectedDetails');

    let currentDate = new Date();
    currentDate = new Date(
        currentDate.getFullYear(),
        currentDate.getMonth(),
        1
    );

    let selectedDate = new Date();
    let events = [];
    let holidays = [];

    const today = new Date();

    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    async function loadCalendarData() {
        try {
            const token = sessionStorage.getItem('campus_token');

const [eventResponse, holidayResponse] = await Promise.all([
    fetch('/api/events', {
        headers: {
            'Accept': 'application/json',
            'Authorization': `Bearer ${token}`
        }
    }),

    fetch(`/api/holidays?year=${currentDate.getFullYear()}`, {
        headers: {
            'Accept': 'application/json'
        }
    })
]);

            if (eventResponse.ok) {
                const eventData = await eventResponse.json();
                events = Array.isArray(eventData)
                    ? eventData
                    : (eventData.data ?? eventData.events ?? []);
            } else {
                console.error('Could not load campus events.');
            }

            if (holidayResponse.ok) {
                const holidayData = await holidayResponse.json();
                holidays = Array.isArray(holidayData)
                    ? holidayData
                    : (holidayData.data ?? holidayData.holidays ?? []);
            } else {
                console.error('Could not load Philippine holidays.');
            }

        } catch (error) {
            console.error('Calendar loading error:', error);
        }

        renderCalendar();
    }

    function getEventsForDate(dateString) {
        return events.filter(event => {
            if (!event.starts_at) return false;

            return String(event.starts_at).substring(0, 10) === dateString;
        });
    }

    function getHolidaysForDate(dateString) {
        return holidays.filter(holiday => holiday.date === dateString);
    }

    function renderCalendar() {

        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();

        monthLabel.textContent = currentDate.toLocaleDateString('en-US', {
            month: 'long',
            year: 'numeric'
        });

        daysContainer.innerHTML = '';

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        for (let i = 0; i < firstDay; i++) {
            const blank = document.createElement('div');
            blank.className = 'min-h-20 md:min-h-24 border-r border-b border-gray-200 bg-gray-50';
            daysContainer.appendChild(blank);
        }

        for (let day = 1; day <= daysInMonth; day++) {

            const date = new Date(year, month, day);
            const dateString = formatDate(date);

            const dayEvents = getEventsForDate(dateString);
            const dayHolidays = getHolidaysForDate(dateString);

            const isToday = formatDate(today) === dateString;
            const isSelected = formatDate(selectedDate) === dateString;

            const cell = document.createElement('button');
            cell.type = 'button';

            cell.className = `
                min-h-20 md:min-h-24 p-2 border-r border-b border-gray-200
                text-left hover:bg-blue-50 transition
                ${isSelected ? 'bg-blue-50 ring-2 ring-inset ring-blue-600' : 'bg-white'}
            `;

            let markers = '';

            if (dayEvents.length > 0) {
                markers += `
                    <div class="mt-1 text-xs text-blue-700 truncate">
                        <span class="inline-block w-2 h-2 rounded-full bg-blue-600 mr-1"></span>
                        ${dayEvents.length} event(s)
                    </div>
                `;
            }

            if (dayHolidays.length > 0) {
                markers += `
                    <div class="mt-1 text-xs text-red-600 truncate">
                        <span class="inline-block w-2 h-2 rounded-full bg-red-500 mr-1"></span>
                        Holiday
                    </div>
                `;
            }

            cell.innerHTML = `
                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full text-sm font-semibold
                    ${isToday ? 'bg-blue-950 text-white' : 'text-gray-700'}">
                    ${day}
                </span>
                ${markers}
            `;

            cell.addEventListener('click', function () {
                selectedDate = date;
                renderCalendar();
                showSelectedDate(dateString);
            });

            daysContainer.appendChild(cell);
        }

        showSelectedDate(formatDate(selectedDate));
    }

    function showSelectedDate(dateString) {

        const date = new Date(dateString + 'T00:00:00');

        selectedDateLabel.textContent = date.toLocaleDateString('en-US', {
            weekday: 'long',
            month: 'long',
            day: 'numeric',
            year: 'numeric'
        });

        const dayEvents = getEventsForDate(dateString);
        const dayHolidays = getHolidaysForDate(dateString);

        selectedDetails.innerHTML = '';

        dayHolidays.forEach(holiday => {
            const item = document.createElement('div');
            item.className = 'p-4 rounded-lg bg-red-50 border border-red-100';

            item.innerHTML = `
                <p class="font-semibold text-red-700">
                    ${escapeHTML(holiday.name || holiday.title || 'Philippine Holiday')}
                </p>
                <p class="text-sm text-red-600 mt-1">Philippine Holiday</p>
            `;

            selectedDetails.appendChild(item);
        });

        dayEvents.forEach(event => {
            const item = document.createElement('div');
            item.className = 'p-4 rounded-lg bg-blue-50 border border-blue-100';

            item.innerHTML = `
                <p class="font-semibold text-blue-950">
                    ${escapeHTML(event.title || 'Campus Event')}
                </p>
                <p class="text-sm text-gray-600 mt-1">
                    ${escapeHTML(event.venue || 'Venue not specified')}
                </p>
            `;

            selectedDetails.appendChild(item);
        });

        if (dayEvents.length === 0 && dayHolidays.length === 0) {
            selectedDetails.innerHTML = `
                <p class="text-sm text-gray-500">
                    No events or holidays scheduled for this date.
                </p>
            `;
        }
    }

    document.getElementById('adminPrevMonth').addEventListener('click', function () {
        currentDate.setMonth(currentDate.getMonth() - 1);
        loadCalendarData();
    });

    document.getElementById('adminNextMonth').addEventListener('click', function () {
        currentDate.setMonth(currentDate.getMonth() + 1);
        loadCalendarData();
    });

    document.getElementById('adminToday').addEventListener('click', function () {
        currentDate = new Date(today.getFullYear(), today.getMonth(), 1);
        selectedDate = new Date();
        loadCalendarData();
    });

    loadCalendarData();

});
</script>

@endsection
