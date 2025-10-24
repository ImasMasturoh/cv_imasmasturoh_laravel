
<div class="timeline-item relative pl-8 pb-8">
    
    <div class="absolute left-0 top-1">
        <div class="w-4 h-4 bg-cv-blue rounded-full border-2 border-white ring-2 ring-cv-blue"></div>
    </div>
    
    <div class="absolute left-[7px] top-5 bottom-0 w-0.5 bg-gray-200 group-last:hidden"></div>

    <div class="timeline-header flex flex-col sm:flex-row sm:justify-between sm:items-center mb-1">
        <h4 class="timeline-title text-lg font-bold text-gray-900">{{ $title }}</h4>
        <span class="timeline-date text-sm font-bold text-gray-600 sm:pl-4 flex-shrink-0">{{ $date }}</span>
    </div>
    
    <h5 class="timeline-subtitle text-base font-bold text-gray-700">{{ $subtitle }}</h5>
    
    @if (!$slot->isEmpty())
        <div class="timeline-description mt-2 text-sm text-gray-600 leading-relaxed">
            {{ $slot }}
        </div>
    @endif
</div>