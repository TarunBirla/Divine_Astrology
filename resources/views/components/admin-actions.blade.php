@props([
    'viewUrl' => null,
    'viewTarget' => null,
    'viewOnclick' => null,
    'viewData' => null,
    'viewTitle' => 'View',
    'editUrl' => null,
    'editTitle' => 'Edit',
    'deleteUrl' => null,
    'deleteTitle' => 'Delete',
    'confirmText' => 'Delete this item?',
])

<div class="admin-actions-wrap">
    {{ $slot }}

    @if ($viewData !== null)
        <button type="button"
                data-aqv="{{ base64_encode(json_encode($viewData, JSON_UNESCAPED_UNICODE)) }}"
                onclick="window.openAdminQuickViewFromEl(this)"
                title="{{ $viewTitle }}"
                aria-label="{{ $viewTitle }}"
                class="admin-icon-btn admin-icon-btn-view">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
        </button>
    @elseif ($viewOnclick)
        <button type="button"
                onclick="{!! $viewOnclick !!}"
                title="{{ $viewTitle }}"
                aria-label="{{ $viewTitle }}"
                class="admin-icon-btn admin-icon-btn-view">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
        </button>
    @elseif ($viewUrl)
        <a href="{{ $viewUrl }}"
           @if($viewTarget) target="{{ $viewTarget }}" rel="noopener noreferrer" @endif
           title="{{ $viewTitle }}"
           aria-label="{{ $viewTitle }}"
           class="admin-icon-btn admin-icon-btn-view">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
        </a>
    @endif

    @if ($editUrl)
        <a href="{{ $editUrl }}"
           title="{{ $editTitle }}"
           aria-label="{{ $editTitle }}"
           class="admin-icon-btn admin-icon-btn-edit">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/>
            </svg>
        </a>
    @endif

    @if ($deleteUrl)
        <form method="POST" action="{{ $deleteUrl }}" class="inline-flex" onsubmit="return confirm(@js($confirmText))">
            @csrf
            @method('DELETE')
            <button type="submit"
                    title="{{ $deleteTitle }}"
                    aria-label="{{ $deleteTitle }}"
                    class="admin-icon-btn admin-icon-btn-delete">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 6h18"/>
                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/>
                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                    <line x1="10" x2="10" y1="11" y2="17"/>
                    <line x1="14" x2="14" y1="11" y2="17"/>
                </svg>
            </button>
        </form>
    @endif
</div>
