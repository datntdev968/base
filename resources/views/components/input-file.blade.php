@php
    $uid = Str::uuid();
    $single = !$multiple;
@endphp

<div id="wrapper-{{ $uid }}" data-name="{{ $name }}" data-multiple="{{ $single ? false : true }}"
    data-selected='@json($selected)' data-uid="{{ $uid }}"
    onclick="window.fileManagement.open(event, '{{ $uid }}', {{ (int) $multiple }})">

    <div class="upload-box p-3 bg-light position-relative {{ $single ? 'single' : 'multiple' }}">

        <div id="preview-{{ $uid }}" data-name="{{ $name }}"
            class="upload-preview w-100 h-100 position-relative {{ $single && 'd-flex' }}"></div>

        <div id="placeholder-{{ $uid }}"
            class="text-center position-absolute top-50 start-50 translate-middle">
            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-cloud-upload">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M7 18a4.6 4.4 0 0 1 0 -9a5 4.5 0 0 1 11 2h1a3.5 3.5 0 0 1 0 7h-1" />
                <path d="M9 15l3 -3l3 3" />
                <path d="M12 12l0 9" />
            </svg>
        </div>

    </div>

</div>
