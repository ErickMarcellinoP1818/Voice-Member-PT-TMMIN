@props(['voices', 'progressType', 'userid', 'badgeClass', 'progressLabel', 'categoryid'])

@php
// Handle multiple progress types for issue (1 and 2)
if (is_string($progressType) && str_contains($progressType, '||')) {
    // Parse the "1 || 2" format
    $progressValues = array_map('trim', explode('||', $progressType));
    $query = $voices->where('id_category', $categoryid)->where('id_user', $userid)
                   ->whereIn('progress', $progressValues);
} else {
    // Single progress type
    $query = $voices->where('progress', $progressType)->where('id_category', $categoryid)->where('id_user', $userid);
}

$voice = $query->first();
@endphp

@if($voice)
<table style="width: 100%; border-collapse: collapse; font-size: 5px; margin-inline: auto;">
    <thead>
        <tr>
            <th style="border: 1px solid black; text-align: left;">No.</th>
            <th style="border: 1px solid black; text-align: left;">Issue</th>
            <th style="border: 1px solid black; text-align: left;">Idea</th>
            <th style="border: 1px solid black; text-align: left;">Sch</th>
            <th style="border: 1px solid black; text-align: left;">PIC</th>
            <th style="border: 1px solid black; text-align: left;">Progress</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="border: 1px solid black;">1</td>
            <td style="border: 1px solid black;">{{ $voice->issue }}</td>
            <td style="border: 1px solid black;">{{ $voice->idea }}</td>
            <td style="border: 1px solid black;">{{ $voice->schedule }}</td>
            <td style="border: 1px solid black;">{{ $voice->pic }}</td>
            <td style="border: 1px solid black;">
                <span class="badge bg-{{ $badgeClass }}">{{ $progressLabel }}</span>
            </td>
        </tr>
    </tbody>
</table>
@endif
