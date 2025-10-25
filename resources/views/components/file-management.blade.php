<!-- Overlay -->
<div class="file-management-overlay" onclick="window.fileManagement.close()">
</div>

<!-- Popup -->
<div class="file-management-popup shadow-lg rounded bg-white border d-flex flex-column">
    <!-- loading overlay -->
    <div class="file-loading-overlay">
        <div class="loading-dots">
            <span></span><span></span><span></span><span></span>
            <span></span><span></span><span></span><span></span>
        </div>
    </div>

    <!-- Header -->
    <div class="border-bottom p-3 d-flex justify-content-between align-items-center bg-light">
        <h5 class="mb-0">Media gallery</h5>
        <button type="button" class="btn btn-sm btn-outline-danger" onclick="window.fileManagement.close()">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-x">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M18 6l-12 12" />
                <path d="M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Toolbar -->
    <div class="px-3 py-2 border-bottom d-flex flex-wrap justify-content-between gap-2 align-items-center">
        <div class="d-flex flex-wrap gap-2">
            <div class="btn-group">
                <button type="button" id="uploadDropdownButton"
                    class="btn btn-primary dropdown-toggle d-flex align-items-center justify-content-center"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-cloud-up me-2">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path
                            d="M12 18.004h-5.343c-2.572 -.004 -4.657 -2.011 -4.657 -4.487c0 -2.475 2.085 -4.482 4.657 -4.482c.393 -1.762 1.794 -3.2 3.675 -3.773c1.88 -.572 3.956 -.193 5.444 1c1.488 1.19 2.162 3.007 1.77 4.769h.99c1.38 0 2.57 .811 3.128 1.986" />
                        <path d="M19 22v-6" />
                        <path d="M22 19l-3 -3l-3 3" />
                    </svg>
                    <span class="fw-semibold">Upload</span>
                </button>

                <ul class="dropdown-menu">
                    <li>
                        <button class="dropdown-item d-flex align-items-center" type="button" id="uploadLocalBtn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-cloud-up opacity-50 me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path
                                    d="M12 18.004h-5.343c-2.572 -.004 -4.657 -2.011 -4.657 -4.487c0 -2.475 2.085 -4.482 4.657 -4.482c.393 -1.762 1.794 -3.2 3.675 -3.773c1.88 -.572 3.956 -.193 5.444 1c1.488 1.19 2.162 3.007 1.77 4.769h.99c1.38 0 2.57 .811 3.128 1.986" />
                                <path d="M19 22v-6" />
                                <path d="M22 19l-3 -3l-3 3" />
                            </svg>
                            Upload from local
                        </button>
                    </li>
                    <li>
                        <button class="dropdown-item d-flex align-items-center" type="button" data-bs-toggle="modal"
                            data-bs-target="#uploadUrlModal">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-link opacity-50 me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M9 15l6 -6" />
                                <path d="M11 6l.463 -.536a5 5 0 0 1 7.071 7.072l-.534 .464" />
                                <path
                                    d="M13 18l-.397 .534a5.068 5.068 0 0 1 -7.127 0a4.972 4.972 0 0 1 0 -7.071l.524 -.463" />
                            </svg>
                            Upload from URL
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Hidden file input -->
            <input type="file" id="fileInput" accept="image/*" class="d-none" multiple>

            <button id="createFolderButton" class="btn btn-primary d-flex align-items-center justify-content-center"
                data-bs-toggle="modal" data-bs-target="#folderModal">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-folder-plus">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M12 19h-7a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2h4l3 3h7a2 2 0 0 1 2 2v3.5" />
                    <path d="M16 19h6" />
                    <path d="M19 16v6" />
                </svg>
            </button>

            <button class="btn btn-primary d-flex align-items-center justify-content-center" id="btn-refresh">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-refresh">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                    <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                </svg>
            </button>

            <div class="dropdown">
                <button class="btn btn-primary d-flex align-items-center gap-1 dropdown-toggle" type="button"
                    id="mediaDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M4 7l16 0" />
                        <path d="M10 11l0 6" />
                        <path d="M14 11l0 6" />
                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                    </svg>
                    Trash
                </button>
                <ul id="mediaDropdownMenu" class="dropdown-menu" aria-labelledby="mediaDropdown">
                    <li>
                        <a class="dropdown-item d-flex align-items-center active" data-value="all" href="#">
                            <svg class="icon dropdown-item-icon svg-icon-ti-ti-world opacity-50 me-2"
                                xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path>
                                <path d="M3.6 9h16.8"></path>
                                <path d="M3.6 15h16.8"></path>
                                <path d="M11.5 3a17 17 0 0 0 0 18"></path>
                                <path d="M12.5 3a17 17 0 0 1 0 18"></path>
                            </svg>
                            All Media
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center" data-value="trash" href="#">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-trash opacity-50 me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M4 7l16 0" />
                                <path d="M10 11l0 6" />
                                <path d="M14 11l0 6" />
                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                            </svg>
                            Trash
                        </a>
                    </li>
                </ul>
            </div>

            <button class="btn btn-danger d-flex align-items-center justify-content-center" id="btn-empty-trash">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-trash-x me-2">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M4 7h16" />
                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                    <path d="M10 12l4 4m0 -4l-4 4" />
                </svg>
                Empty trash
            </button>

        </div>

        <div class="position-relative" style="width: 290px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-search position-absolute"
                style="top: 50%; left: 5%; transform: translateY(-50%);">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                <path d="M21 21l-6 -6" />
            </svg>
            <input type="search" id="file-search" class="form-control" style="padding-left: 45px"
                placeholder="Search in current folder">
        </div>
    </div>

    <div class="d-flex align-items-center border-bottom px-3 py-2">
        <nav aria-label="breadcrumb" class=" w-100">
            <ol class="breadcrumb text-muted fs-6 mb-0">

            </ol>
        </nav>

        <div class="controls d-flex gap-2 align-items-center">
            <!-- Sort -->
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2"
                    type="button" id="sortDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-sort-a-z">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M16 8h4l-4 8h4" />
                        <path d="M4 16v-6a2 2 0 1 1 4 0v6" />
                        <path d="M4 13h4" />
                        <path d="M11 12h2" />
                    </svg>
                    <small class="fw-semibold">Sort</small>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" id="sortDropdownMenu" aria-labelledby="sortDropdown">
                    <li>
                        <a class="dropdown-item" href="#" data-id="name_asc">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-sort-ascending-letters opacity-50 me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M15 10v-5c0 -1.38 .62 -2 2 -2s2 .62 2 2v5m0 -3h-4" />
                                <path d="M19 21h-4l4 -7h-4" />
                                <path d="M4 15l3 3l3 -3" />
                                <path d="M7 6v12" />
                            </svg>
                            File name - ASC
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" data-id="name_desc">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-sort-descending-letters opacity-50 me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M15 21v-5c0 -1.38 .62 -2 2 -2s2 .62 2 2v5m0 -3h-4" />
                                <path d="M19 10h-4l4 -7h-4" />
                                <path d="M4 15l3 3l3 -3" />
                                <path d="M7 6v12" />
                            </svg>
                            File name - DESC
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" data-id="created_at_asc">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-sort-ascending-numbers opacity-50 me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M4 15l3 3l3 -3" />
                                <path d="M7 6v12" />
                                <path d="M17 3a2 2 0 0 1 2 2v3a2 2 0 1 1 -4 0v-3a2 2 0 0 1 2 -2z" />
                                <path d="M17 16m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                <path d="M19 16v3a2 2 0 0 1 -2 2h-1.5" />
                            </svg>
                            Uploaded date - ASC
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item active" href="#" data-id="created_at_desc">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-sort-descending-numbers opacity-50 me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M4 15l3 3l3 -3" />
                                <path d="M7 6v12" />
                                <path d="M17 14a2 2 0 0 1 2 2v3a2 2 0 1 1 -4 0v-3a2 2 0 0 1 2 -2z" />
                                <path d="M17 5m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                <path d="M19 5v3a2 2 0 0 1 -2 2h-1.5" />
                            </svg>
                            Uploaded date - DESC
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" data-id="size_asc">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-sort-ascending-2 opacity-50 me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M14 9l3 -3l3 3" />
                                <path
                                    d="M5 5m0 .5a.5 .5 0 0 1 .5 -.5h4a.5 .5 0 0 1 .5 .5v4a.5 .5 0 0 1 -.5 .5h-4a.5 .5 0 0 1 -.5 -.5z" />
                                <path
                                    d="M5 14m0 .5a.5 .5 0 0 1 .5 -.5h4a.5 .5 0 0 1 .5 .5v4a.5 .5 0 0 1 -.5 .5h-4a.5 .5 0 0 1 -.5 -.5z" />
                                <path d="M17 6v12" />
                            </svg>
                            Size - ASC
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" data-id="size_desc">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-sort-descending-2 opacity-50 me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path
                                    d="M5 5m0 .5a.5 .5 0 0 1 .5 -.5h4a.5 .5 0 0 1 .5 .5v4a.5 .5 0 0 1 -.5 .5h-4a.5 .5 0 0 1 -.5 -.5z" />
                                <path
                                    d="M5 14m0 .5a.5 .5 0 0 1 .5 -.5h4a.5 .5 0 0 1 .5 .5v4a.5 .5 0 0 1 -.5 .5h-4a.5 .5 0 0 1 -.5 -.5z" />
                                <path d="M14 15l3 3l3 -3" />
                                <path d="M17 18v-12" />
                            </svg>
                            Size - DESC
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Actions dropdown -->
            <div class="btn-group">
                <button id="actionsDropdownButton" type="button" disabled
                    class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-hand-finger">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M8 13v-8.5a1.5 1.5 0 0 1 3 0v7.5" />
                        <path d="M11 11.5v-2a1.5 1.5 0 1 1 3 0v2.5" />
                        <path d="M14 10.5a1.5 1.5 0 0 1 3 0v1.5" />
                        <path
                            d="M17 11.5a1.5 1.5 0 0 1 3 0v4.5a6 6 0 0 1 -6 6h-2h.208a6 6 0 0 1 -5.012 -2.7a69.74 69.74 0 0 1 -.196 -.3c-.312 -.479 -1.407 -2.388 -3.286 -5.728a1.5 1.5 0 0 1 .536 -2.022a1.867 1.867 0 0 1 2.28 .28l1.47 1.47" />
                    </svg>
                    <small class="fw-semibold">Actions</small>
                </button>

                <ul class="dropdown-menu dropdown-menu-end" id="actionsDropdownMenu">
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="#" data-action="preview">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-eye opacity-50 me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                <path
                                    d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                            </svg>
                            Preview
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="#" data-action="rename">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-edit opacity-50 me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                <path d="M16 5l3 3" />
                            </svg>
                            Rename
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="#" data-action="donwload">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-download opacity-50 me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                <path d="M7 11l5 5l5 -5" />
                                <path d="M12 4l0 12" />
                            </svg>
                            Donwload
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="#" data-action="alt-text">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-photo-edit opacity-50 me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M15 8h.01" />
                                <path d="M11 20h-4a3 3 0 0 1 -3 -3v-10a3 3 0 0 1 3 -3h10a3 3 0 0 1 3 3v4" />
                                <path d="M4 15l4 -4c.928 -.893 2.072 -.893 3 0l3 3" />
                                <path d="M14 14l1 -1c.31 -.298 .644 -.497 .987 -.596" />
                                <path d="M18.42 15.61a2.1 2.1 0 0 1 2.97 2.97l-3.39 3.42h-3v-3l3.42 -3.39z" />
                            </svg>
                            ALT text
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="#"
                            data-action="move-to-trash">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-trash opacity-50 me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M4 7l16 0" />
                                <path d="M10 11l0 6" />
                                <path d="M14 11l0 6" />
                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                            </svg>
                            Move to trash
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="#"
                            data-action="delete-permanently">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon opacity-50 me-2" width="22"
                                height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path
                                    d="M19 20h-10.5l-4.21 -4.3a1 1 0 0 1 0 -1.41l10 -10a1 1 0 0 1 1.41 0l5 5a1 1 0 0 1 0 1.41l-9.2 9.3">
                                </path>
                                <path d="M18 13.3l-6.3 -6.3"></path>
                            </svg>
                            Delete permanently
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="#" data-action="restore">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon opacity-50 me-2" width="22"
                                height="22" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                <path d="M9 11l-4 4l4 4m-4 -4h11a4 4 0 0 0 0 -8h-1"></path>
                            </svg>
                            Restore
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Toggle info panel -->
            <button id="toggle-info-panel" class="btn btn-outline-secondary d-flex align-items-center"
                title="Hide/Show info panel">
                <svg id="toggle-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-bar-right ">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M20 12l-10 0" />
                    <path d="M20 12l-4 4" />
                    <path d="M20 12l-4 -4" />
                    <path d="M4 4l0 16" />
                </svg>
            </button>
        </div>

    </div>

    <!-- Content -->
    <div class="d-flex flex-grow-1" style="min-height:0;">
        <!-- Left: gallery -->
        <div id="gallery-panel" class="flex-grow-1 border-end position-relative" style="transition: all 0.3s;">

            <div id="show-result" class="grid-container p-3 overflow-y-auto overflow-x-hidden">

            </div>

            <div class="no-files-placeholder text-center">
                <div class="icon-wrap mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-25 h-auto opacity-50" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M13.5 19h-8.5a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2h4l3 3h7a2 2 0 0 1 2 2v4" />
                        <path d="M22 22l-5 -5" />
                        <path d="M17 22l5 -5" />
                    </svg>
                </div>
                <div class="fw-semibold text-muted mb-1">Thư mục trống</div>
                <div class="small text-secondary">Hãy tải tệp lên hoặc tạo thư mục mới</div>
            </div>

        </div>

        <!-- Right: preview -->
        <div id="info-panel" class="overflow-y-auto overflow-x-hidden"
            style="flex: 0 0 18%; max-width: 18%; transition: all 0.3s;">
            <div class="bg-light p-3 d-flex align-items-center justify-content-center border-bottom" id="preview-file"
                style="aspect-ratio: 1/1;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-folder w-50 h-auto d-block">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2" />
                </svg>
            </div>

            <div class="p-3 small" id="show-info">

            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="p-3 border-top bg-light text-end">
        <button type="button" class="btn btn-primary" onclick="window.fileManagement.insert()">
            Insert
        </button>
    </div>
</div>

<!-- Modal Upload from URL -->
    <div class="modal fade" id="uploadUrlModal" tabindex="-1" aria-labelledby="uploadUrlModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadUrlModalLabel">Upload from URL</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- ✅ thêm id -->
                    <form id="uploadUrlForm">
                        <textarea id="urlTextarea" name="urls" class="form-control" rows="4"
                            placeholder="https://example.com/image1.jpg
https://example.com/image2.jpg
https://example.com/image3.jpg
..."></textarea>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" form="uploadUrlForm">Download</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal add folder -->
    <div class="modal fade" id="folderModal" tabindex="-1" aria-labelledby="folderModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="createFolderForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="folderModalLabel">Create folder</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <div class="input-group">
                                <input class="form-control" type="text" name="name" id="name"
                                    placeholder="Folder name">
                                <button class="btn btn-primary" type="submit">
                                    Create
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- modal rename --}}
    <div class="modal fade" id="fileEditModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="fileEditModalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="fileEditForm">
                        <!-- Input-group (rename / alt text / ...) sẽ render tại đây -->
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" form="fileEditForm" class="btn btn-primary">
                        Save changes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header">
                    <h5 class="modal-title">Move items to trash</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- ✅ Thêm id ở đây -->
                    <form id="confirmDeleteForm">
                        <p>Are you sure you want to move these items to trash?</p>
                        <label class="form-check">
                            <input type="checkbox" name="skip_trash" class="form-check-input">
                            <span class="form-check-label">
                                Skip trash
                            </span>
                            <span class="form-check-description">
                                If it is checked, the file will be deleted permanently without moving to trash
                            </span>
                        </label>
                    </form>
                </div>
                <div class="modal-footer">
                    <!-- ✅ Gán form -->
                    <button type="submit" form="confirmDeleteForm" id="confirmDeleteBtn" class="btn btn-danger">
                        Confirm
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
