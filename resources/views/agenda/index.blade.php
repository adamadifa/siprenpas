@extends('layouts.app')
@section('titlepage', 'Agenda Pesantren')

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp

@section('content')
<div class="space-y-4" style="--agenda-theme: {{ $themeColor1 }}; --agenda-theme-soft: {{ $themeColor1 }}14;">

    {{-- 1. PAGE HEADER & BREADCRUMB --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <i class="ti ti-calendar-event text-xl" style="color: {{ $themeColor1 }};"></i>
                Agenda Pesantren
            </h1>
            <p class="text-[11px] text-slate-500 mt-0.5">
                Manajemen perencanaan agenda, jadwal kegiatan, dan kalender kegiatan terpadu pesantren
            </p>
        </div>

        <div class="flex flex-col sm:items-end gap-2">
            <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
                <a href="{{ route('dashboard.index') }}" class="hover:text-slate-800 transition-colors inline-flex items-center gap-1">
                    <i class="ti ti-smart-home text-xs"></i> Dashboard
                </a>
                <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
                <span>Kegiatan &amp; Pesantren</span>
                <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
                <span class="font-bold text-slate-800">Agenda Pesantren</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2">
                @can('agenda.create')
                    <button type="button"
                            id="btncreateAgenda"
                            class="inline-flex items-center gap-1.5 h-[36px] px-4 text-white font-bold rounded-lg text-xs shadow-xs hover:opacity-90 transition cursor-pointer"
                            style="background-color: {{ $themeColor1 }};">
                        <i class="ti ti-plus text-sm"></i>
                        <span>Tambah Agenda</span>
                    </button>
                @endcan

                @if(auth()->check() && auth()->user()->hasRole('super admin'))
                    <form method="POST" action="{{ route('agenda.reset') }}" class="inline-block m-0" id="formResetAgenda">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 h-[36px] px-3.5 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white font-bold rounded-lg text-xs border border-rose-200 transition cursor-pointer btn-reset-confirm"
                                title="Reset semua data agenda pesantren">
                            <i class="ti ti-rotate text-sm"></i>
                            <span>Reset</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- 2. CALENDAR CARD CONTAINER --}}
    <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
        <div class="h-1 w-full" style="background-color: {{ $themeColor1 }};"></div>
        <div class="px-4 py-2 bg-slate-50/70 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
            <span class="inline-flex items-center gap-1.5">
                <i class="ti ti-bulb text-xs" style="color: {{ $themeColor1 }};"></i>
                <span>Klik tanggal untuk tambah, klik event untuk edit, atau seret untuk ubah jadwal.</span>
            </span>
            <span class="inline-flex items-center gap-1.5 font-semibold text-slate-600">
                <span class="w-2 h-2 rounded-full" style="background-color: {{ $themeColor1 }};"></span>
                <span>Agenda Terjadwal</span>
            </span>
        </div>
        <div class="p-3 sm:p-4">
            <div id="calendar" class="fc-modern-theme"></div>
        </div>
    </div>

</div>

<x-modal-form id="mdlAgenda" size="max-w-lg" show="loadAgenda" title="" />

@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" />
    <style>
        .fc-modern-theme {
            font-family: inherit;
        }
        .fc-theme-standard .fc-scrollgrid {
            border: 1px solid #e2e8f0 !important;
            border-radius: 0.625rem !important;
            overflow: hidden !important;
        }
        .fc-theme-standard th {
            background-color: #f8fafc !important;
            border-color: #e2e8f0 !important;
            padding: 6px 0 !important;
            font-size: 0.65rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            color: #64748b !important;
        }
        .fc-theme-standard td {
            border-color: #f1f5f9 !important;
        }
        .fc .fc-daygrid-day-frame {
            min-height: 76px !important;
        }
        .fc-day-today {
            background-color: #f8fafc !important;
        }
        .fc-daygrid-day-number {
            font-size: 0.7rem !important;
            font-weight: 700 !important;
            color: #475569 !important;
            padding: 4px 6px !important;
            font-variant-numeric: tabular-nums !important;
        }
        .fc-day-today .fc-daygrid-day-number {
            background-color: var(--agenda-theme, #0a5c41) !important;
            color: #ffffff !important;
            border-radius: 9999px !important;
            width: 22px !important;
            height: 22px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 3px !important;
            padding: 0 !important;
        }
        .fc .fc-button {
            border-radius: 0.5rem !important;
            font-size: 0.72rem !important;
            font-weight: 600 !important;
            padding: 0.32rem 0.65rem !important;
            transition: all 0.15s ease-in-out !important;
            text-transform: capitalize !important;
            box-shadow: none !important;
        }
        .fc .fc-button-primary {
            background-color: #ffffff !important;
            border-color: #e2e8f0 !important;
            color: #334155 !important;
        }
        .fc .fc-button-primary:hover {
            background-color: #f8fafc !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
        }
        .fc .fc-button-primary:focus {
            box-shadow: 0 0 0 2px rgba(15, 23, 42, 0.08) !important;
        }
        .fc .fc-button-primary:disabled {
            background-color: #f8fafc !important;
            border-color: #e2e8f0 !important;
            color: #94a3b8 !important;
            opacity: 0.7 !important;
        }
        .fc .fc-button-active,
        .fc .fc-button-primary:not(:disabled):active,
        .fc .fc-today-button:not(:disabled) {
            background-color: var(--agenda-theme, #0a5c41) !important;
            border-color: var(--agenda-theme, #0a5c41) !important;
            color: #ffffff !important;
        }
        .fc .fc-today-button:not(:disabled):hover {
            opacity: 0.9 !important;
        }
        .fc-toolbar-title {
            font-size: 0.95rem !important;
            font-weight: 800 !important;
            color: #1e293b !important;
            letter-spacing: -0.02em !important;
        }
        .fc-header-toolbar {
            margin-bottom: 0.75rem !important;
            flex-wrap: wrap !important;
            gap: 0.5rem !important;
        }
        .fc-event {
            cursor: pointer !important;
            padding: 2px 6px !important;
            border-radius: 5px !important;
            background-color: var(--agenda-theme-soft, #ecfdf5) !important;
            border: 1px solid transparent !important;
            border-left: 3px solid var(--agenda-theme, #0a5c41) !important;
            color: var(--agenda-theme, #0a5c41) !important;
            box-shadow: none !important;
            margin: 1px 2px !important;
            transition: transform 0.1s ease, opacity 0.1s ease !important;
        }
        .fc-event:hover {
            transform: translateY(-1px) !important;
            opacity: 0.9 !important;
        }
        .fc-daygrid-event {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 4px !important;
        }
        .fc-daygrid-event-dot {
            display: none !important;
        }
        .fc-event-main {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 4px !important;
            width: 100% !important;
            overflow: hidden !important;
        }
        .fc-event-time {
            font-size: 0.65rem !important;
            font-weight: 700 !important;
            color: var(--agenda-theme, #0a5c41) !important;
            opacity: 0.8 !important;
            white-space: nowrap !important;
            font-variant-numeric: tabular-nums !important;
            flex-shrink: 0 !important;
        }
        .fc-event-title {
            font-size: 0.7rem !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            line-height: 1.25 !important;
            color: #1e293b !important;
        }
    </style>
@endpush

@push('myscript')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script>
    $(function() {
        const themeColor1 = @json($themeColor1);
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 'auto',
            dayMaxEvents: 3,
            editable: {{ auth()->user()->can('agenda.edit') ? 'true' : 'false' }},
            droppable: {{ auth()->user()->can('agenda.edit') ? 'true' : 'false' }},
            selectable: {{ auth()->user()->can('agenda.create') ? 'true' : 'false' }},
            selectMirror: {{ auth()->user()->can('agenda.create') ? 'true' : 'false' }},
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: "{{ route('agenda.getevents') }}",
            displayEventEnd: true,
            eventTimeFormat: {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            },

            eventDrop: function(info) {
                updateEventDate(info.event);
            },

            eventResize: function(info) {
                updateEventDate(info.event);
            },

            select: function(info) {
                @can('agenda.create')
                var start = new Date(info.startStr);
                var end = new Date(info.endStr);
                end.setDate(end.getDate() - 1);

                var tzoffset = start.getTimezoneOffset() * 60000;
                var startDateStr = (new Date(start.getTime() - tzoffset)).toISOString().slice(0, 10);
                var endDateStr = (new Date(end.getTime() - tzoffset)).toISOString().slice(0, 10);

                $('#mdlAgenda').modal("show");
                $("#mdlAgenda").find(".modal-title").text("Tambah Agenda");
                $("#loadAgenda").load('/agenda/create', function() {
                    $('#tanggal').val(startDateStr);
                    $('#tanggal_selesai').val(endDateStr);
                });
                calendar.unselect();
                @endcan
            },

            eventClick: function(info) {
                @can('agenda.edit')
                var id = info.event.extendedProps.encrypted_id;
                $('#mdlAgenda').modal("show");
                $("#mdlAgenda").find(".modal-title").text("Edit Agenda");
                $("#loadAgenda").load('/agenda/' + id + '/edit');
                @else
                var title = info.event.title;
                var start = info.event.start;
                var end = info.event.end;
                var desc = info.event.extendedProps.description || '-';
                var loc = info.event.extendedProps.location || '-';

                var formattedDate = start.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
                var formattedTime = info.event.allDay ? 'Seharian Penuh' : start.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                if (end && !info.event.allDay) {
                    var adjustEnd = new Date(end.getTime());
                    formattedTime += ' - ' + adjustEnd.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
                }

                Swal.fire({
                    title: '<strong style="color:' + themeColor1 + '">' + title + '</strong>',
                    html:
                        '<div style="text-align: left; font-size: 0.85rem; line-height: 1.65;">' +
                        '<strong><i class="ti ti-calendar me-1"></i> Tanggal:</strong> ' + formattedDate + '<br>' +
                        '<strong><i class="ti ti-clock me-1"></i> Waktu:</strong> ' + formattedTime + '<br>' +
                        '<strong><i class="ti ti-map-pin me-1"></i> Tempat:</strong> ' + loc + '<br>' +
                        '<strong><i class="ti ti-info-circle me-1"></i> Keterangan:</strong><br>' + desc +
                        '</div>',
                    showCloseButton: true,
                    confirmButtonText: 'Tutup',
                    confirmButtonColor: themeColor1
                });
                @endcan
            }
        });

        calendar.render();

        function updateEventDate(event) {
            var id = event.id;
            var start = event.start;
            var end = event.end;

            var tzoffset = start.getTimezoneOffset() * 60000;
            var localISOTime = (new Date(start.getTime() - tzoffset)).toISOString().slice(0, 10);
            var tanggal = localISOTime;

            var end_date = end ? new Date(end.getTime()) : new Date(start.getTime());
            if (event.allDay && end) {
                end_date.setDate(end_date.getDate() - 1);
            }
            var localISOEndTime = (new Date(end_date.getTime() - tzoffset)).toISOString().slice(0, 10);
            var tanggal_selesai = localISOEndTime;

            var jam_mulai = event.allDay ? null : start.toTimeString().split(' ')[0];
            var jam_selesai = null;
            if (end && !event.allDay) {
                jam_selesai = end.toTimeString().split(' ')[0];
            }

            $.ajax({
                url: "{{ route('agenda.update-date') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    tanggal: tanggal,
                    tanggal_selesai: tanggal_selesai,
                    jam_mulai: jam_mulai,
                    jam_selesai: jam_selesai
                },
                success: function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Jadwal agenda berhasil diperbarui!',
                        timer: 1500,
                        showConfirmButton: false
                    });
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Gagal memperbarui jadwal agenda.'
                    });
                    calendar.refetchEvents();
                }
            });
        }

        $("#btncreateAgenda").click(function(e) {
            e.preventDefault();
            $('#mdlAgenda').modal("show");
            $("#mdlAgenda").find(".modal-title").text("Tambah Agenda");
            $("#loadAgenda").load('/agenda/create');
        });

        $(document).on('click', '.btn-reset-confirm', function(event) {
            var form = $(this).closest("form");
            event.preventDefault();
            Swal.fire({
                title: 'Reset Semua Agenda?',
                text: "Semua data agenda akan dihapus secara permanen!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#e11d48",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Reset Semua!",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
