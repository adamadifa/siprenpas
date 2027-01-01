@props(['id' => '', 'size' => '', 'show' => '', 'title' => '', 'icon' => 'ti ti-file-text'])
@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp
<div class="modal fade" id="{{ $id }}" tabindex="-1" data-bs-focus="false" data-bs-backdrop="static" data-bs-keyboard="false" aria-hidden="true">
    <div class="modal-dialog {{ $size }} modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border border-slate-200/80 shadow-2xl rounded-xl bg-white overflow-hidden">
            <!-- Modal Header (Clean White / No Background Color) -->
            <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between text-slate-900">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-lg text-white flex items-center justify-center text-base shrink-0 font-bold shadow-2xs"
                         style="background-color: {{ $themeColor1 }};">
                        <i class="{{ $icon }}"></i>
                    </div>
                    <h5 class="modal-title text-sm sm:text-base font-bold text-slate-900 tracking-tight truncate mb-0" id="myModalLabel{{ $id }}">{{ $title }}</h5>
                </div>
                <button type="button" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer shrink-0" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x text-lg"></i>
                </button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body p-5 bg-white">
                <div id="{{ $show }}"></div>
            </div>
        </div>
    </div>
</div>
