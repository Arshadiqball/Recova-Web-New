@extends("admin.template.layout")

@section('header')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet" />
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="mb-4">{{ $page_heading }}</h4>
            <div id="calendar"></div>
        </div>
    </div>
@stop

@section('script')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarEl = document.getElementById('calendar');

    const calendar = new FullCalendar.Calendar(calendarEl, {
        timeZone: 'Asia/Dubai', // ✅ match Laravel timezone
        initialView: 'dayGridMonth', // ✅ month by default
        themeSystem: 'bootstrap5',
        height: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
        },
        eventTimeFormat: { hour: 'numeric', minute: '2-digit', hour12: true }, // ✅ show AM/PM

        // Fetch events from backend
        events: "{{ route('admin.calendar.data') }}",

        eventClick: function (info) {
            info.jsEvent.preventDefault();
            if (info.event.url) {
                window.open(info.event.url, "_blank");
            }
        },

        eventDidMount: function (info) {
            const order = info.event.extendedProps;

            const tooltipHtml = `
                <div style="min-width:250px;">
                    <div style="font-size:14px;font-weight:600;margin-bottom:4px;">
                        ${info.event.title}
                    </div>
                    <div style="font-size:13px;color:#555;">
                        <div><strong>Customer:</strong> ${order.customer ?? '-'}</div>
                        <div><strong>Total:</strong> ${order.grand_total ?? '-'} AED</div>
                        <div><strong>Status:</strong>
                            <span class="badge bg-secondary">${order.status_text ?? 'N/A'}</span>
                        </div>
                        <div><strong>Booking:</strong> ${order.booking_date ?? '-'} ${order.time_slot ?? ''}</div>
                        <div><strong>Created:</strong> ${order.created_at ?? '-'}</div>
                    </div>
                </div>
            `;

            new bootstrap.Tooltip(info.el, {
                title: tooltipHtml,
                placement: 'top',
                trigger: 'hover',
                container: 'body',
                html: true,
                customClass: 'order-tooltip'
            });
        }
    });

    calendar.render();
});
</script>

<style>
.tooltip.order-tooltip .tooltip-inner {
    background-color: #fff;
    color: #333;
    text-align: left;
    border: 1px solid #ddd;
    padding: 10px 12px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.15);
    max-width: 260px;
}
.tooltip.order-tooltip .tooltip-arrow {
    display: none;
}
#calendar {
    min-height: 600px;
}
.fc-event {
    font-size: 13px;
    border-radius: 6px;
    padding: 2px 4px;
}
</style>
@stop
