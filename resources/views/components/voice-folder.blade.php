@props(['type', 'userId', 'categoryId', 'count', 'voices', 'progress', 'badgeClass', 'label'])

<div class="folder-wrapper">
    <div class="rounded-1 button-bg-{{ $type }}"
        data-user-id="{{ $userId }}"
        data-category-id="{{ $categoryId }}"
        data-folder-type="{{ $type }}">
        <div class="folder-{{ $type }}"></div>
        <div class="triangle-left-angled-{{ $type }}"></div>
        <div class="triangle-right-angled-{{ $type }}"></div>
        <div class="retangle-{{ $type }}">{{ $label }}</div>

        <div class="table-data-{{ $type }}">
            <x-voice-folder-table
                :voices="$voices"
                :progressType="$progress"
                :userid="$userId"
                :badgeClass="$badgeClass"
                :progressLabel="$label"
                :categoryid="$categoryId" />
        </div>
    </div>

    <div class="counter-badge">
        <span class="px-2 rounded-1" style="border: 0.5px solid black;">
            {{ $count }}
        </span>
    </div>
</div>
