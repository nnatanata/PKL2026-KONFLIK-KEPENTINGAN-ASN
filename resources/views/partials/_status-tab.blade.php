<div id="status-tab" class="tab-pane">
    @include('partials._status-timeline', ['laporan' => $laporan, 'timeline' => $timeline ?? []])
</div>