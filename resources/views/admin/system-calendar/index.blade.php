@extends('layouts.admin')

@push('styles')
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/fullcalendar@5.6.0/main.min.css' />
@endpush

@section('content')
<x-ui.card>
    <h2 class="text-xl font-semibold mb-4">
        {{ trans('cruds.systemCalendar.title') }}
    </h2>
    <div id="calendar"></div>
</x-ui.card>
@endsection

@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.6.0/main.min.js'></script>
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                events: @json($events),
                initialView: 'dayGridMonth',
            });
            calendar.render();
        });
    </script>
@endpush
