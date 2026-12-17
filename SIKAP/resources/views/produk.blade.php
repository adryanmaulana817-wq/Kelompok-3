@extends('layouts.app')

@section('page_title', 'Manajemen Produk')

@section('content')

<style>
.product-page {
    --green: #24543D;
    --green-dark: #183B2B;
    --text: #26372D;
    --muted: #87938A;
    --border: #E7ECE6;
    width: 100%;
    color: var(--text);
    font-family: 'Inter', sans-serif;
}

.product-page * {
    box-sizing: border-box;
}

.table-container {
    width: 100%;
    overflow: hidden;
    border: 1px solid var(--border);
    border-radius: 10px;
    background: #FFFFFF;
    box-shadow: 0 3px 14px rgba(35, 65, 43, .035);
}

.table-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 15px;
    border-bottom: 1px solid var(--border);
    background: #FFFFFF;
}

.toolbar-left {
    display: flex;
    align-items: center;
    gap: 9px;
    flex-shrink: 0;
}

.table-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 31px;
    height: 31px;
    border-radius: 7px;
    background: #EAF2EB;
    color: var(--green);
}

.table-icon svg {
    width: 16px;
    height: 16px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
}

.toolbar-title {
    margin: 0;
    color: #304538;
    font-size: 12px;
    font-weight: 750;
}

.toolbar-subtitle {
    margin: 3px 0 0;
    color: #99A39A;
    font-size: 10px;
}

.toolbar-right {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 8px;
}

.filter-form {
    display: flex;
    align-items: center;
    gap: 7px;
}

.search-box {
    position: relative;
    width: 175px;
}

.search-box svg {
    position: absolute;
    top: 50%;
    left: 10px;
    width: 14px;
    height: 14px;
    transform: translateY(-50%);
    fill: none;
    stroke: #98A39A;
    stroke-width: 1.8;
    pointer-events: none;
}

.search-input,
.category-select {
    height: 32px;
    border: 1px solid #E2E9E1;
    border-radius: 6px;
    background: #FAFCF9;
    color: #405347;
    font-family: inherit;
    font-size: 11px;
    outline: none;
    transition: .2s;
}

.search-input {
    width: 100%;
    padding: 0 10px 0 30px;
}

.category-select {
    width: 125px;
    padding: 0 8px;
    cursor: pointer;
}

.search-input:focus,
.category-select:focus {
    border-color: #9DB99F;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(169, 189, 169, .12);
}

.btn-search {
    height: 32px;
    padding: 0 11px;
    border: 0;
    border-radius: 6px;
    background: #EDF3ED;
    color: var(--green);
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.btn-search:hover {
    background: #DDEADE;
}

.btn-add {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    height: 32px;
    padding: 0 11px;
    border: 0;
    border-radius: 6px;
    background: var(--green);
    color: #FFFFFF;
    font-family: inherit;
    font-size: 11px;
    font-weight: 650;
    white-space: nowrap;
    cursor: pointer;
    transition: .2s;
}

.btn-add:hover {
    background: var(--green-dark);
}

.btn-add svg {
    width: 13px;
    height: 13px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
    stroke-linecap: round;
}

/* MINI INFORMASI MENU */

.menu-summary {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-right: 2px;
}

.summary-item {
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 5px 8px;
    border: 1px solid #E8EEE7;
    border-radius: 6px;
    background: #FAFCF9;
    white-space: nowrap;
}

.summary-label {
    color: #849087;
    font-size: 9px;
    font-weight: 600;
}

.summary-value {
    color: #344B3A;
    font-size: 10px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

.summary-item.active .summary-value {
    color: #35814B;
}

.summary-item.inactive .summary-value {
    color: #B27B30;
}

/* TABLE */

.table-scroll {
    width: 100%;
    overflow-x: auto;
}

.product-table {
    width: 100%;
    min-width: 760px;
    border-collapse: separate;
    border-spacing: 0;
}

.product-table thead th {
    padding: 11px 14px;
    background: #F6F8F5;
    border-bottom: 1px solid #E6ECE5;
    color: #77857A;
    text-align: left;
    font-size: 10px;
    font-weight: 750;
    letter-spacing: .4px;
    text-transform: uppercase;
    white-space: nowrap;
}

.product-table tbody tr {
    background: #FFFFFF;
    transition: background .18s ease;
}

.product-table tbody tr:nth-child(even) {
    background: #FCFDFC;
}

.product-table tbody tr:hover {
    background: #F1F7F1;
}

.product-table tbody td {
    padding: 9px 14px;
    border-bottom: 1px solid #EDF1EC;
    color: #59695E;
    font-size: 11px;
    vertical-align: middle;
}

.product-table tbody tr:last-child td {
    border-bottom: 0;
}

.number-cell {
    width: 48px;
    color: #A0AAA2 !important;
    font-size: 10px !important;
    font-weight: 650;
}

.product-info {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 190px;
}

.product-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    flex: 0 0 32px;
    border: 1px solid #DFEADF;
    border-radius: 8px;
    background: linear-gradient(145deg, #EDF5ED, #DCEBDD);
    color: #315D3E;
    font-size: 13px;
    font-weight: 800;
    text-transform: uppercase;
}

.product-detail {
    min-width: 0;
}

.product-name {
    display: block;
    max-width: 260px;
    overflow: hidden;
    color: #2D4435;
    font-size: 11px;
    font-weight: 750;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.product-description {
    display: block;
    max-width: 260px;
    margin-top: 3px;
    overflow: hidden;
    color: #98A39A;
    font-size: 10px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.category-label {
    display: inline-flex;
    align-items: center;
    padding: 4px 8px;
    border: 1px solid #E4ECE2;
    border-radius: 5px;
    background: #F1F6F0;
    color: #527257;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.price-value {
    color: var(--green);
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.status-label {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 8px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.status-label::before {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: currentColor;
    content: "";
}

.status-label.active {
    background: #E9F5EB;
    color: #35814B;
}

.status-label.inactive {
    background: #FFF3E4;
    color: #B27B30;
}

.date-value {
    color: #829087;
    font-size: 10px;
    white-space: nowrap;
}

.action-group {
    display: flex;
    align-items: center;
    gap: 5px;
}

.action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 27px;
    height: 27px;
    border: 1px solid #E6ECE5;
    border-radius: 6px;
    background: #FFFFFF;
    color: #708074;
    cursor: pointer;
    transition: .18s;
}

.action-btn svg {
    width: 13px;
    height: 13px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.action-btn.edit:hover {
    border-color: #B8D0B8;
    background: #EAF3EA;
    color: var(--green);
}

.action-btn.delete:hover {
    border-color: #EFC8C2;
    background: #FFF0EE;
    color: #C34E3D;
}

.empty-state {
    padding: 45px 20px !important;
    text-align: center;
}

.empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    margin: 0 auto 10px;
    border-radius: 10px;
    background: #EDF3ED;
    color: #426B4D;
    font-size: 20px;
}

.empty-state strong {
    display: block;
    margin-bottom: 5px;
    color: #405347;
    font-size: 12px;
}

.empty-state span {
    color: #98A49A;
    font-size: 10px;
}

.table-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 15px;
    border-top: 1px solid #E9EEE8;
    background: #FAFCF9;
}

.table-count {
    color: #89958C;
    font-size: 10px;
}

.pagination-wrapper nav {
    display: flex;
    align-items: center;
    gap: 4px;
}

.pagination-wrapper nav > div:first-child {
    display: none;
}

.pagination-wrapper nav span,
.pagination-wrapper nav a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 27px;
    height: 27px;
    padding: 0 7px;
    border: 1px solid #E5EBE3;
    border-radius: 5px;
    color: #647469;
    font-size: 10px;
    text-decoration: none;
}

.pagination-wrapper nav span[aria-current="page"] {
    border-color: var(--green);
    background: var(--green);
    color: #FFFFFF;
}

.pagination-wrapper nav a:hover {
    background: #EDF3ED;
    color: var(--green);
}

/* ALERT */

.alert-success,
.alert-error {
    margin-bottom: 12px;
    padding: 10px 13px;
    border-radius: 7px;
    font-size: 11px;
}

.alert-success {
    color: #286641;
    background: #EAF5EC;
    border: 1px solid #CDE5D1;
}

.alert-error {
    color: #A94438;
    background: #FFF0EE;
    border: 1px solid #F0C5BE;
}

/* MODAL */

.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(20, 39, 28, .55);
    backdrop-filter: blur(5px);
}

.modal-overlay.show {
    display: flex;
}

.product-modal {
    width: 100%;
    max-width: 490px;
    max-height: 90vh;
    overflow-y: auto;
    border-radius: 12px;
    background: #FFFFFF;
    box-shadow: 0 22px 65px rgba(0, 0, 0, .18);
    animation: modalEnter .2s ease;
}

@keyframes modalEnter {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 17px 20px;
    border-bottom: 1px solid #E9EEE8;
}

.modal-header h3 {
    margin: 0;
    color: #263D30;
    font-size: 15px;
    font-weight: 750;
}

.modal-header p {
    margin: 4px 0 0;
    color: #87938A;
    font-size: 10px;
}

.modal-close {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border: 0;
    border-radius: 6px;
    background: #F1F4F0;
    color: #53665A;
    font-size: 19px;
    cursor: pointer;
}

.modal-body {
    padding: 19px 20px;
}

.form-group {
    margin-bottom: 14px;
}

.form-group label {
    display: block;
    margin-bottom: 6px;
    color: #405347;
    font-size: 10px;
    font-weight: 700;
}

.form-control {
    display: block;
    width: 100%;
    min-height: 38px;
    padding: 8px 10px;
    border: 1px solid #E1E8E0;
    border-radius: 6px;
    background: #FAFBF9;
    color: #263D30;
    font-family: inherit;
    font-size: 11px;
    outline: none;
}

.form-control:focus {
    border-color: #91AE94;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(169, 189, 169, .13);
}

textarea.form-control {
    min-height: 70px;
    resize: vertical;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.status-checkbox {
    display: flex !important;
    align-items: center;
    gap: 8px;
    color: #526458 !important;
    font-size: 10px !important;
    font-weight: 600 !important;
    cursor: pointer;
}

.status-checkbox input {
    width: 14px;
    height: 14px;
    accent-color: var(--green);
}

.modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    padding: 13px 20px;
    border-top: 1px solid #E9EEE8;
    background: #FAFBF9;
}

.btn-cancel,
.btn-save {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 35px;
    padding: 0 15px;
    border-radius: 6px;
    font-family: inherit;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    opacity: 1;
    visibility: visible;
}

.btn-cancel {
    border: 1px solid #DCE4DB;
    background: #FFFFFF;
    color: #526458;
}

.btn-save {
    border: 1px solid #24543D !important;
    background: #24543D !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 5px rgba(36, 84, 61, .18);
}

.btn-save:hover {
    border-color: #183B2B !important;
    background: #183B2B !important;
    color: #FFFFFF !important;
}

.btn-save:focus,
.btn-save:active {
    background: #183B2B !important;
    color: #FFFFFF !important;
    outline: none;
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .table-toolbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .toolbar-right {
        width: 100%;
        justify-content: flex-start;
    }
}

@media (max-width: 850px) {
    .toolbar-right,
    .filter-form {
        flex-wrap: wrap;
    }

    .search-box {
        flex: 1;
    }

    .menu-summary {
        order: 3;
    }
}

@media (max-width: 600px) {
    .toolbar-right {
        align-items: stretch;
        flex-direction: column;
    }

    .filter-form {
        width: 100%;
    }

    .search-box {
        flex: 1 1 100%;
        width: 100%;
    }

    .category-select {
        flex: 1;
        width: auto;
    }

    .menu-summary {
        order: 0;
        flex-wrap: wrap;
    }

    .table-bottom {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media (max-width: 450px) {
    .form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .modal-body,
    .modal-header {
        padding: 16px;
    }

    .modal-footer {
        padding: 12px 16px;
    }
}

/* =========================================
   COLOR ENHANCEMENT
   Layout dan struktur tetap dipertahankan
========================================= */

/* MINI SUMMARY */
.summary-item {
    border-color: #D5E3F4;
    background: #EDF4FF;
}

.summary-item:first-child .summary-label,
.summary-item:first-child .summary-value {
    color: #3566A5;
}

.summary-item.active {
    border-color: #CDE8D4;
    background: #EDF8F0;
}

.summary-item.active .summary-label,
.summary-item.active .summary-value {
    color: #278044;
}

.summary-item.inactive {
    border-color: #F0DDBB;
    background: #FFF7E9;
}

.summary-item.inactive .summary-label,
.summary-item.inactive .summary-value {
    color: #A96C18;
}

/* TABLE HEADER */
.product-table thead th {
    background: #EEF3EF;
    color: #526B59;
}

/* NOMOR */
.number-cell {
    color: #8296A8 !important;
}

/* NAMA MENU */
.product-name {
    color: #263D30;
}

.product-description {
    color: #84948A;
}

/* AVATAR MENU */
.product-avatar {
    border-color: #C9DDCE;
    background: linear-gradient(145deg, #E5F2E8, #CFE5D4);
    color: #24543D;
}

/* KATEGORI */
.category-label {
    border-color: #C9E5E2;
    background: #E9F6F4;
    color: #24776F;
}

/* HARGA */
.price-value {
    color: #237346;
}

/* STATUS */
.status-label.active {
    background: #DDF3E3;
    color: #237A40;
}

.status-label.inactive {
    background: #FFF0D8;
    color: #A96913;
}

/* TANGGAL */
.date-value {
    color: #64788B;
}

/* TOMBOL AKSI */
.action-btn.edit {
    border-color: #D5E4F5;
    background: #F0F6FF;
    color: #3974B8;
}

.action-btn.edit:hover {
    border-color: #AFCBEA;
    background: #DFECFC;
    color: #245B9B;
}

.action-btn.delete {
    border-color: #F0D6D2;
    background: #FFF4F2;
    color: #C14F43;
}

.action-btn.delete:hover {
    border-color: #EABDB6;
    background: #FDE7E3;
    color: #AE352A;
}

/* PENCARIAN DAN FILTER */
.search-input,
.category-select {
    border-color: #D8E3DA;
    background: #F6F9F6;
    color: #344D3C;
}

.search-input:focus,
.category-select:focus {
    border-color: #6D9B76;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(76, 139, 87, .14);
}

.btn-search {
    background: #E5F0E7;
    color: #28623A;
}

.btn-search:hover {
    background: #D3E7D7;
}

/* TOMBOL TAMBAH */
.btn-add {
    background: #24543D;
    color: #FFFFFF;
}

.btn-add:hover {
    background: #183B2B;
}

/* ALERT */
.alert-success {
    border-color: #B9DEC2;
    background: #E8F6EC;
    color: #216B38;
}

.alert-error {
    border-color: #EBC1BC;
    background: #FFF0EE;
    color: #B33F35;
}

/* MODAL */
.modal-header {
    background: #F7FAF7;
    border-bottom-color: #DDE8DE;
}

.modal-header h3 {
    color: #24543D;
}

.form-group label {
    color: #385D43;
}

.form-control {
    border-color: #D5E2D7;
    background: #F8FAF8;
    color: #263D30;
}

.form-control:focus {
    border-color: #6D9B76;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(76, 139, 87, .14);
}

/* CHECKBOX STATUS */
.status-checkbox {
    color: #347448 !important;
}

.status-checkbox input {
    accent-color: #287A43;
}

/* TOMBOL MODAL */
.btn-cancel {
    border-color: #D5DFD6;
    background: #F5F7F5;
    color: #526458;
}

.btn-cancel:hover {
    background: #E8EDE8;
}

.btn-save {
    border-color: #24543D !important;
    background: #24543D !important;
    color: #FFFFFF !important;
}

.btn-save:hover {
    border-color: #183B2B !important;
    background: #183B2B !important;
}

/* PAGINATION */
.pagination-wrapper nav span,
.pagination-wrapper nav a {
    border-color: #DCE5DC;
    color: #526B59;
}

.pagination-wrapper nav span[aria-current="page"] {
    border-color: #24543D;
    background: #24543D;
    color: #FFFFFF;
}

.pagination-wrapper nav a:hover {
    border-color: #C5DCC9;
    background: #E8F2E9;
    color: #24543D;
}

/* EMPTY STATE */
.empty-icon {
    background: #E7F1E8;
    color: #347448;
}

.empty-state strong {
    color: #345640;
}

.empty-state span {
    color: #87968B;
}

/* =========================================
   PENYEMPURNAAN VISUAL SIKAP - PSC COFFEE
   Hanya tampilan; struktur dan fungsi dipertahankan.
========================================= */
.product-page {
    --psc-forest: #24543D;
    --psc-deep: #183B2B;
    --psc-mint: #A9BDA9;
    --psc-cream: #F5F6F1;
    --psc-ink: #26323A;
}

.table-container {
    border: 1px solid #DCE7DD;
    border-radius: 14px;
    box-shadow: 0 8px 26px rgba(24, 59, 43, .07);
}

.table-toolbar {
    padding: 15px 17px;
    background: linear-gradient(115deg, #FFFFFF 0%, #F5F8F3 100%);
    border-bottom-color: #DCE7DD;
}

.table-icon {
    width: 36px;
    height: 36px;
    border: 1px solid rgba(169, 189, 169, .55);
    border-radius: 10px;
    background: linear-gradient(145deg, #E7F1E8, #D6E7D9);
    color: #24543D;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.8);
}

.toolbar-title {
    color: #183B2B;
    font-size: 13px;
    letter-spacing: -.2px;
}

.toolbar-subtitle {
    color: #78897D;
    font-size: 10px;
}

.menu-summary {
    gap: 7px;
}

.summary-item {
    min-height: 31px;
    padding: 6px 9px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(36,84,61,.035);
}

.summary-item:first-child {
    border-color: #D7E4F2;
    background: #EFF5FC;
}
.summary-item:first-child .summary-label { color: #617D9B; }
.summary-item:first-child .summary-value { color: #35699D; }

.summary-item.active {
    border-color: #CDE6D3;
    background: #ECF7EF;
}
.summary-item.active .summary-label { color: #63866A; }
.summary-item.active .summary-value { color: #237443; }

.summary-item.inactive {
    border-color: #F0DDBB;
    background: #FFF7E9;
}
.summary-item.inactive .summary-label { color: #A88A5D; }
.summary-item.inactive .summary-value { color: #A96C18; }

.search-input, .category-select {
    height: 35px;
    border-radius: 8px;
    border-color: #D9E4DA;
    background: #FFFFFF;
}
.btn-search, .btn-add {
    height: 35px;
    border-radius: 8px;
}
.btn-add {
    padding-inline: 13px;
    background: linear-gradient(135deg, #2D694A, #183B2B);
    box-shadow: 0 3px 9px rgba(36,84,61,.16);
}
.btn-add:hover {
    background: linear-gradient(135deg, #24543D, #122F22);
    transform: translateY(-1px);
}

.product-table thead th {
    padding-top: 13px;
    padding-bottom: 13px;
    background: #EAF1EA;
    color: #536F5A;
    border-bottom-color: #D8E4D9;
    font-size: 9px;
    letter-spacing: .55px;
}
.product-table tbody tr {
    transition: background .18s ease, box-shadow .18s ease;
}
.product-table tbody tr:nth-child(even) { background: #FAFCF9; }
.product-table tbody tr:hover {
    background: #F0F7F0;
    box-shadow: inset 3px 0 0 #79A985;
}
.product-table tbody td {
    padding-top: 11px;
    padding-bottom: 11px;
    border-bottom-color: #EAF0E9;
}

.product-avatar {
    width: 36px;
    height: 36px;
    flex-basis: 36px;
    border: 1px solid #C9DECE;
    border-radius: 10px;
    background: linear-gradient(145deg, #F0F7F0, #DCEBDD);
    color: #2C6845;
    box-shadow: 0 2px 6px rgba(36,84,61,.07);
}
.product-avatar svg {
    width: 19px;
    height: 19px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.7;
    stroke-linecap: round;
    stroke-linejoin: round;
}
.product-name {
    color: #233D2D;
    font-size: 11px;
    font-weight: 780;
}
.product-description { color: #87968B; }

.category-label {
    padding: 5px 9px;
    border-color: #CDE4DE;
    border-radius: 6px;
    background: #EAF5F2;
    color: #28766B;
}
.price-value {
    display: inline-flex;
    padding: 5px 8px;
    border: 1px solid #D0E8D7;
    border-radius: 6px;
    background: #EFF8F1;
    color: #237443;
    font-variant-numeric: tabular-nums;
}
.status-label {
    padding: 5px 9px;
    border-radius: 20px;
}
.status-label.active {
    background: #E6F5EA;
    color: #247443;
}
.status-label.inactive {
    background: #FFF3E2;
    color: #A96C18;
}
.date-value {
    color: #718276;
    font-size: 10px;
    font-weight: 600;
    text-transform: capitalize;
}

.action-btn {
    width: 30px;
    height: 30px;
    border-radius: 8px;
}
.action-btn.edit {
    border-color: #D3E2F1;
    background: #F0F6FC;
    color: #3974A9;
}
.action-btn.delete {
    border-color: #F0D8D3;
    background: #FFF4F1;
    color: #C05245;
}
.action-btn.edit:hover {
    border-color: #AFCBE3;
    background: #E1EFFB;
    color: #245B8B;
}
.action-btn.delete:hover {
    border-color: #E9BFB7;
    background: #FDE8E3;
    color: #A9362B;
}

.table-bottom {
    padding: 12px 17px;
    background: #F7FAF6;
    border-top-color: #DFE9DF;
}
.table-count { color: #75877A; }

.empty-icon {
    width: 48px;
    height: 48px;
    border: 1px solid #D4E5D6;
    border-radius: 13px;
    background: linear-gradient(145deg, #EDF6EE, #DCEBDD);
    color: #2D6845;
}
.empty-state strong { color: #294B35; }

.product-modal {
    border: 1px solid #DCE7DD;
    border-radius: 15px;
    box-shadow: 0 24px 70px rgba(16, 43, 28, .24);
}
.modal-header {
    background: linear-gradient(115deg, #FFFFFF, #F1F6F0);
    border-bottom-color: #DFE9DF;
}
.modal-header h3 { color: #214A32; }
.modal-close {
    border: 1px solid #E0E9E0;
    background: #F4F7F3;
    border-radius: 8px;
}
.form-control {
    min-height: 40px;
    border-radius: 8px;
    border-color: #D9E5DA;
    background: #FAFCF9;
}
textarea.form-control { min-height: 78px; }
.btn-cancel, .btn-save { min-height: 37px; border-radius: 8px; }
.btn-save {
    background: linear-gradient(135deg, #2D694A, #183B2B) !important;
    border-color: #24543D !important;
    box-shadow: 0 3px 8px rgba(36,84,61,.16);
}
.btn-save:hover {
    background: linear-gradient(135deg, #24543D, #122F22) !important;
}

@media (max-width: 600px) {
    .table-toolbar { padding: 13px; }
    .menu-summary { gap: 5px; }
    .summary-item { padding: 5px 7px; }
}


/* BACKGROUND DAN MOTION SELARAS DENGAN DASHBOARD SIKAP */
.product-page {
    position: relative;
    isolation: isolate;
    min-height: 100%;
    padding: 16px;
    border-radius: 16px;
    background:
        radial-gradient(ellipse at 4% 0%, rgba(169,189,169,.24), transparent 34%),
        radial-gradient(ellipse at 100% 12%, rgba(218,232,218,.38), transparent 30%),
        #F5F6F1;
    color: #26323A;
}
.product-page .table-container {
    overflow: hidden;
    border: 1px solid #DCE7DD;
    border-radius: 15px;
    background: rgba(255,255,255,.96);
    box-shadow: 0 10px 30px rgba(24,59,43,.075);
    animation: pscPageEnter .48s cubic-bezier(.2,.7,.2,1) both;
}
.product-page .table-toolbar {
    background: linear-gradient(115deg, #FFFFFF 0%, #F1F6F0 100%);
}
.product-page .table-icon {
    background: linear-gradient(145deg, #E5F0E6, #CFE1D1);
    box-shadow: 0 4px 12px rgba(36,84,61,.10);
}
.product-page .summary-item {
    transition: transform .22s ease, box-shadow .22s ease;
}
.product-page .summary-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(36,84,61,.09);
}
.product-page .product-table tbody tr {
    animation: pscRowEnter .38s ease both;
}
.product-page .product-table tbody tr:nth-child(1) { animation-delay: .025s; }
.product-page .product-table tbody tr:nth-child(2) { animation-delay: .05s; }
.product-page .product-table tbody tr:nth-child(3) { animation-delay: .075s; }
.product-page .product-table tbody tr:nth-child(4) { animation-delay: .10s; }
.product-page .product-table tbody tr:nth-child(5) { animation-delay: .125s; }
.product-page .product-table tbody tr:nth-child(n+6) { animation-delay: .15s; }
.product-page .product-table tbody tr:hover {
    background: #EDF5EE;
    box-shadow: inset 3px 0 0 #78A486;
}
.product-page .product-avatar {
    background: linear-gradient(145deg, #EAF3EB, #D5E6D8);
    color: #24543D;
    transition: transform .25s ease, box-shadow .25s ease;
}
.product-page .product-avatar:hover {
    transform: rotate(-5deg) scale(1.08);
    box-shadow: 0 6px 14px rgba(36,84,61,.16);
}
.product-page .action-btn,
.product-page .btn-search,
.product-page .btn-add,
.product-page .btn-cancel,
.product-page .btn-save,
.product-page .modal-close {
    transition: transform .2s ease, box-shadow .2s ease, background .2s ease, border-color .2s ease;
}
.product-page .action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(36,84,61,.10);
}
.product-page .action-btn:active,
.product-page .btn-search:active,
.product-page .btn-add:active,
.product-page .btn-save:active {
    transform: scale(.96);
}
.product-page .btn-search:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(36,84,61,.08);
}
.product-page .btn-add {
    background: linear-gradient(135deg, #2D694A, #183B2B);
    box-shadow: 0 5px 13px rgba(36,84,61,.18);
}
.product-page .btn-add:hover {
    box-shadow: 0 8px 18px rgba(36,84,61,.23);
}
.product-page .modal-overlay {
    background: rgba(18,43,29,.58);
    backdrop-filter: blur(7px);
}
.product-page .product-modal {
    animation: pscModalEnter .28s cubic-bezier(.2,.8,.2,1) both;
}
.product-page .modal-close:hover {
    transform: rotate(90deg);
    background: #E8F0E8;
}
.product-page .btn-save {
    background: linear-gradient(135deg, #2D694A, #183B2B) !important;
}
.product-page .btn-save:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 14px rgba(36,84,61,.20);
}
.product-page .alert-success,
.product-page .alert-error {
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(24,59,43,.045);
    animation: pscNoticeEnter .32s ease both;
}
.product-page .empty-icon {
    background: linear-gradient(145deg, #EAF3EB, #D6E7D9);
    box-shadow: 0 5px 14px rgba(36,84,61,.08);
}
.product-page .empty-icon svg { display: block; }

@keyframes pscPageEnter {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes pscRowEnter {
    from { opacity: 0; transform: translateY(7px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes pscModalEnter {
    from { opacity: 0; transform: translateY(14px) scale(.985); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes pscNoticeEnter {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}
@media (max-width: 600px) {
    .product-page { padding: 8px; border-radius: 11px; }
}
@media (prefers-reduced-motion: reduce) {
    .product-page *,
    .product-page *::before,
    .product-page *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
    }
}


/* =====================================================
   FINAL DASHBOARD THEME - SIKAP PSC COFFEE
   Penyelarasan visual; seluruh route, form, dan JS tetap.
===================================================== */
.product-page {
    --psc-forest: #24543D;
    --psc-deep: #183B2B;
    --psc-sage: #A9BDA9;
    --psc-cream: #F5F6F1;
    --psc-ink: #26323A;
    position: relative;
    isolation: isolate;
    min-height: 100%;
    padding: 18px;
    border-radius: 18px;
    color: var(--psc-ink);
    background:
        radial-gradient(ellipse at 2% 0%, rgba(169,189,169,.30), transparent 34%),
        radial-gradient(ellipse at 100% 8%, rgba(211,229,213,.48), transparent 32%),
        linear-gradient(145deg, #F8F9F5 0%, #F1F4ED 100%);
}
.product-page .table-container {
    overflow: hidden;
    border: 1px solid #DCE7DD;
    border-radius: 16px;
    background: rgba(255,255,255,.97);
    box-shadow: 0 12px 32px rgba(24,59,43,.075), 0 2px 6px rgba(24,59,43,.025);
    animation: pscDashboardEnter .45s cubic-bezier(.2,.7,.2,1) both;
}
.product-page .table-toolbar {
    padding: 17px 19px;
    background: linear-gradient(115deg, #FFFFFF 0%, #F2F7F1 58%, #EAF2E9 100%);
    border-bottom: 1px solid #DCE7DD;
}
.product-page .table-icon {
    width: 39px;
    height: 39px;
    border: 1px solid #D0E2D2;
    border-radius: 11px;
    background: linear-gradient(145deg, #EAF3E9, #D4E6D5);
    color: #24543D;
    box-shadow: 0 4px 12px rgba(36,84,61,.09);
}
.product-page .toolbar-title {
    color: #183B2B;
    font-size: 14px;
    letter-spacing: -.25px;
}
.product-page .toolbar-subtitle {
    color: #78897D;
    font-size: 10px;
}
.product-page .menu-summary { gap: 8px; }
.product-page .summary-item {
    min-height: 38px;
    gap: 7px;
    padding: 7px 11px;
    border-radius: 9px;
    box-shadow: 0 3px 8px rgba(36,84,61,.035);
    transition: transform .2s ease, box-shadow .2s ease;
}
.product-page .summary-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 13px rgba(36,84,61,.09);
}
.product-page .summary-item:first-child {
    border-color: #D6E3F1;
    background: linear-gradient(135deg,#F0F6FD,#E7F0FA);
}
.product-page .summary-item:first-child .summary-label { color: #64809D; }
.product-page .summary-item:first-child .summary-value { color: #35699D; }
.product-page .summary-item.active {
    border-color: #CDE5D2;
    background: linear-gradient(135deg,#EFF8F0,#E5F3E8);
}
.product-page .summary-item.active .summary-label { color: #66866C; }
.product-page .summary-item.active .summary-value { color: #287A45; }
.product-page .summary-item.inactive {
    border-color: #F0DEBE;
    background: linear-gradient(135deg,#FFF9EE,#FFF2DE);
}
.product-page .summary-item.inactive .summary-label { color: #A78B62; }
.product-page .summary-item.inactive .summary-value { color: #A96C18; }

.product-page .search-input,
.product-page .category-select {
    height: 36px;
    border: 1px solid #D8E3D9;
    border-radius: 8px;
    background: #FFFFFF;
    color: #344D3C;
}
.product-page .search-input:focus,
.product-page .category-select:focus,
.product-page .form-control:focus {
    border-color: #82A889;
    box-shadow: 0 0 0 3px rgba(89,139,99,.13);
}
.product-page .btn-search {
    height: 36px;
    padding-inline: 13px;
    border-radius: 8px;
    background: #E7F1E7;
    color: #28623A;
    transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
}
.product-page .btn-search:hover {
    transform: translateY(-1px);
    background: #D8EADB;
    box-shadow: 0 4px 10px rgba(36,84,61,.08);
}
.product-page .btn-add {
    height: 36px;
    padding-inline: 14px;
    border-radius: 8px;
    background: linear-gradient(135deg,#2D694A,#183B2B);
    box-shadow: 0 5px 13px rgba(36,84,61,.17);
    transition: transform .2s ease, box-shadow .2s ease;
}
.product-page .btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(36,84,61,.23);
}

.product-page .product-table thead th {
    padding-top: 13px;
    padding-bottom: 13px;
    background: #EAF1EA;
    border-bottom-color: #D8E4D9;
    color: #526F59;
    font-size: 9px;
    letter-spacing: .55px;
}
.product-page .product-table tbody tr {
    transition: background .2s ease, box-shadow .2s ease;
    animation: pscDashboardRow .35s ease both;
}
.product-page .product-table tbody tr:nth-child(even) { background: #FAFCF9; }
.product-page .product-table tbody tr:hover {
    background: #EDF5EE;
    box-shadow: inset 3px 0 0 #78A486;
}
.product-page .product-table tbody td {
    padding-top: 12px;
    padding-bottom: 12px;
    border-bottom-color: #EAF0E9;
}
.product-page .product-avatar {
    width: 37px;
    height: 37px;
    flex-basis: 37px;
    border: 1px solid #C9DECE;
    border-radius: 10px;
    background: linear-gradient(145deg,#EDF5ED,#D5E7D8);
    color: #24543D;
    box-shadow: 0 3px 8px rgba(36,84,61,.07);
    transition: transform .22s ease, box-shadow .22s ease;
}
.product-page .product-avatar:hover {
    transform: translateY(-2px) rotate(-3deg);
    box-shadow: 0 6px 13px rgba(36,84,61,.13);
}
.product-page .product-name { color: #233D2D; }
.product-page .product-description { color: #84948A; }
.product-page .category-label {
    border-color: #CDE4DE;
    background: #EAF5F2;
    color: #28766B;
}
.product-page .price-value {
    padding: 5px 8px;
    border: 1px solid #D0E8D7;
    border-radius: 6px;
    background: #EFF8F1;
    color: #237443;
    font-variant-numeric: tabular-nums;
}
.product-page .status-label { padding: 5px 9px; border-radius: 20px; }
.product-page .status-label.active { background: #E5F4E9; color: #247443; }
.product-page .status-label.inactive { background: #FFF2DF; color: #A96C18; }
.product-page .date-value { color: #718276; font-weight: 600; }
.product-page .action-btn {
    width: 31px;
    height: 31px;
    border-radius: 8px;
    transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
}
.product-page .action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(36,84,61,.10);
}
.product-page .action-btn.edit {
    border-color: #D3E2F1;
    background: #F0F6FC;
    color: #3974A9;
}
.product-page .action-btn.edit:hover { background: #DFECFA; color: #245B8B; }
.product-page .action-btn.delete {
    border-color: #F0D8D3;
    background: #FFF4F1;
    color: #C05245;
}
.product-page .action-btn.delete:hover { background: #FDE8E3; color: #A9362B; }
.product-page .table-bottom {
    padding: 13px 18px;
    background: #F6F9F5;
    border-top-color: #DFE9DF;
}
.product-page .table-count { color: #75877A; }
.product-page .pagination-wrapper nav span,
.product-page .pagination-wrapper nav a {
    border-color: #DCE5DC;
    border-radius: 7px;
}
.product-page .pagination-wrapper nav span[aria-current="page"] {
    border-color: #24543D;
    background: #24543D;
}
.product-page .empty-icon {
    width: 50px;
    height: 50px;
    border: 1px solid #D4E5D6;
    border-radius: 14px;
    background: linear-gradient(145deg,#EDF6EE,#DCEBDD);
    color: #2D6845;
}
.product-page .empty-state strong { color: #294B35; }

.product-page .alert-success,
.product-page .alert-error {
    padding: 12px 15px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(24,59,43,.045);
    animation: pscDashboardNotice .3s ease both;
}
.product-page .alert-success {
    border-color: #C9E4CF;
    background: #ECF7EE;
    color: #286641;
}
.product-page .alert-error {
    border-color: #F0C9C3;
    background: #FFF1EF;
    color: #A94438;
}

/* Modal konsisten dengan warna utama dashboard */
.modal-overlay {
    background: rgba(18,43,29,.58);
    backdrop-filter: blur(7px);
}
.product-modal {
    overflow: hidden auto;
    border: 1px solid #DCE7DD;
    border-radius: 16px;
    box-shadow: 0 24px 70px rgba(16,43,28,.24);
    animation: pscDashboardModal .26s cubic-bezier(.2,.8,.2,1) both;
}
.modal-header {
    background: linear-gradient(115deg,#FFFFFF,#F0F6EF);
    border-bottom-color: #DFE9DF;
}
.modal-header h3 { color: #214A32; }
.modal-close {
    border: 1px solid #E0E9E0;
    border-radius: 8px;
    transition: transform .2s ease, background .2s ease;
}
.modal-close:hover {
    transform: rotate(90deg);
    background: #E8F0E8;
}
.form-control {
    min-height: 40px;
    border-radius: 8px;
    border-color: #D9E5DA;
    background: #FAFCF9;
}
textarea.form-control { min-height: 78px; }
.btn-cancel, .btn-save { min-height: 38px; border-radius: 8px; }
.btn-save {
    border-color: #24543D !important;
    background: linear-gradient(135deg,#2D694A,#183B2B) !important;
    box-shadow: 0 4px 10px rgba(36,84,61,.16);
    transition: transform .2s ease, box-shadow .2s ease;
}
.btn-save:hover {
    transform: translateY(-1px);
    box-shadow: 0 7px 15px rgba(36,84,61,.21);
}
@keyframes pscDashboardEnter {
    from { opacity: 0; transform: translateY(9px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes pscDashboardRow {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes pscDashboardModal {
    from { opacity: 0; transform: translateY(13px) scale(.985); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes pscDashboardNotice {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}
@media (max-width: 600px) {
    .product-page { padding: 8px; border-radius: 12px; }
    .product-page .table-toolbar { padding: 13px; }
    .product-page .summary-item { min-height: 34px; padding: 5px 8px; }
}
@media (prefers-reduced-motion: reduce) {
    .product-page *, .product-page *::before, .product-page *::after,
    .modal-overlay *, .modal-overlay *::before, .modal-overlay *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}



/* INVESTOR DASHBOARD COLOR OVERRIDE — warna saja, ukuran dan struktur tetap */
.product-page {
    --green: #24543D;
    --green-dark: #193F2D;
    --text: #26323A;
    --muted: #829087;
    --border: #DCE7DE;
    color: var(--text);
}
.product-page .table-container {
    background: #193F2D;
    border-color: rgba(169,189,169,.28);
    box-shadow: 0 8px 22px rgba(25,63,45,.13);
}
.product-page .table-toolbar {
    background: linear-gradient(145deg,#193F2D 0%,#24543D 62%,#1D4934 100%);
    border-bottom-color: rgba(221,248,229,.16);
}
.product-page .table-icon { background: rgba(221,248,229,.13); color: #B9F5D0; }
.product-page .toolbar-title { color: #F0FAF2; }
.product-page .toolbar-subtitle { color: #B8D0BF; }
.product-page .summary-item {
    background: rgba(238,249,241,.08);
    border-color: rgba(221,248,229,.17);
}
.product-page .summary-label { color: #C2D9C9; }
.product-page .summary-value { color: #E8F8EC; }
.product-page .summary-item:first-child .summary-label { color: #A9D8F1; }
.product-page .summary-item:first-child .summary-value { color: #B8E5FA; }
.product-page .summary-item.active .summary-label,
.product-page .summary-item.active .summary-value { color: #9CE8B8; }
.product-page .summary-item.inactive .summary-label,
.product-page .summary-item.inactive .summary-value { color: #FFD39A; }
.product-page .search-input,
.product-page .category-select {
    background: rgba(238,249,241,.10);
    border-color: rgba(221,248,229,.24);
    color: #F0FAF2;
}
.product-page .search-input::placeholder { color: #B8D0BF; }
.product-page .search-box svg { stroke: #B8D0BF; }
.product-page .search-input:focus,
.product-page .category-select:focus {
    background: rgba(255,255,255,.16);
    border-color: #91D9A9;
    box-shadow: 0 0 0 3px rgba(145,217,169,.13);
}
.product-page .category-select option { background: #193F2D; color: #F0FAF2; }
.product-page .btn-search { background: rgba(221,248,229,.14); color: #D9F5E2; }
.product-page .btn-search:hover { background: rgba(221,248,229,.23); }
.product-page .btn-add,
.product-page .btn-save { background: linear-gradient(135deg,#78D9A0,#42B879); color: #123B28; }
.product-page .btn-add:hover,
.product-page .btn-save:hover { background: linear-gradient(135deg,#A9F0C5,#69CE91); }
.product-page .product-table thead th {
    background: #24543D;
    border-bottom-color: rgba(221,248,229,.18);
    color: #B9DCC3;
}
.product-page .product-table tbody tr,
.product-page .product-table tbody tr:nth-child(even) { background: #F8FBF7; }
.product-page .product-table tbody tr:hover { background: #EAF4ED; }
.product-page .product-table tbody td { border-bottom-color: #E3ECE4; color: #43594B; }
.product-page .number-cell { color: #82998A !important; }
.product-page .status-label.active { background: #DDF5E5; color: #167545; }
.product-page .status-label.inactive { background: #FFF0DD; color: #A96A2D; }
.product-page .action-btn.edit { background: #E5F1F8; color: #397FA0; }
.product-page .action-btn.delete { background: #FFF0EC; color: #C16D58; }
.product-page .action-btn.edit:hover { background: #CFE6F3; color: #245B7A; }
.product-page .action-btn.delete:hover { background: #FDE0D8; color: #A94737; }
.product-page .product-modal { background: #F8FBF7; border-color: #DCE7DE; }
.product-page .modal-header { background: linear-gradient(145deg,#193F2D,#24543D); border-bottom-color: rgba(221,248,229,.16); }
.product-page .modal-header h3 { color: #F0FAF2; }
.product-page .modal-header p { color: #C2D9C9; }
.product-page .modal-close { background: rgba(238,249,241,.12); color: #E8F8EC; }
.product-page .modal-close:hover { background: rgba(238,249,241,.22); }
.product-page .modal-body { background: #F8FBF7; }
.product-page .modal-footer { background: #F1F6F0; border-top-color: #E0E9E0; }
.product-page .btn-cancel { background: #E8EEE8; color: #52675A; }
.product-page .btn-cancel:hover { background: #DCE7DD; }
.product-page .empty-icon { background: #E5F2E8; color: #24543D; }



/* FINAL POLISH: Investor Dashboard palette, without changing layout or components */
.product-page .menu-summary .summary-item {
    background: #214B36 !important;
    border: 1px solid rgba(211,244,220,.24) !important;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.035);
}
.product-page .menu-summary .summary-item:first-child {
    background: rgba(102,190,225,.15) !important;
    border-color: rgba(130,207,237,.38) !important;
}
.product-page .menu-summary .summary-item:first-child .summary-label { color: #B9E9FA !important; }
.product-page .menu-summary .summary-item:first-child .summary-value { color: #E2F7FF !important; }
.product-page .menu-summary .summary-item.active {
    background: rgba(103,223,160,.15) !important;
    border-color: rgba(103,223,160,.38) !important;
}
.product-page .menu-summary .summary-item.active .summary-label { color: #A9F0C4 !important; }
.product-page .menu-summary .summary-item.active .summary-value { color: #D8FBE4 !important; }
.product-page .menu-summary .summary-item.inactive {
    background: rgba(255,190,112,.15) !important;
    border-color: rgba(255,190,112,.38) !important;
}
.product-page .menu-summary .summary-item.inactive .summary-label { color: #FFD39A !important; }
.product-page .menu-summary .summary-item.inactive .summary-value { color: #FFF0D5 !important; }

/* Daftar menu: dark investor surface instead of plain white rows */
.product-page .table-scroll { background: #173B2B; }
.product-page .product-table thead th {
    background: #24543D !important;
    color: #B9F0CA !important;
    border-bottom-color: rgba(210,244,220,.20) !important;
}
.product-page .product-table tbody tr,
.product-page .product-table tbody tr:nth-child(even) {
    background: #193F2E !important;
}
.product-page .product-table tbody tr:nth-child(even) { background: #1D4733 !important; }
.product-page .product-table tbody tr:hover { background: #28583F !important; }
.product-page .product-table tbody td {
    color: #D5E8DA !important;
    border-bottom-color: rgba(207,237,215,.13) !important;
}
.product-page .number-cell { color: #9BBBA4 !important; }
.product-page .product-name { color: #F0FAF2 !important; }
.product-page .product-description { color: #B2CBBB !important; }
.product-page .product-avatar {
    background: linear-gradient(145deg,#315F45,#244B36) !important;
    border-color: rgba(174,229,188,.30) !important;
    color: #C8F4D4 !important;
}
.product-page .category-label {
    background: rgba(85,214,232,.13) !important;
    border-color: rgba(85,214,232,.27) !important;
    color: #A9EAF2 !important;
}
.product-page .price-value { color: #9CE8B8 !important; }
.product-page .status-label.active {
    background: rgba(103,223,160,.17) !important;
    color: #A9F0C4 !important;
}
.product-page .status-label.inactive {
    background: rgba(255,190,112,.17) !important;
    color: #FFD39A !important;
}
.product-page .date-value { color: #B8CCBE !important; }
.product-page .action-btn.edit {
    background: rgba(102,190,225,.14) !important;
    border-color: rgba(130,207,237,.25) !important;
    color: #A9DFF3 !important;
}
.product-page .action-btn.delete {
    background: rgba(240,154,120,.13) !important;
    border-color: rgba(240,154,120,.25) !important;
    color: #FFC0A3 !important;
}
.product-page .action-btn.edit:hover { background: rgba(102,190,225,.25) !important; }
.product-page .action-btn.delete:hover { background: rgba(240,154,120,.25) !important; }
.product-page .table-bottom {
    background: #193F2E !important;
    border-top-color: rgba(207,237,215,.15) !important;
}
.product-page .table-count { color: #B8CCBE !important; }
.product-page .pagination-wrapper nav span,
.product-page .pagination-wrapper nav a {
    background: #214B36;
    border-color: rgba(207,237,215,.20);
    color: #D5E8DA;
}
.product-page .pagination-wrapper nav span[aria-current="page"] {
    background: #78D9A0;
    border-color: #78D9A0;
    color: #123B28;
}
.product-page .pagination-wrapper nav a:hover { background: #2D6246; color: #F0FAF2; }
.product-page .empty-state { background: #193F2E !important; }
.product-page .empty-state strong { color: #F0FAF2 !important; }
.product-page .empty-state span { color: #B8CCBE !important; }

/* Toast sukses: fixed overlay, tidak mengambil ruang layout, hilang otomatis */
.product-page .alert-success {
    position: fixed !important;
    top: 22px !important;
    right: 24px !important;
    z-index: 10050 !important;
    width: max-content;
    max-width: min(420px, calc(100vw - 32px));
    margin: 0 !important;
    padding: 11px 16px !important;
    border: 1px solid rgba(120,230,169,.42) !important;
    border-radius: 9px !important;
    background: #173F2C !important;
    color: #D8FBE4 !important;
    box-shadow: 0 12px 30px rgba(10,35,22,.28) !important;
    animation: sikapToastIn .28s ease both;
    transition: opacity .3s ease, transform .3s ease;
}
.product-page .alert-success.toast-hide {
    opacity: 0;
    transform: translateY(-8px);
    pointer-events: none;
}
@keyframes sikapToastIn {
    from { opacity: 0; transform: translateY(-8px); }
    to { opacity: 1; transform: translateY(0); }
}



/* =====================================================
   FINAL FIX — HARGA & PEMANFAATAN RUANG HALAMAN
   Override ini khusus tampilan; fungsi dan struktur tetap.
===================================================== */

/* Harga: badge mint solid dengan kontras tinggi di atas tabel hijau */
.product-page .product-table tbody td .price-value {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    min-height: 30px;
    padding: 6px 11px !important;
    border: 1px solid #8DE0AD !important;
    border-radius: 7px !important;
    background: #C9F5D8 !important;
    color: #145B35 !important;
    font-size: 11px;
    font-weight: 850;
    line-height: 1.2;
    white-space: nowrap;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.65),
                0 2px 5px rgba(0,0,0,.08);
}

/* Lebarkan dan tinggikan area daftar agar mengisi ruang kerja */
.product-page {
    width: 100%;
    min-height: calc(100vh - 100px);
    display: flex;
    flex-direction: column;
}

.product-page .table-container {
    width: 100%;
    flex: 1 1 auto;
    min-height: calc(100vh - 190px);
    display: flex;
    flex-direction: column;
}

.product-page .table-scroll {
    width: 100%;
    flex: 1 1 auto;
    min-height: 300px;
    overflow-x: auto;
    overflow-y: auto;
}

.product-page .product-table {
    width: 100%;
    min-width: 760px;
    table-layout: fixed;
}

/* Distribusi lebar kolom supaya tidak menumpuk di satu sisi */
.product-page .product-table th:nth-child(1),
.product-page .product-table td:nth-child(1) { width: 6%; }

.product-page .product-table th:nth-child(2),
.product-page .product-table td:nth-child(2) { width: 29%; }

.product-page .product-table th:nth-child(3),
.product-page .product-table td:nth-child(3) { width: 15%; }

.product-page .product-table th:nth-child(4),
.product-page .product-table td:nth-child(4) { width: 15%; }

.product-page .product-table th:nth-child(5),
.product-page .product-table td:nth-child(5) { width: 11%; }

.product-page .product-table th:nth-child(6),
.product-page .product-table td:nth-child(6) { width: 14%; }

.product-page .product-table th:nth-child(7),
.product-page .product-table td:nth-child(7) { width: 10%; }

.product-page .product-table tbody td {
    padding-top: 15px;
    padding-bottom: 15px;
}

.product-page .product-name,
.product-page .product-description {
    max-width: 100%;
}

.product-page .table-bottom {
    flex: 0 0 auto;
}

@media (min-width: 1400px) {
    .product-page { padding: 20px; }
    .product-page .table-toolbar { padding: 19px 22px; }
    .product-page .product-table thead th {
        padding-top: 16px;
        padding-bottom: 16px;
        font-size: 10px;
    }
    .product-page .product-table tbody td {
        padding-top: 17px;
        padding-bottom: 17px;
        font-size: 12px;
    }
    .product-page .product-name { font-size: 12px; }
    .product-page .price-value { font-size: 12px; }
}

@media (max-width: 850px) {
    .product-page {
        min-height: auto;
    }
    .product-page .table-container {
        min-height: auto;
    }
    .product-page .table-scroll {
        min-height: 0;
    }
    .product-page .product-table {
        table-layout: auto;
    }
}

@media (max-width: 600px) {
    .product-page { padding: 8px; }
    .product-page .product-table tbody td {
        padding-top: 11px;
        padding-bottom: 11px;
    }
}



/* =====================================================
   FINAL PENYESUAIAN — UKURAN LEBIH RINGKAS & AREA TABEL MAKSIMAL
   Hanya CSS; struktur, route, form, dan JavaScript tidak diubah.
===================================================== */

/* Hilangkan ruang luar yang tidak diperlukan pada area halaman */
.product-page {
    width: 100%;
    min-height: calc(100vh - 112px);
    padding: 0 !important;
    margin: 0 !important;
    border-radius: 0 !important;
    background: transparent !important;
    display: flex;
    flex-direction: column;
    gap: 0;
}

/* Panel tabel melebar penuh mengikuti area layout utama */
.product-page .table-container {
    width: 100%;
    max-width: none;
    min-width: 0;
    min-height: calc(100vh - 112px);
    margin: 0 !important;
    border-radius: 10px;
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
}

/* Ringkas bagian toolbar agar ruang lebih banyak untuk daftar */
.product-page .table-toolbar {
    padding: 10px 13px !important;
    gap: 8px;
}

.product-page .table-icon {
    width: 30px;
    height: 30px;
    border-radius: 7px;
}

.product-page .table-icon svg {
    width: 14px;
    height: 14px;
}

.product-page .toolbar-title {
    font-size: 12px;
}

.product-page .toolbar-subtitle {
    margin-top: 2px;
    font-size: 9px;
}

.product-page .summary-item {
    min-height: 29px;
    gap: 5px;
    padding: 4px 7px;
    border-radius: 6px;
}

.product-page .summary-label {
    font-size: 8px;
}

.product-page .summary-value {
    font-size: 9px;
}

.product-page .search-input,
.product-page .category-select,
.product-page .btn-search,
.product-page .btn-add {
    height: 31px;
    font-size: 10px;
}

/* Tabel memakai seluruh lebar panel tanpa ruang kosong kanan-kiri */
.product-page .table-scroll {
    width: 100%;
    min-width: 0;
    flex: 1 1 auto;
    overflow: auto;
    background: #173B2B;
}

.product-page .product-table {
    width: 100%;
    min-width: 760px;
    table-layout: fixed;
    border-collapse: separate;
    border-spacing: 0;
}

/* Ukuran header dan isi sedikit diperkecil agar lebih banyak baris terlihat */
.product-page .product-table thead th {
    padding: 9px 10px !important;
    font-size: 9px;
    line-height: 1.25;
}

.product-page .product-table tbody td {
    padding: 7px 10px !important;
    font-size: 10px;
    line-height: 1.3;
}

.product-page .product-table .number-cell {
    font-size: 9px !important;
}

.product-page .product-info {
    min-width: 0;
    gap: 7px;
}

.product-page .product-avatar {
    width: 29px;
    height: 29px;
    flex: 0 0 29px;
    border-radius: 7px;
    font-size: 11px;
}

.product-page .product-name {
    max-width: 100%;
    font-size: 10px;
    line-height: 1.25;
}

.product-page .product-description {
    max-width: 100%;
    margin-top: 2px;
    font-size: 9px;
    line-height: 1.2;
}

.product-page .category-label,
.product-page .status-label {
    padding: 3px 6px;
    font-size: 9px;
}

.product-page .price-value {
    min-height: 24px;
    padding: 4px 7px !important;
    font-size: 10px;
}

.product-page .date-value {
    font-size: 9px;
}

.product-page .action-group {
    gap: 4px;
}

.product-page .action-btn {
    width: 25px;
    height: 25px;
    border-radius: 6px;
}

.product-page .action-btn svg {
    width: 12px;
    height: 12px;
}

/* Proporsi kolom disesuaikan agar area tabel terpakai seimbang */
.product-page .product-table th:nth-child(1),
.product-page .product-table td:nth-child(1) { width: 5%; }

.product-page .product-table th:nth-child(2),
.product-page .product-table td:nth-child(2) { width: 27%; }

.product-page .product-table th:nth-child(3),
.product-page .product-table td:nth-child(3) { width: 14%; }

.product-page .product-table th:nth-child(4),
.product-page .product-table td:nth-child(4) { width: 16%; }

.product-page .product-table th:nth-child(5),
.product-page .product-table td:nth-child(5) { width: 12%; }

.product-page .product-table th:nth-child(6),
.product-page .product-table td:nth-child(6) { width: 15%; }

.product-page .product-table th:nth-child(7),
.product-page .product-table td:nth-child(7) { width: 11%; }

/* Footer tabel juga dibuat lebih ringkas */
.product-page .table-bottom {
    min-height: 42px;
    padding: 7px 12px !important;
    gap: 8px;
}

.product-page .table-count {
    font-size: 9px;
}

.product-page .pagination-wrapper nav {
    gap: 3px;
}

.product-page .pagination-wrapper nav span,
.product-page .pagination-wrapper nav a {
    min-width: 24px;
    height: 24px;
    padding: 0 6px;
    font-size: 9px;
}

/* Layar lebar: tetap rapat dan gunakan lebar area sepenuhnya */
@media (min-width: 1400px) {
    .product-page {
        padding: 0 !important;
    }

    .product-page .table-container {
        min-height: calc(100vh - 112px);
    }

    .product-page .table-toolbar {
        padding: 11px 15px !important;
    }

    .product-page .product-table thead th {
        padding: 9px 11px !important;
    }

    .product-page .product-table tbody td {
        padding: 8px 11px !important;
    }
}

/* Layar kecil: pertahankan tabel dapat digeser horizontal */
@media (max-width: 850px) {
    .product-page,
    .product-page .table-container {
        min-height: auto;
    }

    .product-page .table-scroll {
        min-height: 0;
    }

    .product-page .product-table {
        min-width: 760px;
        table-layout: auto;
    }
}

@media (max-width: 600px) {
    .product-page .table-toolbar {
        padding: 9px !important;
    }

    .product-page .table-bottom {
        padding: 7px 9px !important;
    }
}



/* Perbaikan pagination: gunakan keterangan Indonesia dan warna yang jelas */
.product-page .pagination-wrapper nav > div:first-child,
.product-page .pagination-wrapper nav > div:last-child > div:first-child {
    display: none !important;
}

.product-page .pagination-wrapper nav {
    display: flex !important;
    align-items: center;
    justify-content: flex-end;
    gap: 5px;
}

.product-page .pagination-wrapper nav a,
.product-page .pagination-wrapper nav span {
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    min-width: 30px !important;
    height: 30px !important;
    padding: 0 9px !important;
    border: 1px solid #A9BDA9 !important;
    border-radius: 6px !important;
    background: #FFFFFF !important;
    color: #24543D !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    opacity: 1 !important;
}

.product-page .pagination-wrapper nav span[aria-current="page"] {
    border-color: #24543D !important;
    background: #24543D !important;
    color: #FFFFFF !important;
}

.product-page .pagination-wrapper nav a:hover {
    border-color: #24543D !important;
    background: #E8F0E9 !important;
    color: #183D2B !important;
}

.product-page .pagination-wrapper nav svg {
    width: 14px !important;
    height: 14px !important;
    color: #24543D !important;
    stroke: currentColor !important;
}

/* =====================================================
   MOBILE CARD VIEW — KHUSUS LAYAR HP (MAX 700PX)
   Menghilangkan horizontal scroll pada tabel Data Menu
   tanpa mengubah tampilan desktop.
===================================================== */
@media (max-width: 700px) {
    .product-page .table-scroll {
        overflow-x: visible !important;
        padding: 10px !important;
    }

    .product-page .product-table {
        min-width: 0 !important;
        width: 100% !important;
        display: block !important;
    }

    .product-page .product-table thead {
        display: none !important;
    }

    .product-page .product-table tbody {
        display: flex !important;
        flex-direction: column !important;
        gap: 10px !important;
        width: 100% !important;
    }

    .product-page .product-table tbody tr {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 8px 10px !important;
        padding: 13px !important;
        border: 1px solid rgba(207, 237, 215, .20) !important;
        border-radius: 12px !important;
        background: #1D4733 !important;
        box-shadow: 0 4px 12px rgba(10, 30, 20, .18) !important;
    }

    .product-page .product-table tbody td {
        display: block !important;
        width: auto !important;
        padding: 0 !important;
        border: 0 !important;
    }

    /* Sembunyikan kolom No. di mode kartu HP */
    .product-page .product-table tbody td.number-cell {
        display: none !important;
    }

    /* Nama Menu & Avatar full width di baris paling atas */
    .product-page .product-table tbody td:nth-child(2) {
        width: 100% !important;
        padding-bottom: 9px !important;
        border-bottom: 1px solid rgba(207, 237, 215, .14) !important;
    }

    .product-page .product-name {
        font-size: 13px !important;
        white-space: normal !important;
    }

    .product-page .product-description {
        white-space: normal !important;
    }

    /* Baris bawah: Kategori, Harga, Status, Tanggal & Aksi tertata rapi */
    .product-page .product-table tbody td:nth-child(3) {
        order: 2;
    }

    .product-page .product-table tbody td:nth-child(4) {
        order: 1;
    }

    .product-page .product-table tbody td:nth-child(5) {
        order: 3;
    }

    .product-page .product-table tbody td:nth-child(6) {
        order: 4;
        width: 100% !important;
        padding-top: 4px !important;
    }

    .product-page .product-table tbody td:nth-child(7) {
        order: 5;
        width: 100% !important;
        padding-top: 9px !important;
        border-top: 1px solid rgba(207, 237, 215, .14) !important;
    }

    .product-page .action-group {
        width: 100% !important;
        gap: 8px !important;
    }

    .product-page .action-group form {
        flex: 1 1 0 !important;
    }

    .product-page .action-btn {
        flex: 1 1 0 !important;
        width: 100% !important;
        height: 36px !important;
        border-radius: 8px !important;
    }

    /* Empty state tetap full width dan rapi di tengah */
    .product-page .product-table tbody td.empty-state {
        width: 100% !important;
        padding: 32px 14px !important;
    }
}

</style>


<div class="product-page">

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <strong>Data belum berhasil disimpan.</strong>
            <ul style="padding-left:18px; margin:7px 0 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <section class="table-container">

        <div class="table-toolbar">

            <div class="toolbar-left">

                <div class="table-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <path d="M3 10h18M9 10v10M15 10v10"/>
                    </svg>
                </div>

                <div>
                    <h2 class="toolbar-title">Data Menu</h2>
                    <p class="toolbar-subtitle">Daftar menu PSC Coffee</p>
                </div>

            </div>


            <div class="toolbar-right">

                {{-- MINI INFORMASI JUMLAH MENU --}}

                <div class="menu-summary">

                    <div class="summary-item">
                        <span class="summary-label">Total</span>
                        <span class="summary-value">{{ $totalMenu }}</span>
                    </div>

                    <div class="summary-item active">
                        <span class="summary-label">Aktif</span>
                        <span class="summary-value">{{ $menuAktif }}</span>
                    </div>

                    <div class="summary-item inactive">
                        <span class="summary-label">Tidak Aktif</span>
                        <span class="summary-value">{{ $menuTidakAktif }}</span>
                    </div>

                </div>


                {{-- SEARCH AND FILTER --}}

                <form
                    action="{{ route('produk.index') }}"
                    method="GET"
                    class="filter-form"
                >

                    <div class="search-box">

                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m16 16 4 4"/>
                        </svg>

                        <input
                            type="text"
                            name="search"
                            class="search-input"
                            placeholder="Cari nama menu..."
                            value="{{ request('search') }}"
                        >

                    </div>


                    <select name="kategori" class="category-select">

                        <option value="">Semua Kategori</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category }}"
                                {{ request('kategori') == $category ? 'selected' : '' }}
                            >
                                {{ $category }}
                            </option>
                        @endforeach

                    </select>


                    <button type="submit" class="btn-search">
                        Cari
                    </button>

                </form>


                <button
                    type="button"
                    class="btn-add"
                    onclick="openAddModal()"
                >
                    <svg viewBox="0 0 24 24">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Tambah Menu
                </button>

            </div>

        </div>


        <div class="table-scroll">

            <table class="product-table">

                <thead>
                    <tr>
                        <th width="48">No.</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga Jual</th>
                        <th>Status</th>
                        <th>Tanggal Ditambahkan</th>
                        <th width="85">Aksi</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse($menus as $index => $menu)

                        <tr>

                            <td class="number-cell">
                                {{ $menus->firstItem() + $index }}
                            </td>


                            <td>
                                <div class="product-info">

                                    <div class="product-avatar" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" focusable="false">
                                            <rect x="4" y="4" width="7" height="7" rx="1.8"/>
                                            <rect x="13" y="4" width="7" height="7" rx="1.8"/>
                                            <rect x="4" y="13" width="7" height="7" rx="1.8"/>
                                            <rect x="13" y="13" width="7" height="7" rx="1.8"/>
                                        </svg>
                                    </div>

                                    <div class="product-detail">

                                        <span class="product-name">
                                            {{ $menu->nama_menu }}
                                        </span>

                                        @if($menu->deskripsi)
                                            <span class="product-description">
                                                {{ $menu->deskripsi }}
                                            </span>
                                        @endif

                                    </div>

                                </div>
                            </td>


                            <td>
                                <span class="category-label">
                                    {{ $menu->kategori }}
                                </span>
                            </td>


                            <td>
                                <span class="price-value">
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </span>
                            </td>


                            <td>
                                @if($menu->status)
                                    <span class="status-label active">Aktif</span>
                                @else
                                    <span class="status-label inactive">Tidak Aktif</span>
                                @endif
                            </td>


                            <td>
                                <span class="date-value">
                                    {{ $menu->created_at?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                                </span>
                            </td>


                            <td>
                                <div class="action-group">

                                    <button
                                        type="button"
                                        class="action-btn edit js-edit-menu"
                                        title="Edit Menu"
                                        data-action="{{ route('produk.update', $menu->id) }}"
                                        data-nama="{{ $menu->nama_menu }}"
                                        data-kategori="{{ $menu->kategori }}"
                                        data-harga="{{ $menu->harga }}"
                                        data-deskripsi="{{ $menu->deskripsi }}"
                                        data-status="{{ $menu->status ? '1' : '0' }}"
                                    >
                                        <svg viewBox="0 0 24 24">
                                            <path d="m15 5 4 4"/>
                                            <path d="M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/>
                                        </svg>
                                    </button>


                                    <form
                                        action="{{ route('produk.destroy', $menu->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="action-btn delete"
                                            title="Hapus Menu"
                                        >
                                            <svg viewBox="0 0 24 24">
                                                <path d="M3 6h18"/>
                                                <path d="M8 6V4h8v2"/>
                                                <path d="m19 6-1 14H6L5 6"/>
                                                <path d="M10 11v5M14 11v5"/>
                                            </svg>
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty-state">
                                <div class="empty-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/>
                                        <rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/>
                                        <rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/>
                                        <rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>
                                    </svg>
                                </div>
                                <strong>Belum ada data menu</strong>
                                <span>
                                    Data menu belum tersedia. Silakan tambahkan menu baru.
                                </span>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <div class="table-bottom">

            <div class="table-count">
                Menampilkan
                {{ $menus->firstItem() ?? 0 }}
- {{ $menus->lastItem() ?? 0 }}
                dari {{ $menus->total() }} menu
            </div>

            <div class="pagination-wrapper">
                {{ $menus->links() }}
            </div>

        </div>

    </section>

</div>


{{-- MODAL TAMBAH MENU --}}

<div class="modal-overlay" id="addModal">

    <div class="product-modal">

        <div class="modal-header">

            <div>
                <h3>Tambah Menu Baru</h3>
                <p>Masukkan informasi menu yang akan ditambahkan.</p>
            </div>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('addModal')"
            >
                ×
            </button>

        </div>


        <form action="{{ route('produk.store') }}" method="POST">

            @csrf

            <div class="modal-body">

                <div class="form-group">
                    <label>Nama Menu *</label>

                    <input
                        type="text"
                        name="nama_menu"
                        class="form-control"
                        placeholder="Contoh: Kopi Susu"
                        maxlength="255"
                        required
                    >
                </div>


                <div class="form-row">

                    <div class="form-group">
                        <label>Kategori *</label>

                        <input
                            type="text"
                            name="kategori"
                            class="form-control"
                            placeholder="Contoh: Coffee"
                            list="kategoriList"
                            maxlength="100"
                            required
                        >

                        <datalist id="kategoriList">
                            @foreach($categories as $category)
                                <option value="{{ $category }}">
                            @endforeach
                        </datalist>
                    </div>


                    <div class="form-group">
                        <label>Harga Jual *</label>

                        <input
                            type="number"
                            name="harga"
                            class="form-control"
                            placeholder="Contoh: 18000"
                            min="0"
                            step="0.01"
                            required
                        >
                    </div>

                </div>


                <div class="form-group">
                    <label>Deskripsi Menu</label>

                    <textarea
                        name="deskripsi"
                        class="form-control"
                        placeholder="Tuliskan deskripsi singkat menu..."
                    ></textarea>
                </div>


                <div class="form-group">
                    <label class="status-checkbox">
                        <input
                            type="checkbox"
                            name="status"
                            value="1"
                            checked
                        >
                        Menu Aktif / Tersedia
                    </label>
                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-cancel"
                    onclick="closeModal('addModal')"
                >
                    Batal
                </button>

                <button type="submit" class="btn-save">
                    Simpan Menu
                </button>

            </div>

        </form>

    </div>

</div>


{{-- MODAL EDIT MENU --}}

<div class="modal-overlay" id="editModal">

    <div class="product-modal">

        <div class="modal-header">

            <div>
                <h3>Edit Menu</h3>
                <p>Perbarui informasi menu PSC Coffee.</p>
            </div>

            <button
                type="button"
                class="modal-close"
                onclick="closeModal('editModal')"
            >
                ×
            </button>

        </div>


        <form id="editForm" method="POST">

            @csrf
            @method('PUT')

            <div class="modal-body">

                <div class="form-group">
                    <label>Nama Menu *</label>

                    <input
                        type="text"
                        name="nama_menu"
                        id="editNama"
                        class="form-control"
                        maxlength="255"
                        required
                    >
                </div>


                <div class="form-row">

                    <div class="form-group">
                        <label>Kategori *</label>

                        <input
                            type="text"
                            name="kategori"
                            id="editKategori"
                            class="form-control"
                            list="kategoriList"
                            maxlength="100"
                            required
                        >
                    </div>


                    <div class="form-group">
                        <label>Harga Jual *</label>

                        <input
                            type="number"
                            name="harga"
                            id="editHarga"
                            class="form-control"
                            min="0"
                            step="0.01"
                            required
                        >
                    </div>

                </div>


                <div class="form-group">
                    <label>Deskripsi Menu</label>

                    <textarea
                        name="deskripsi"
                        id="editDeskripsi"
                        class="form-control"
                    ></textarea>
                </div>


                <div class="form-group">
                    <label class="status-checkbox">
                        <input
                            type="checkbox"
                            name="status"
                            id="editStatus"
                            value="1"
                        >
                        Menu Aktif / Tersedia
                    </label>
                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-cancel"
                    onclick="closeModal('editModal')"
                >
                    Batal
                </button>

                <button type="submit" class="btn-save">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>


<script>
'use strict';

function openAddModal() {
    document.getElementById('addModal').classList.add('show');
}

function closeModal(id) {
    const modal = document.getElementById(id);

    if (modal) {
        modal.classList.remove('show');
    }
}

function openEditModal(button) {

    const form = document.getElementById('editForm');

    form.action = button.dataset.action;

    document.getElementById('editNama').value =
        button.dataset.nama || '';

    document.getElementById('editKategori').value =
        button.dataset.kategori || '';

    document.getElementById('editHarga').value =
        button.dataset.harga || '';

    document.getElementById('editDeskripsi').value =
        button.dataset.deskripsi || '';

    document.getElementById('editStatus').checked =
        button.dataset.status === '1';

    document.getElementById('editModal').classList.add('show');
}

document.querySelectorAll('.js-edit-menu').forEach(function(button) {
    button.addEventListener('click', function() {
        openEditModal(this);
    });
});

document.querySelectorAll('.modal-overlay').forEach(function(modal) {
    modal.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.classList.remove('show');
        }
    });
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        document.querySelectorAll('.modal-overlay').forEach(function(modal) {
            modal.classList.remove('show');
        });
    }
});


// Success toast: tampil sebentar lalu hilang tanpa mendorong konten halaman.
document.addEventListener('DOMContentLoaded', function () {
    const successToast = document.querySelector('.product-page .alert-success');
    if (successToast) {
        window.setTimeout(function () {
            successToast.classList.add('toast-hide');
            window.setTimeout(function () {
                successToast.remove();
            }, 350);
        }, 3200);
    }
});

</script>

@endsection
