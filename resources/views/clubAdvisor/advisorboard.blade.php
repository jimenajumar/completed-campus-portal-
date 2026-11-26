
@extends('layouts.advisor')

@section('title', 'Club Advisor Dashboard - ACES')

@section('content')

<div class="min-h-screen bg-gray-50">

    <!-- Welcome Banner -->
    <section class="bg-[#102B59] text-white px-6 py-12">
        <div class="max-w-7xl mx-auto">
            <p class="text-red-200 text-sm font-semibold uppercase tracking-wider">
                ACES Tagum College Inc.
            </p>

            <h1 class="text-3xl md:text-4xl font-bold mt-2">
                Club Advisor Dashboard
            </h1>

            <p class="text-red-100 mt-3">
                Welcome, {{ Auth::user()->name }}!
                Manage your assigned clubs and student activities.
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-6 py-10">

        <!-- OVERVIEW CARDS -->
        <section class="mb-10">
            <h2 class="text-2xl font-bold text-blue-950 mb-6">
                My Club Overview
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-700">
                    <p class="text-gray-500 text-sm">Assigned Clubs</p>
                    <h3 class="text-3xl font-bold text-blue-950 mt-2">
                        {{ $assignedClubs ?? 0 }}
                    </h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-600">
                    <p class="text-gray-500 text-sm">Total Members</p>
                    <h3 class="text-3xl font-bold text-blue-950 mt-2">
                        {{ $totalMembers ?? 0 }}
                    </h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-purple-600">
                    <p class="text-gray-500 text-sm">Announcements</p>
                    <h3 class="text-3xl font-bold text-blue-950 mt-2">
                        {{ $totalAnnouncements ?? 0 }}
                    </h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-amber-500">
                    <p class="text-gray-500 text-sm">Pending Requests</p>
                    <h3 class="text-3xl font-bold text-blue-950 mt-2">
                        {{ $pendingMemberships ?? 0 }}
                    </h3>
                </div>

            </div>

            <div class="mt-6 bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                <p class="text-sm text-gray-500">Pending Room Reservations</p>
                <p class="text-2xl font-bold text-blue-950 mt-1">
                    {{ $pendingReservations ?? 0 }}
                </p>
            </div>
        </section>

        <!-- CLUB MANAGEMENT -->
        <section class="mb-10">
            <h2 class="text-2xl font-bold text-blue-950 mb-6">
                Club Management
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <a href="{{ url('/club-advisor/clubs') }}"
                   class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <h3 class="font-bold text-lg text-blue-950">My Clubs</h3>
                    <p class="text-gray-500 text-sm mt-2">
                        View and manage your assigned clubs.
                    </p>
                </a>

                <a href="{{ url('/club-advisor/memberships') }}"
                   class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <h3 class="font-bold text-lg text-blue-950">Membership Requests</h3>
                    <p class="text-gray-500 text-sm mt-2">
                        Review membership requests for your clubs.
                    </p>
                </a>

                <a href="{{ url('/events') }}"
                   class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <h3 class="font-bold text-lg text-blue-950">Campus Events</h3>
                    <p class="text-gray-500 text-sm mt-2">
                        View approved campus events.
                    </p>
                </a>

                <a href="{{ url('/announcements') }}"
                   class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <h3 class="font-bold text-lg text-blue-950">Announcements</h3>
                    <p class="text-gray-500 text-sm mt-2">
                        Read published campus announcements.
                    </p>
                </a>

                <a href="{{ url('/room-assignments') }}"
                   class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <h3 class="font-bold text-lg text-blue-950">Room Assignments</h3>
                    <p class="text-gray-500 text-sm mt-2">
                        View your campus room assignments.
                    </p>
                </a>

                <a href="{{ url('/club-advisor/profile') }}"
                   class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
                    <h3 class="font-bold text-lg text-blue-950">My Profile</h3>
                    <p class="text-gray-500 text-sm mt-2">
                        View your account information.
                    </p>
                </a>

            </div>
        </section>

        <!-- CAMPUS CALENDAR -->
        <section class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-blue-950">
                        Campus Calendar
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Keep track of campus events and Philippine holidays.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <button id="previousMonth"
                        class="px-3 py-2 rounded-lg bg-gray-100 hover:bg-gray-200"
                        type="button">
                        &lt;
                    </button>

                    <h3 id="calendarMonth"
                        class="font-bold text-blue-950 min-w-36 text-center">
                    </h3>

                    <button id="nextMonth"
                        class="px-3 py-2 rounded-lg bg-gray-100 hover:bg-gray-200"
                        type="button">
                        &gt;
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-7 gap-2 text-center text-sm font-semibold text-gray-500 mb-2">
                <div>Sun</div><div>Mon</div><div>Tue</div>
                <div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
            </div>

            <div id="calendarDays" class="grid grid-cols-7 gap-2"></div>

            <div class="flex flex-wrap gap-4 mt-6 text-sm text-gray-600">
                <span class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-blue-600"></span>
                    Campus Event
                </span>
                <span class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-red-500"></span>
                    Philippine Holiday
                </span>
            </div>

            <div id="calendarDetails" class="mt-6 border-t pt-4">
                <p class="text-gray-500 text-sm">
                    Select a date to view its events and holidays.
                </p>
            </div>
        </section>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarDays = document.getElementById('calendarDays');
    const calendarMonth = document.getElementById('calendarMonth');
    const calendarDetails = document.getElementById('calendarDetails');

    let currentDate = new Date();
    let events = [];
    let holidays = [];

    function dateKey(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    function getEventDate(event) {
        return event.starts_at ? String(event.starts_at).substring(0, 10) : null;
    }

    function getHolidayDate(holiday) {
        return holiday.date ? String(holiday.date).substring(0, 10) : null;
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
                const result = await eventResponse.json();
                events = Array.isArray(result) ? result : (result.data || []);
            }

            if (holidayResponse.ok) {
                const result = await holidayResponse.json();
                holidays = Array.isArray(result) ? result : (result.data || []);
            }
        } catch (error) {
            console.error('Calendar loading error:', error);
        }

        renderCalendar();
    }

    function showDateDetails(selectedDate) {
        const selectedKey = dateKey(selectedDate);

        const dayEvents = events.filter(event =>
            getEventDate(event) === selectedKey
        );

        const dayHolidays = holidays.filter(holiday =>
            getHolidayDate(holiday) === selectedKey
        );

        let html = `<h3 class="font-bold text-blue-950 mb-3">
            ${selectedDate.toLocaleDateString('en-PH', {
                month: 'long',
                day: 'numeric',
                year: 'numeric'
            })}
        </h3>`;

        if (!dayEvents.length && !dayHolidays.length) {
            html += '<p class="text-sm text-gray-500">No events or holidays scheduled for this date.</p>';
        }

        dayEvents.forEach(event => {
            html += `
                <div class="border-l-4 border-blue-600 bg-blue-50 p-3 rounded mb-2">
                    <p class="font-semibold text-blue-950">${event.title || 'Campus Event'}</p>
                    <p class="text-sm text-gray-600">${event.venue || ''}</p>
                </div>`;
        });

        dayHolidays.forEach(holiday => {
            html += `
                <div class="border-l-4 border-red-500 bg-red-50 p-3 rounded mb-2">
                    <p class="font-semibold text-red-800">${holiday.name || holiday.title || 'Philippine Holiday'}</p>
                    <p class="text-sm text-gray-600">${holiday.type || ''}</p>
                </div>`;
        });

        calendarDetails.innerHTML = html;
    }

    function renderCalendar() {
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();

        calendarMonth.textContent = currentDate.toLocaleDateString('en-PH', {
            month: 'long',
            year: 'numeric'
        });

        calendarDays.innerHTML = '';

        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        for (let i = 0; i < firstDay; i++) {
            calendarDays.innerHTML += '<div></div>';
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const date = new Date(year, month, day);
            const key = dateKey(date);

            const hasEvent = events.some(event => getEventDate(event) === key);
            const hasHoliday = holidays.some(holiday => getHolidayDate(holiday) === key);
            const isToday = key === dateKey(new Date());

            let classes = 'min-h-16 p-2 rounded-lg border text-sm hover:bg-gray-100 transition ';
            classes += isToday ? 'border-blue-600 bg-blue-50 ' : 'border-gray-100 ';
            if (hasHoliday) classes += 'bg-red-50 ';
            else if (hasEvent) classes += 'bg-blue-50 ';

            const button = document.createElement('button');
            button.type = 'button';
            button.className = classes;
            button.innerHTML = `
                <span class="font-semibold text-gray-800">${day}</span>
                <span class="flex gap-1 mt-2">
                    ${hasEvent ? '<span class="w-2 h-2 rounded-full bg-blue-600"></span>' : ''}
                    ${hasHoliday ? '<span class="w-2 h-2 rounded-full bg-red-500"></span>' : ''}
                </span>
            `;

            button.addEventListener('click', () => showDateDetails(date));
            calendarDays.appendChild(button);
        }
    }

    document.getElementById('previousMonth').addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        loadCalendarData();
    });

    document.getElementById('nextMonth').addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        loadCalendarData();
    });

    loadCalendarData();
});
</script>

@endsection
