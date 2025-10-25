window.fileManagement = {
    uuid: null,
    multiple: false,
    files: [],
    breadcrumbs: [],
    searchText: "",
    showTrashed: false,

    page: 1, // số trang hiện tại
    limit: 24, // số file mỗi lần fetch
    loading: false, // trạng thái loading
    hasMore: true, // còn dữ liệu không
    currentFilters: {},

    selectedByUid: {}, // biến lưu nhưng ảnh đã được chọn
    persistedByUid: {}, // Ảnh đã insert trước đó

    open(e, uid, multiple) {
        // nếu click nằm trong phần preview thì không làm gì cả
        if (e.target.closest(".btn-icon")) {
            return;
        }

        this.uuid = uid;
        this.multiple = Boolean(multiple);

        $(".file-management-overlay").addClass("show");
        $(".file-management-popup").addClass("show");

        // reset breadcrumb
        this.breadcrumbs = [{ id: null, name: "All file" }];
        this.fetchFiles();
        renderBreadcrumb();

        toggleActionsByTrashed();
    },

    close() {
        $(".file-management-overlay, .file-management-popup").removeClass(
            "show"
        );
    },

    insert() {
        const uid = this.uuid;
        const selected = this.selectedByUid[uid] || [];
        const persisted = this.persistedByUid[uid] || [];

        if (!selected.length && !persisted.length) return;

        const newFiles = selected.filter((item) => item.type === "file");
        let allFiles = [];

        if (this.multiple) {
            const oldFiles = persisted.filter((item) => item.type === "file");
            allFiles = [...oldFiles, ...newFiles].filter(
                (v, i, self) => i === self.findIndex((x) => x.id === v.id)
            );
        } else {
            // ❗️Single: chỉ lấy ảnh mới
            allFiles = newFiles.slice(0, 1);
        }

        // Nếu không có file nào => return
        if (!allFiles.length) return;

        // ✅ Ghi lại danh sách mới vào persistedByUid
        this.persistedByUid[uid] = allFiles;

        // Render ra giao diện
        const iconEye = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                            <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6
                                c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                        </svg>`;

        const iconTrash = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 7l16 0" />
                            <path d="M10 11l0 6" />
                            <path d="M14 11l0 6" />
                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                        </svg>`;

        const $preview = $("#preview-" + uid);
        const fieldName = $preview.data("name");
        $preview.empty();

        if (this.multiple) {
            $preview.addClass("multiple-grid").removeClass("single-fit");

            allFiles.forEach((file) => {
                $preview.append(`
                <div class="preview-item">
                    <img src="${BASE_URL}/storage/${file.path}" class="img-fluid rounded">
                    <input type="hidden" name="${fieldName}[]" value="${file.id}">
                    <div class="preview-overlay">
                        <a href="${BASE_URL}/storage/${file.path}"
                            class="btn-icon btn-view"
                            data-fancybox="gallery-${uid}">
                            ${iconEye}
                        </a>

                        <button type="button" class="btn-icon btn-remove" data-id="${file.id}">
                            ${iconTrash}
                        </button>
                    </div>
                </div>
            `);
            });
        } else {
            $preview.addClass("single-fit").removeClass("multiple-grid");
            const file = allFiles[0];
            $preview.append(`
            <div class="preview-item w-100 h-100 d-flex align-items-center justify-content-center">
                <img src="${BASE_URL}/storage/${file.path}" class="img-fluid rounded">
                <input type="hidden" name="${fieldName}[]" value="${file.id}">
                <div class="preview-overlay">
                    <a href="${BASE_URL}/storage/${file.path}"
                        class="btn-icon btn-view"
                        data-fancybox="gallery-${uid}">
                        ${iconEye}
                    </a>
                    <button type="button" class="btn-icon btn-remove" data-id="${file.id}">
                        ${iconTrash}
                    </button>
                </div>
            </div>
        `);
        }

        const $placeholder = $("#placeholder-" + uid);
        if (allFiles.length > 0) $placeholder.addClass("d-none");
        else $placeholder.removeClass("d-none");

        this.close();
    },

    removeFile(uid, fileId) {
        let persisted = this.persistedByUid[uid] || [];
        persisted = persisted.filter((item) => item.id !== fileId);
        this.persistedByUid[uid] = persisted;

        $(`#preview-${uid} .preview-item .btn-remove[data-id="${fileId}"]`)
            .closest(".preview-item")
            .remove();

        const $placeholder = $("#placeholder-" + uid);
        if (persisted.length === 0) $placeholder.removeClass("d-none");
    },

    fetchFiles(id = null, reset = true, filters = {}) {
        if (this.loading || (!this.hasMore && !reset)) return;
        this.loading = true;

        if (reset) {
            this.page = 1;
            this.hasMore = true;
            this.files = [];
        }

        $.ajax({
            url: id ? `/file-management/${id}` : "/file-management",
            method: "GET",
            data: {
                page: this.page,
                s: this.searchText,
                limit: this.limit,
                show_trashed: this.showTrashed,
                ...filters,
            },
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            beforeSend() {
                $(".file-loading-overlay").addClass("show");
            },
            success: (res) => {
                if (reset) {
                    renderFiles(res.files);
                } else {
                    renderFilesAppend(res.files);
                }

                if (res.files.length < this.limit) {
                    this.hasMore = false;
                }
                window.fileManagement.selectedByUid = {};
                $("#actionsDropdownButton").prop("disabled", true);
                renderPreview();
                this.files = this.files.concat(res.files);
                this.page++;
            },
            error: (xhr) => {},
            complete: () => {
                $(".file-loading-overlay").removeClass("show");
                this.loading = false;
            },
        });
    },
};

// ===================================================== //

let lastSelectedIndex = null;
let searchTimeout;

// Hàm render 1 file/folder riêng
const renderSingleFileHTML = (file) => {
    return `
        <div class="item position-relative ${
            file.type === "folder" ? "box-folder" : ""
        }"
             data-id="${file.id}" data-name="${file.name}" data-type="${
        file.type
    }">
            <div class="d-flex align-items-center justify-content-center overflow-hidden position-relative"
                 style="cursor: pointer; aspect-ratio:1/1;">
                ${
                    file.type === "file"
                        ? `<img src="${BASE_URL}/storage/${file.path}"
                                class="w-100 h-100 object-fit-cover position-absolute top-0 start-0"
                                alt="${file.name}">`
                        : `<p class="d-flex align-items-center justify-content-center" data-id="${file.id}">
                               <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24"
                                   fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                   class="icon icon-tabler icon-tabler-folder">
                                   <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                   <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2" />
                               </svg>
                           </p>`
                }
            </div>
            <small class="p-1 d-block text-center text-truncate" title="${
                file.name
            }">${file.name}</small>
            <div class="check-icon d-none position-absolute top-0 end-0 m-1 rounded-circle">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white"
                     stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                     class="icon icon-tabler icon-tabler-check">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                </svg>
            </div>
        </div>
    `;
};

// Render tất cả files (overwrite)
const renderFiles = (files) => {
    let html = "";

    // chỉ hiện back nếu không phải root
    if (window.fileManagement.breadcrumbs.length > 1) {
        html += /*html*/ `
            <div data-id="back" data-type="back" class="bg-light box-back" style="aspect-ratio:1/1; cursor:pointer;">
                <div class="d-flex align-items-center justify-content-center"
                    style="aspect-ratio:1/1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round"
                        class="icon icon-tabler icon-tabler-corner-up-left">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M18 18v-6a3 3 0 0 0 -3 -3h-10l4 -4m0 8l-4 -4" />
                    </svg>
                </div>
                <span class="p-1 d-block text-center">...</span>
            </div>
        `;
    }

    if (files.length <= 0) {
        const el = $(".no-files-placeholder");
        el.removeClass("d-none");

        // reset animation để nó chạy lại
        el.css("animation", "none");
        el[0].offsetHeight;
        el.css("animation", "");
    } else {
        $(".no-files-placeholder").addClass("d-none");
    }

    files.forEach((file) => {
        html += renderSingleFileHTML(file);
    });

    $("#show-result").html(html);
};

// Render append files (infinite scroll)
const renderFilesAppend = (files) => {
    let html = "";
    files.forEach((file) => {
        html += renderSingleFileHTML(file);
    });
    $("#show-result").append(html);
};

const renderBreadcrumb = () => {
    let html = window.fileManagement.breadcrumbs
        .map((b, index) => {
            const isLast =
                index === window.fileManagement.breadcrumbs.length - 1;

            // Icon: đầu tiên = photo, còn lại = folder
            const icon =
                index === 0
                    ? `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-photo me-1">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M15 8h.01" />
                        <path d="M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12z" />
                        <path d="M3 16l5 -5c.928 -.893 2.072 -.893 3 0l5 5" />
                        <path d="M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3" />
                    </svg>`
                    : `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-folder me-1">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2" />
                    </svg>`;

            return `
                <li class="breadcrumb-item fw-medium ${
                    isLast ? "active" : "text-primary"
                } d-flex align-items-center"
                    ${
                        isLast
                            ? ""
                            : `data-index="${index}" style="cursor:pointer;font-size:14px;"`
                    }>
                    ${icon}
                    <span>${b.name}</span>
                </li>
            `;
        })
        .join("");

    $(".breadcrumb").html(html);
};

// đi vào folder mới
const enterFolder = (id, name) => {
    $("#file-search").val("");
    window.fileManagement.searchText = "";
    window.fileManagement.breadcrumbs.push({ id, name });
    window.fileManagement.fetchFiles(id);
    renderBreadcrumb();
};

// quay lại breadcrumb
const goToBreadcrumb = (index) => {
    const crumb = window.fileManagement.breadcrumbs[index];
    // cắt bỏ breadcrumb thừa
    window.fileManagement.breadcrumbs = window.fileManagement.breadcrumbs.slice(
        0,
        index + 1
    );
    $("#file-search").val("");
    window.fileManagement.searchText = "";
    window.fileManagement.fetchFiles(crumb.id);
    renderBreadcrumb();
};

const formatFileSize = (bytes) => {
    if (bytes === 0) return "0 Bytes";

    const k = 1024;
    const sizes = ["Bytes", "KB", "MB", "GB", "TB", "PB"];
    const i = Math.floor(Math.log(bytes) / Math.log(k));

    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
};

const formatDate = (isoString) => {
    if (!isoString) return "";

    const date = new Date(isoString);

    const day = String(date.getDate()).padStart(2, "0");
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const year = date.getFullYear();

    const hours = String(date.getHours()).padStart(2, "0");
    const minutes = String(date.getMinutes()).padStart(2, "0");

    return `${day}/${month}/${year} ${hours}:${minutes}`;
};

const renderPreview = (file = null) => {
    if (!file) {
        // Nếu file là null hoặc undefined
        $("#show-info").html(""); // Xóa hết info
        // Preview hiển thị folder mặc định
        $("#preview-file").html(`
            <div class="d-flex align-items-center justify-content-center w-100 h-100">
                <svg  xmlns="http://www.w3.org/2000/svg"  width="100"  height="100"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-photo"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 8h.01" /><path d="M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12z" /><path d="M3 16l5 -5c.928 -.893 2.072 -.893 3 0l5 5" /><path d="M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3" /></svg>
            </div>
        `);
        return;
    }

    // Nếu file tồn tại, render bình thường
    $("#preview-file").html(`
        ${
            file.type === "file"
                ? `<img src="${BASE_URL}/storage/${file.path}" class="w-100 h-100" style="object-fit: contain;" />`
                : `<div class="d-flex align-items-center justify-content-center w-100 h-100">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-folder w-50 h-auto d-block">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2" />
                        </svg>
                    </div>`
        }
    `);

    // Hiển thị thông tin chi tiết (giữ nguyên logic trước)
    let infoHtml = `<div class="mb-3"><div class="fw-semibold">Name</div><div class="text-truncate" title="${file.name}">${file.name}</div></div>`;

    if (file.type === "file") {
        infoHtml += `
        <div class="mb-3">
            <div class="fw-semibold">Full URL</div>
            <div class="d-flex align-items-center">
                <div class="text-break text-truncate me-2">${BASE_URL}/storage/${
            file.path
        }</div>
                <p class="copy-url mb-0" data-url="${BASE_URL}/storage/${
            file.path
        }" style="cursor:pointer;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icon-tabler-copy">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M7 7m0 2.667a2.667 2.667 0 0 1 2.667 -2.667h8.666a2.667 2.667 0 0 1 2.667 2.667v8.666a2.667 2.667 0 0 1 -2.667 2.667h-8.666a2.667 2.667 0 0 1 -2.667 -2.667z" />
                        <path d="M4.012 16.737a2.005 2.005 0 0 1 -1.012 -1.737v-10c0 -1.1 .9 -2 2 -2h10c.75 0 1.158 .385 1.5 1" />
                    </svg>
                </p>
            </div>
        </div>
        <div class="mb-3"><div class="fw-semibold">Size</div><div>${formatFileSize(
            file.size
        )}</div></div>
        <div class="mb-3"><div class="fw-semibold">Uploaded at</div><div>${formatDate(
            file.created_at
        )}</div></div>
        <div class="mb-3"><div class="fw-semibold">Modified at</div><div>${formatDate(
            file.updated_at
        )}</div></div>
        <div class="mb-3"><div class="fw-semibold">Alt text</div>
        <div class="text-truncate">${file.alt_text || file.name}</div>
        </div>
        <div class="mb-3"><div class="fw-semibold">Dimensions</div><div>${
            file.width
        }px × ${file.height}px</div></div>`;
    } else {
        infoHtml += `
        <div class="mb-3"><div class="fw-semibold">Uploaded at</div><div>${formatDate(
            file.created_at
        )}</div></div>
        <div class="mb-3"><div class="fw-semibold">Modified at</div><div>${formatDate(
            file.updated_at
        )}</div></div>`;
    }

    $("#show-info").html(infoHtml);
};

const actionPreview = (images) => {
    if (!images.length) {
        alert("Không có ảnh nào được chọn để xem trước.");
        return;
    }

    Fancybox.show(
        images.map((img) => ({
            src: `${BASE_URL}/storage/${img.path}`,
            type: "image",
        }))
    );
};

const actionRenameOrAltText = (selected, action) => {
    const errMessage =
        action === "rename"
            ? "Không có file hoặc folder nào được chọn."
            : "Không có file nào được chọn.";

    if (!selected.length) {
        alert(errMessage);
        return;
    }

    const titleModal = action === "rename" ? "Rename" : "Alt text";

    const $body = $("#fileEditForm");
    $body.empty();

    selected.forEach((item) => {
        const isFolder = item.type === "folder";
        let iconHtml = "";

        if (isFolder) {
            iconHtml = `
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-folder">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 4h4l3 3h7a2 2 0 0 1 2 2v8a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2" />
                </svg>
            `;
        } else {
            let ext = item.mimeType;

            switch (ext) {
                case "jpg":
                    iconHtml = `
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-jpg">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M21 8h-2a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2v-4h-1" />
                            <path d="M10 16v-8h2a2 2 0 1 1 0 4h-2" />
                            <path d="M3 8h4v6a2 2 0 0 1 -2 2h-1.5a.5 .5 0 0 1 -.5 -.5v-.5" />
                        </svg>
                    `;
                    break;

                case "png":
                    iconHtml = `
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-png">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M21 8h-2a2 2 0 0 0 -2 2v4a2 2 0 0 0 2 2h2v-4h-1" />
                            <path d="M3 16v-8h2a2 2 0 1 1 0 4h-2" />
                            <path d="M10 16v-8l4 8v-8" />
                        </svg>
                    `;
                    break;

                default:
                    // fallback icon nếu chưa hỗ trợ loại này
                    iconHtml = `<span class="fw-bold text-uppercase">${
                        ext || "FILE"
                    }</span>`;
            }
        }

        // ⚡ Xác định fieldName và fieldValue tùy theo action
        const fieldName = action === "rename" ? "name" : "alt_text";
        const fieldValue =
            action === "rename" ? item.name || "" : item.altText || "";

        const row = `
            <div class="input-group mb-1">
                <span class="input-group-text">${iconHtml}</span>
                <input type="text"
                    name="items[${item.id}][${fieldName}]"
                    class="form-control ${action}-input"
                    data-id="${item.id}"
                    value="${fieldValue}">
            </div>
            ${
                action === "rename"
                    ? `<label class="form-check mb-3">
                        <input type="checkbox" name="items[${item.id}][rename_physical_file]" class="form-check-input">
                        <span class="form-check-label">Rename physical file name on disk too</span>
                    </label>`
                    : ""
            }
        `;

        $body.append(row);
    });

    $("#fileEditModalTitle").html(titleModal);
    $("#fileEditModal").modal("show");
};

const actionDonwload = (selected) => {
    if (!selected.length) {
        alert("Vui lòng chọn ít nhất một tệp hoặc thư mục.");
        return;
    }

    $.ajax({
        url: "/handle-donwload",
        method: "POST",
        data: {
            ids: selected.map((i) => i.id) || [],
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        xhrFields: {
            responseType: "blob", // quan trọng để nhận file nhị phân (zip)
        },
        success: function (data, status, xhr) {
            // Lấy tên file từ header (nếu có)
            let filename = "download.zip";
            const disposition = xhr.getResponseHeader("Content-Disposition");
            if (disposition && disposition.indexOf("filename=") !== -1) {
                const matches = /filename="?([^"]+)"?/.exec(disposition);
                if (matches != null && matches[1]) filename = matches[1];
            }

            // Tạo link tải
            const url = window.URL.createObjectURL(data);
            const a = document.createElement("a");
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            a.remove();
            window.URL.revokeObjectURL(url);
        },
        error: function (xhr) {
            alert("Có lỗi xảy ra khi tải file.");
            console.error(xhr.responseText);
        },
    });
};

const actionDelete = (selected) => {
    if (!selected.length) {
        alert("Không có file hoặc folder nào được chọn.");
        return;
    }

    $("#confirmDeleteModal").modal("show");
};

function toggleActionsByTrashed() {
    const isTrashed = window.fileManagement.showTrashed;

    const $normalItems = $(
        '#actionsDropdownMenu .dropdown-item[data-action="preview"], \
         #actionsDropdownMenu .dropdown-item[data-action="move-to-trash"], \
         #actionsDropdownMenu .dropdown-item[data-action="alt-text"]'
    );

    const $trashItems = $(
        '#actionsDropdownMenu .dropdown-item[data-action="delete-permanently"], \
            #actionsDropdownMenu .dropdown-item[data-action="restore"]'
    );

    if (isTrashed) {
        $normalItems.removeClass("d-flex").addClass("d-none");
        $trashItems.removeClass("d-none").addClass("d-flex");
        $("#btn-empty-trash").removeClass("d-none");
    } else {
        $normalItems.removeClass("d-none").addClass("d-flex");
        $trashItems.removeClass("d-flex").addClass("d-none");
        $("#btn-empty-trash").addClass("d-none");
    }
}

$("#confirmDeleteModal").on("hidden.bs.modal", function () {
    $("#confirmDeleteForm")[0].reset();
});

$("#confirmDeleteForm").on("submit", function (e) {
    e.preventDefault();

    const uid = window.fileManagement.uuid;
    const selected = window.fileManagement.selectedByUid[uid] || [];

    if (!selected.length) {
        alert("Vui lòng chọn ít nhất một tệp hoặc thư mục.");
        return;
    }

    // Lấy dữ liệu form hiện tại
    const formData = $(this).serializeArray();

    // Thêm ids[] vào formData
    selected.forEach((item) => {
        formData.push({ name: "ids[]", value: item.id });
    });

    // Kiểm tra xem skip_trash có được check không
    const skipTrash = formData.some(
        (f) => f.name === "skip_trash" && f.value === "on"
    );

    // Thêm action dựa theo skipTrash
    formData.push({ name: "action", value: skipTrash ? "force" : "soft" });

    // Bỏ skip_trash khỏi formData nếu muốn
    const finalData = formData.filter((f) => f.name !== "skip_trash");

    $.ajax({
        url: "/handle-move-or-restore",
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        data: finalData,
        success: (res) => {
            console.log("Success", res);
            $("#confirmDeleteModal").modal("hide");

            window.fileManagement.fetchFiles(
                window.fileManagement.breadcrumbs.at(-1)?.id,
                true,
                window.fileManagement.currentFilters
            );
        },
        error: (xhr) => {
            console.error("Error", xhr.responseText);
        },
    });
});
function actionRestoreOrForce(selected, action) {
    if (!selected.length) {
        alert("Vui lòng chọn ít nhất một tệp hoặc thư mục.");
        return;
    }

    // Tạo FormData mới
    const formData = new FormData();

    // Thêm tất cả id vào formData
    selected.forEach((item) => {
        formData.append("ids[]", item.id);
    });

    // Thêm action
    formData.append("action", action);

    // Gửi request AJAX
    $.ajax({
        url: "/handle-move-or-restore", // endpoint backend của bạn
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        data: formData,
        processData: false, // cần cho FormData
        contentType: false, // cần cho FormData
        success: (res) => {
            console.log(`${action} success`, res);
            // Reload lại file list hoặc update UI
            window.fileManagement.fetchFiles(
                window.fileManagement.breadcrumbs.at(-1)?.id,
                true,
                window.fileManagement.currentFilters
            );
        },
        error: (xhr) => {
            console.error(`${action} error`, xhr.responseText);
        },
    });
}

$("#actionsDropdownMenu").on("click", ".dropdown-item", function (e) {
    e.preventDefault();

    const action = $(this).data("action");
    const uid = window.fileManagement.uuid;
    const selected = window.fileManagement.selectedByUid[uid] || [];

    const images = selected.filter((f) => f.type === "file");

    switch (action) {
        case "preview":
            actionPreview(images);
            break;
        case "rename":
            $("#fileEditForm").attr("action", "/handle-rename");
            actionRenameOrAltText(selected, action);
            break;
        case "donwload":
            actionDonwload(selected);
            break;
        case "alt-text":
            $("#fileEditForm").attr("action", "/handle-alt-text");
            actionRenameOrAltText(images, action);
            break;
        case "move-to-trash":
            actionDelete(selected);
            break;
        case "restore":
            actionRestoreOrForce(selected, "restore");
            break;
        case "delete-permanently":
            actionRestoreOrForce(selected, "force");
            break;

        default:
    }
});

$("#show-result").on("click", ".item", function (e) {
    const $items = $("#show-result .item");
    const currentIndex = $items.index(this);
    const fileId = $(this).data("id");

    // Lấy file tương ứng
    const file = window.fileManagement.files.find((f) => f.id === fileId);

    // Shift + click để chọn range
    if (e.shiftKey && lastSelectedIndex !== null) {
        const start = Math.min(lastSelectedIndex, currentIndex);
        const end = Math.max(lastSelectedIndex, currentIndex);
        const shouldActivate = !$(this).hasClass("active");

        for (let i = start; i <= end; i++) {
            const $item = $items.eq(i);
            if (shouldActivate) {
                $item
                    .addClass("active")
                    .find(".check-icon")
                    .removeClass("d-none");
            } else {
                $item
                    .removeClass("active")
                    .find(".check-icon")
                    .addClass("d-none");
            }
        }
    } else {
        // Toggle bình thường
        $(this).toggleClass("active");
        $(this).find(".check-icon").toggleClass("d-none");
    }

    // Cập nhật lastSelectedIndex
    lastSelectedIndex = currentIndex;
    const uid = window.fileManagement.uuid;

    // --- 📝 Cập nhật selectedByUid ---
    window.fileManagement.selectedByUid[uid] = $("#show-result .item.active")
        .map(function () {
            const id = $(this).data("id");
            const f = window.fileManagement.files.find((x) => x.id === id);
            if (!f) return null;
            return f.type === "folder"
                ? { id: f.id, name: f.name, type: f.type }
                : {
                      id: f.id,
                      path: f.path,
                      name: f.name,
                      altText: f.alt_text,
                      mimeType: f.mime_type,
                      type: f.type,
                  };
        })
        .get();

    // Xem trước file được click
    renderPreview(file);

    // Bật/tắt actionsDropdownButton tùy theo số item được chọn
    const hasActive = $("#show-result .item.active").length > 0;
    $("#actionsDropdownButton").prop("disabled", !hasActive);
});

// Double click vào folder
$(document).on("dblclick", ".box-folder", function () {
    const id = $(this).data("id");
    const name = $(this).data("name"); // gắn data-name khi render folder
    enterFolder(id, name);
});

// Click breadcrumb để quay lại
$(document).on("click", ".breadcrumb-item[data-index]", function () {
    const index = $(this).data("index");
    goToBreadcrumb(index);
});

// Click vào back
$(document).on("click", ".box-back", function () {
    if (window.fileManagement.breadcrumbs.length > 1) {
        const newIndex = window.fileManagement.breadcrumbs.length - 2;
        goToBreadcrumb(newIndex);
    }
});

// Click copy
$(document).on("click", ".copy-url", function () {
    const url = $(this).data("url");
    navigator.clipboard
        .writeText(url)
        .then(() => {
            // Hiển thị thông báo nhỏ (toast) hoặc alert
            alert("Đã copy URL!");
        })
        .catch((err) => {
            console.error("Không thể copy", err);
        });
});

// Click Upload from local -> trigger file input
$("#uploadLocalBtn").on("click", function () {
    $("#fileInput").click();
});

$("#uploadUrlForm").on("submit", function (e) {
    e.preventDefault();

    const urls = $("#urlTextarea")
        .val()
        .split("\n")
        .map((u) => u.trim())
        .filter(Boolean);

    if (urls.length === 0) {
        alert("Vui lòng nhập ít nhất 1 URL.");
        return;
    }

    $.ajax({
        url: "/upload-from-url",
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        data: { urls },
        success: (res) => {
            console.log(res);
            alert("Tải thành công: " + res.saved.length + " ảnh");
        },
        error: (xhr) => {
            console.error(xhr.responseText);
            alert("Có lỗi xảy ra.");
        },
    });
});

// Event scroll
$("#show-result").on("scroll", function () {
    const container = $(this);
    const scrollTop = container.scrollTop();
    const scrollHeight = container.prop("scrollHeight");
    const containerHeight = container.height();

    if (scrollTop + containerHeight >= scrollHeight * 0.8) {
        window.fileManagement.fetchFiles(
            window.fileManagement.breadcrumbs.at(-1)?.id,
            false,
            window.fileManagement.currentFilters || {}
        );
    }
});

// Khi người dùng chọn file local
$("#fileInput").on("change", function (e) {
    const files = e.target.files;
    if (!files.length) return;

    // --- Validate số lượng ảnh ---
    if (files.length > 20) {
        alert("Bạn chỉ được chọn tối đa 20 ảnh.");
        $(this).val("");
        return;
    }

    const formData = new FormData();
    let hasError = false;

    $.each(files, function (i, file) {
        // --- Validate dung lượng ---
        if (file.size > 2 * 1024 * 1024) {
            alert(`Ảnh "${file.name}" vượt quá 2MB.`);
            hasError = true;
            return false;
        }
        formData.append("files[]", file);
    });

    if (hasError) {
        $(this).val("");
        return;
    }

    const currentFolder = window.fileManagement.breadcrumbs.at(-1);
    if (currentFolder && currentFolder.id) {
        formData.append("parent_id", currentFolder.id);
    }

    // Gửi AJAX nếu hợp lệ
    $.ajax({
        url: "/upload-from-local",
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
            alert(res.message);
            // Reset trạng thái trước khi fetch lại
            const folderId = currentFolder?.id ?? null;
            window.fileManagement.fetchFiles(folderId, true); // reset = true
        },
        error: function (xhr) {
            console.error("Upload lỗi:", xhr.responseText);
        },
    });

    $(this).val("");
});

// Khi người dùng bấm Upload trong modal (URL)
$("#uploadUrlBtn").on("click", function () {
    const url = $("#urlTextarea").val().trim();
    if (!url) {
        alert("Please enter an image URL");
        return;
    }

    console.log("URL entered:", url);

    // Gửi URL này lên server nếu cần
    // $.post('/upload/url', { url: url }, function(res) {
    //   console.log('Upload URL success', res);
    // });

    // Đóng modal
    $("#uploadUrlModal").modal("hide");
    $("#urlTextarea").val("");
});

$("#sortDropdownMenu .dropdown-item").click(function (e) {
    e.preventDefault();

    // Bỏ active cũ
    $("#sortDropdownMenu .dropdown-item").removeClass("active");
    // Thêm active vào item hiện tại
    $(this).addClass("active");

    const id = $(this).data("id");
    const parts = id.split("_");
    const sortOrder = parts.pop(); // "asc" hoặc "desc"
    const sortBy = parts.join("_"); // nối lại phần còn lại, ví dụ "created_at"

    window.fileManagement.currentFilters = {
        sort_by: sortBy,
        sort_order: sortOrder,
    };

    window.fileManagement.fetchFiles(
        window.fileManagement.breadcrumbs.at(-1)?.id,
        true,
        {
            sort_by: sortBy,
            sort_order: sortOrder,
        }
    );
});

$("#mediaDropdownMenu .dropdown-item").on("click", function () {
    $("#mediaDropdownMenu .dropdown-item").removeClass("active");
    $(this).addClass("active");

    const value = $(this).data("value");
    $("#file-search").val("");
    window.fileManagement.searchText = "";
    window.fileManagement.showTrashed = Boolean(value === "trash");
    window.fileManagement.breadcrumbs = [
        { id: null, name: value === "trash" ? "Trash" : "All file" },
    ];
    window.fileManagement.fetchFiles(
        window.fileManagement.breadcrumbs.at(-1)?.id,
        true
    );
    renderBreadcrumb();
    toggleActionsByTrashed();

    $("#uploadDropdownButton, #createFolderButton").prop(
        "disabled",
        window.fileManagement.showTrashed
    );
});

$("#folderModal").on("hidden.bs.modal", function () {
    $("#createFolderForm")[0].reset();
});

$("#createFolderForm").on("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(this);

    const currentFolder = window.fileManagement.breadcrumbs.at(-1);
    if (currentFolder && currentFolder.id) {
        formData.append("parent_id", currentFolder.id);
    }

    $.ajax({
        url: "/add-new-folder",
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        data: formData,
        processData: false,
        contentType: false,
        success: (res) => {
            alert(res.message);
            $("#folderModal").modal("hide");
            const folderId = currentFolder?.id ?? null;
            window.fileManagement.fetchFiles(folderId, true);
        },
        error: (xhr) => {
            console.log(xhr.responseJSON.message);
        },
    });
});

$(document).on("click", ".btn-remove", function () {
    const fileId = $(this).data("id");
    const $preview = $(this).closest("[id^=preview-]");
    const uid = $preview.attr("id").replace("preview-", "");
    window.fileManagement.removeFile(uid, fileId);
});

$("#btn-refresh").click(function () {
    const currentFolder = window.fileManagement.breadcrumbs.at(-1);
    const folderId = currentFolder?.id ?? null;

    $("#file-search").val("");
    window.fileManagement.searchText = "";
    window.fileManagement.fetchFiles(folderId, true);
});

$("#file-search").on("input", function () {
    clearTimeout(searchTimeout);

    const query = $(this).val().trim();

    searchTimeout = setTimeout(function () {
        window.fileManagement.searchText = query;

        window.fileManagement.fetchFiles(
            window.fileManagement.breadcrumbs.at(-1)?.id,
            true,
            window.fileManagement.currentFilters || {}
        );
    }, 800);
});

$("#toggle-info-panel").on("click", function () {
    $("#info-panel").toggleClass("hidden");
    $("#gallery-panel").toggleClass("full");
    $("#toggle-icon").toggleClass("flipped");
});

$("#fileEditForm").on("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(this); // this là form #fileEditForm

    $.ajax({
        url: $(this).attr("action"),
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        data: formData,
        processData: false, // <-- phải là processData, không phải process
        contentType: false,
        success: (res) => {
            alert(res.message);
            window.fileManagement.fetchFiles(
                window.fileManagement.breadcrumbs.at(-1)?.id,
                true,
                window.fileManagement.currentFilters
            );
            $("#fileEditModal").modal("hide");
        },
        error: (xhr) => {
            console.error("Rename lỗi", xhr);
        },
    });
});

$("#btn-empty-trash").on("click", function () {
    $.ajax({
        url: "/empty-trash",
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        success: (res) => {
            alert(res.message);
            window.fileManagement.fetchFiles(
                window.fileManagement.breadcrumbs.at(-1)?.id,
                true,
                window.fileManagement.currentFilters
            );
        },
        error: (xhr) => {
            console.error("Rename lỗi", xhr);
        },
    });
});
