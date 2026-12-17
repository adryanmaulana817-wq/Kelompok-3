@extends('layouts.app')

@section('page_title', 'Pesanan')

@section('content')
<style>
    .orders-page {
        --green: #24543D;
        --green-dark: #193F2D;
        --sage: #A9BDA9;
        --cream: #F5F6F1;
        --ink: #26323A;
        --muted: #849087;
        --line: #E9EDE8;
        --red: #C45D52;
        --yellow: #B88935;
        --blue: #527DA8;
        color: var(--ink);
        font-family: Inter, sans-serif;
        font-size: 13px;
    }

    .orders-page * { box-sizing: border-box; }

    .op-header { display: none; }

    .op-btn {
        border: 0;
        border-radius: 8px;
        padding: 10px 15px;
        font-size: 11px;
        font-weight: 650;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        transition: .18s ease;
        white-space: nowrap;
    }

    .op-btn:hover { transform: translateY(-1px); }
    .op-primary { background: var(--green); color: white; }
    .op-primary:hover { background: var(--green-dark); }
    .op-light { background: #EAF1EA; color: var(--green); }
    .op-outline { background: white; border: 1px solid var(--line); color: var(--ink); }
    .op-danger { background: #FCEFED; color: #A7463D; }

    .op-alert {
        padding: 11px 14px;
        border-radius: 8px;
        background: #FFF0EE;
        color: #A33D32;
        font-size: 12px;
        margin-bottom: 15px;
    }

    /* NOTIFIKASI SUKSES MENGAMBANG */
    .op-toast {
        position: fixed;
        top: 22px;
        right: 22px;
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 10px;
        width: min(360px, calc(100vw - 32px));
        padding: 13px 15px;
        border: 1px solid #CDE5D1;
        border-radius: 11px;
        background: #F0FAF1;
        color: #286B40;
        box-shadow: 0 10px 30px rgba(30, 60, 38, .16);
        font-size: 12px;
        font-weight: 650;
        opacity: 1;
        transform: translateY(0);
        transition: opacity .25s ease, transform .25s ease;
    }

    .op-toast.is-hiding {
        opacity: 0;
        transform: translateY(-8px);
        pointer-events: none;
    }

    .op-toast-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 23px;
        width: 23px;
        height: 23px;
        border-radius: 50%;
        background: #D8F0DC;
        color: #286B40;
        font-size: 14px;
        font-weight: 800;
    }

    .op-toast-message {
        flex: 1;
        line-height: 1.45;
    }

    .op-toast-close {
        border: 0;
        background: transparent;
        color: #52715B;
        padding: 2px 4px;
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
    }

    @media(max-width: 600px) {
        .op-toast { top: 12px; right: 12px; }
    }

    .op-panel {
        background: #FBFCF9;
        border: 1px solid #E1E9DF;
        border-radius: 12px;
        margin-bottom: 17px;
        overflow: hidden;
    }

    .op-panel-head {
        padding: 13px 16px;
        background: #F0F4EE;
        border-bottom: 1px solid #E0E8DE;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .op-panel-head h3 {
        font-size: 13px;
        font-weight: 700;
        margin: 0;
        color: var(--green);
    }

    .op-panel-body {
        padding: 18px;
        background: #FBFCF9;
    }

    /* PILIHAN HARI: RINGKAS SEPERTI TAB SPREADSHEET */
    .op-day-sheet {
        margin-bottom: 13px;
        padding: 5px 0;
        border-bottom: 1px solid #E5EAE3;
        overflow: hidden;
    }

    .op-days {
        display: flex;
        align-items: stretch;
        gap: 4px;
        overflow-x: auto;
        padding: 2px 1px 6px;
        scrollbar-width: thin;
    }

    .op-day {
        display: flex;
        flex: 0 0 auto;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2px;
        min-width: 91px;
        padding: 6px 10px;
        border: 1px solid #E1E8DE;
        border-radius: 6px 6px 3px 3px;
        border-bottom: 2px solid #D5DED2;
        background: #F7F9F5;
        color: #536257;
        text-decoration: none;
        white-space: nowrap;
        text-align: center;
        transition: .15s ease;
    }

    .op-day:hover {
        background: #EEF3EB;
        border-color: #C9D8C5;
    }

    .op-day.active {
        background: #EAF2E8;
        color: var(--green);
        border-color: #B9CFB7;
        border-bottom: 2px solid var(--green);
        font-weight: 750;
    }

    .op-day-name {
        font-size: 10px;
        line-height: 1.2;
        font-weight: 700;
    }

    .op-day small {
        display: block;
        margin: 0;
        font-size: 9px;
        line-height: 1.2;
        color: #849087;
    }

    .op-day.active small { color: #55745A; }

    .op-summary {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 7px;
        margin: 0 0 15px;
    }

    .op-stat {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 6px;
        min-width: 0;
        min-height: 72px;
        padding: 11px 12px;
        border: 1px solid transparent;
        border-radius: 11px;
        box-shadow: 0 2px 7px rgba(31, 62, 43, .045);
        transition: transform .18s ease, box-shadow .18s ease;
        overflow: hidden;
    }

    .op-stat::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: currentColor;
        opacity: .7;
    }

    .op-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 13px rgba(31, 62, 43, .09);
    }

    .op-stat-label {
        font-size: 9px;
        font-weight: 750;
        margin: 0;
        line-height: 1.25;
        letter-spacing: .25px;
        text-transform: uppercase;
        opacity: .82;
    }

    .op-stat-value {
        font-size: 15px;
        line-height: 1.2;
        font-weight: 850;
        letter-spacing: -.35px;
        overflow-wrap: anywhere;
    }

    .op-stat-help { display: none; }

    .stat-total { background: linear-gradient(135deg, #EAF2EC, #F5F8F5); border-color: #D7E6DA; color: #24543D; }
    .stat-sales { background: linear-gradient(135deg, #E5F1E9, #F3F8F3); border-color: #CFE2D4; color: #1F6844; }
    .stat-delivery { background: linear-gradient(135deg, #EAF0F8, #F5F7FB); border-color: #D7E2F0; color: #456D99; }
    .stat-unpaid { background: linear-gradient(135deg, #FBEAE7, #FFF5F2); border-color: #F0D2CC; color: #A7463D; }
    .stat-paid { background: linear-gradient(135deg, #E6F4E9, #F3FAF4); border-color: #CDE6D2; color: #287344; }
    .stat-cash { background: linear-gradient(135deg, #FFF1D8, #FFFAEF); border-color: #F0DFB8; color: #94691F; }
    .stat-qris { background: linear-gradient(135deg, #E6F2F5, #F3F9FA); border-color: #CFE3E8; color: #287184; }

    .op-form { display: none; }
    .op-form.open { display: block; }

    .op-fields {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 13px;
    }

    .op-field label {
        display: block;
        font-size: 11px;
        font-weight: 650;
        margin-bottom: 7px;
        color: #34473A;
    }

    .op-form .op-field input,
    .op-form .op-field textarea,
    .op-form .op-field select {
        width: 100%;
        border: 1px solid #D8E3D6;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 11px;
        min-height: 39px;
        background: #F0F4EE;
        color: var(--ink);
        outline: none;
        transition: .15s;
    }

    .op-form .op-field input:focus,
    .op-form .op-field textarea:focus,
    .op-form .op-field select:focus {
        background: #fff;
        border-color: #6F9B78;
        box-shadow: 0 0 0 3px #6F9B7820;
    }

    .op-menu-section {
        margin-top: 20px;
        background: #F5F7F1;
        border: 1px solid #E4EADF;
        border-radius: 11px;
        padding: 12px;
    }

    .op-category {
        display: flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        margin: 14px 0 9px;
        border-radius: 7px;
        background: #E8EFE5;
        border-left: 3px solid #64866A;
        color: #315B3C;
        font-size: 11px;
        font-weight: 750;
    }

    .op-menu-section .op-category:nth-of-type(2n) {
        background: #F7EEDF;
        border-left-color: #C18B3B;
        color: #89601F;
    }

    .op-menu-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }

    .op-menu {
        position: relative;
        min-height: 66px;
        border: 1px solid #E5DDC9;
        border-radius: 9px;
        background: #FFFDF8;
        text-align: left;
        padding: 11px 12px;
        cursor: pointer;
        transition: .18s;
        box-shadow: 0 1px 3px #57462A0A;
    }

    .op-menu:nth-child(3n+2) { background: #F2F6F0; border-color: #DCE7D8; }
    .op-menu:nth-child(3n) { background: #F7F1E8; border-color: #E9DDC9; }

    .op-menu:hover {
        background: #EAF3E8;
        border-color: #8EAD8D;
        box-shadow: 0 3px 9px #24543D14;
        transform: translateY(-1px);
    }

    .op-menu strong { display: block; font-size: 11px; font-weight: 650; }

    .op-menu span:not(.op-menu-mark) {
        display: block;
        color: #765A27;
        font-size: 10px;
        font-weight: 650;
        margin-top: 6px;
    }

    .op-menu.selected {
        background: #E1F1E4;
        border: 1.5px solid #4F9460;
        box-shadow: inset 0 0 0 1px #4F946022, 0 3px 8px #24543D16;
    }

    .op-menu.selected strong { color: var(--green); padding-right: 54px; }

    .op-menu-mark {
        position: absolute;
        right: 8px;
        top: 8px;
        display: inline-flex;
        align-items: center;
        border-radius: 20px;
        padding: 4px 6px;
        background: #317247;
        color: #fff !important;
        font-size: 8px !important;
        font-weight: 750;
        margin: 0 !important;
    }

    .op-selected {
        border: 1px solid #CFE0CD;
        border-radius: 9px;
        margin-top: 10px;
        overflow: hidden;
        background: #F0F6EF;
    }

    .op-selected-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto auto;
        align-items: center;
        gap: 12px;
        padding: 11px 13px;
        border-bottom: 1px solid #DFE9DC;
        background: #F8FBF6;
        font-size: 11px;
    }

    .op-selected-row:nth-child(even) { background: #EDF4EA; }
    .op-selected-row:last-child { border: 0; }

    .op-qty { display: flex; align-items: center; gap: 8px; }

    .op-qty button {
        width: 25px;
        height: 25px;
        border: 1px solid #C9DCC6;
        background: #E3EEE0;
        border-radius: 6px;
        cursor: pointer;
        color: var(--green);
        font-weight: 800;
    }

    .op-qty button:hover { background: var(--green); color: #fff; }
    .op-qty span { min-width: 15px; text-align: center; }

    .op-remove { border: 0; background: none; color: var(--red); cursor: pointer; font-size: 17px; }

    .op-form-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 16px;
        padding: 12px;
        background: #EEF4EC;
        border: 1px solid #DCE8D8;
        border-radius: 9px;
    }

    .op-total { font-size: 13px; font-weight: 750; color: var(--green); }

    .op-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        margin: 18px 0 12px;
    }

    .op-toolbar h3 { flex: 0 0 auto; font-size: 14px; font-weight: 750; margin: 0; }
    .op-toolbar h3 span { color: #78847B; font-weight: 500; }

    .op-filter-form {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 9px;
        flex-wrap: wrap;
        background: #F4F7F1;
        border: 1px solid #E1E9DE;
        border-radius: 10px;
        padding: 5px;
    }

    .op-search {
        width: 190px;
        border: 1px solid #DCE5D9;
        border-radius: 8px;
        padding: 9px 11px;
        font-size: 11px;
        background: #F4F7F1;
        outline: none;
    }

    .op-search:focus { border-color: var(--sage); }

    .op-status-filters {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 3px;
        border: 1px solid #E2E9E1;
        border-radius: 9px;
        background: #F6F8F4;
    }

    .op-filter {
        border: 0;
        border-radius: 6px;
        background: transparent;
        color: #68756B;
        padding: 8px 10px;
        font: 600 10px Inter, sans-serif;
        white-space: nowrap;
        cursor: pointer;
        transition: .15s;
    }

    .op-filter:hover { background: #EAF0E8; color: var(--green); }
    .op-filter.active { background: var(--green); color: #fff; box-shadow: 0 1px 3px #193F2D24; }
    .op-add-order { padding: 9px 13px; min-height: 34px; }
    .op-add-order span { font-size: 16px; line-height: 10px; }

    .op-cards {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        align-items: start;
    }

    .op-edit {
        margin-top: 9px;
        padding: 10px;
        background: #F0F4FA;
        border: 1px solid #D9E3F0;
        border-radius: 8px;
    }

    .op-edit summary { color: #365D83; font-size: 10px; font-weight: 750; cursor: pointer; }
    .op-edit-form { margin-top: 11px; }
    .op-edit-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
    .op-edit-field { min-width: 0; }
    .op-edit-field.full { grid-column: 1 / -1; }
    .op-edit-field label { display: block; margin-bottom: 5px; color: #40556B; font-size: 9px; font-weight: 700; }

    .op-edit-field input,
    .op-edit-field select,
    .op-edit-field textarea {
        width: 100%;
        min-width: 0;
        padding: 8px;
        border: 1px solid #D5DFEA;
        border-radius: 6px;
        background: #fff;
        color: var(--ink);
        font: 10px Inter, sans-serif;
    }

    .op-edit-item { margin-top: 8px; padding: 8px; border: 1px solid #D5DFEA; border-radius: 7px; background: #fff; }
    .op-edit-item-main { display: grid; grid-template-columns: minmax(0,1fr) 62px; gap: 7px; }

    .op-edit-item select,
    .op-edit-item input {
        width: 100%;
        min-width: 0;
        padding: 8px;
        border: 1px solid #D5DFEA;
        border-radius: 6px;
        background: #fff;
        font-size: 10px;
    }

    .op-edit-payment-row {
        display: grid;
        grid-template-columns: minmax(0,1fr) minmax(0,1fr) auto;
        gap: 7px;
        align-items: end;
        margin-top: 8px;
    }

    .op-edit-payment-row label { display: block; color: #40556B; font-size: 9px; font-weight: 700; }
    .op-edit-payment-row input, .op-edit-payment-row select { display: block; margin-top: 4px; }

    .op-edit-remove {
        border: 0;
        border-radius: 6px;
        padding: 8px;
        background: #FCEFED;
        color: #A7463D;
        font-size: 9px;
        cursor: pointer;
    }

    .op-edit-hint { display: block; margin-top: 8px; color: #526A83; font-size: 9px; line-height: 1.5; }
    .op-edit-actions { display: flex; gap: 7px; margin-top: 10px; }
    .op-edit-actions .op-btn { flex: 1; }

    .op-card {
        border: 1px solid #E5EAE4;
        border-top: 3px solid #C45D52;
        border-radius: 13px;
        background: #FFFFFF;
        padding: 14px;
        min-width: 0;
        box-shadow: 0 3px 12px rgba(38,50,58,.045);
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .op-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(38,50,58,.08); }
    .op-card.partial { border-color: #E9E2D2; border-top-color: #C38B2E; background: #FFFEFB; }
    .op-card.paid { border-color: #DCE9DE; border-top-color: #4F9562; background: #FFFFFF; }

    .op-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 8px;
        padding-bottom: 10px;
        border-bottom: 1px solid #EEF1ED;
    }

    .op-number { font-size: 12px; font-weight: 800; letter-spacing: .1px; color: var(--green); }
    .op-time { font-size: 9px; color: var(--muted); margin-top: 3px; }
    .op-badges { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 5px; }

    .op-badge {
        font-size: 8px;
        font-weight: 700;
        padding: 4px 7px;
        border-radius: 20px;
        white-space: nowrap;
    }

    .op-red { background: #FBE7E4; color: #A7463D; }
    .op-yellow { background: #FFF1D5; color: #94691F; }
    .op-green { background: #E2F1E5; color: #317247; }
    .op-blue { background: #E8F0FA; color: #456D99; }
    .op-gray { background: #EEF0ED; color: #68736B; }

    .op-customer { font-size: 13px; font-weight: 750; margin-top: 10px; color: #263A2E; }
    .op-customer-sub { font-size: 9px; color: var(--muted); margin-top: 4px; }
    .op-items { margin-top: 9px; padding-top: 2px; }

    .op-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 6px 0;
        font-size: 10px;
        border-bottom: 1px dashed #E9EDE8;
    }

    .op-item:last-child { border-bottom: 0; }
    .op-item-name { font-weight: 650; }
    .op-item-meta { display: inline-block; font-size: 9px; color: var(--muted); margin-top: 3px; }

    .op-item-status {
        display: inline-block;
        font-size: 8px;
        font-weight: 700;
        margin: 0 0 0 5px;
        padding: 2px 6px;
        border-radius: 20px;
        background: #F0F2EF;
        color: #68736B;
        vertical-align: 1px;
    }

    .op-item-status.done { color: #317247; background: #E6F3E8; }
    .op-item-status.pending { color: #A7463D; background: #FCEFED; }
    .op-item > strong { font-size: 10px; white-space: nowrap; color: #34483A; }

    .op-more-items {
        margin-top: 5px;
        border: 1px solid #E9EDE8;
        border-radius: 8px;
        padding: 0 9px;
        background: #FAFBF9;
    }

    .op-more-items summary {
        padding: 7px 0;
        color: #52715B;
        font-size: 9px;
        font-weight: 700;
        cursor: pointer;
        list-style: none;
    }

    .op-more-items summary::-webkit-details-marker { display: none; }
    .op-more-items summary:after { content: "+"; float: right; font-size: 13px; }
    .op-more-items[open] summary:after { content: "−"; }
    .op-more-items .op-item:first-of-type { border-top: 1px solid #E9EDE8; }

    .op-card-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        border-top: 1px solid #EEF1ED;
        margin-top: 7px;
        padding-top: 10px;
        font-size: 9px;
        color: var(--muted);
    }

    .op-card-total strong { font-size: 15px; font-weight: 800; color: var(--green); white-space: nowrap; }

    .op-payment {
        margin-top: 8px;
        padding: 8px 10px;
        background: #F5F8F3;
        border: 1px solid #D8E5D3;
        border-radius: 8px;
    }

    .op-payment summary { font-size: 10px; font-weight: 700; color: var(--green); cursor: pointer; list-style: none; }
    .op-payment summary::-webkit-details-marker { display: none; }
    .op-payment summary:after { content: "+"; float: right; font-size: 15px; }
    .op-payment[open] summary:after { content: "−"; }
    .op-payment-form { margin-top: 10px; }

    .op-pay-item {
        display: grid;
        grid-template-columns: 18px minmax(0, 1fr) 68px;
        gap: 8px;
        align-items: center;
        padding: 9px 7px;
        border-bottom: 1px solid #E6EBE4;
        border-radius: 7px;
        margin: 5px 0;
        background: #F8FAF6;
        font-size: 10px;
    }

    .op-pay-item input[type=checkbox] { accent-color: var(--green); }

    .op-pay-item input[type=number] {
        width: 68px;
        padding: 7px;
        border: 1px solid #D7E2D3;
        border-radius: 6px;
        font-size: 10px;
        background: #F7F9F4;
    }

    .op-payment-select {
        width: 100%;
        padding: 9px;
        border: 1px solid #D7E2D3;
        border-radius: 7px;
        margin-top: 11px;
        font-size: 11px;
        background: #F7F9F4;
    }

    .op-card-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-top: 9px;
        padding-top: 9px;
        border-top: 1px solid #EEF1ED;
    }

    .op-card-actions form { margin: 0; }
    .op-card-actions .op-btn { padding: 8px 10px; font-size: 10px; }

    .op-empty {
        text-align: center;
        padding: 38px 15px;
        color: var(--muted);
        font-size: 11px;
        background: #F5F8F2;
        border: 1px dashed #D8E4D5;
        border-radius: 10px;
    }

    .op-empty strong { display: block; color: var(--ink); font-size: 13px; margin-bottom: 6px; }

    /* FORM PESANAN BARU: IDENTITAS VISUAL TERPISAH DARI DAFTAR PESANAN */
    .op-create-panel {
        border: 1px solid #C9DCCB;
        border-radius: 16px;
        background: #F7F9F4;
        box-shadow: 0 10px 28px rgba(36,84,61,.09);
        overflow: hidden;
    }

    .op-create-panel .op-panel-head {
        padding: 17px 20px;
        color: #fff;
        background: linear-gradient(115deg, #193F2D 0%, #24543D 58%, #397052 100%);
        border: 0;
    }

    .op-create-panel .op-panel-head h3 { color: #fff; font-size: 15px; }
    .op-create-panel .op-panel-head h3:before { content: "＋"; margin-right: 8px; color: #C7E2C8; }
    .op-create-panel .op-panel-head .op-outline {
        color: #fff; background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.28);
    }
    .op-create-panel .op-panel-head .op-outline:hover { background: rgba(255,255,255,.2); }
    .op-create-panel .op-panel-body { padding: 20px; background: #F7F9F4; }
    .op-create-intro { margin: 0 0 17px; color: #718075; font-size: 11px; line-height: 1.6; }
    .op-create-panel .op-fields { margin-bottom: 17px; }
    .op-create-panel .op-field label { color: #294B35; font-size: 11px; }
    .op-create-panel .op-field input,
    .op-create-panel .op-field textarea {
        min-height: 43px; border: 1px solid #D4E0D2; border-radius: 10px;
        background: #fff; font-size: 12px; padding: 11px 13px;
    }
    .op-create-panel .op-field textarea { min-height: 68px; resize: vertical; }
    .op-create-panel .op-menu-section {
        margin-top: 0; padding: 10px; border-radius: 11px;
        background: #fff; border: 1px solid #E1E9DE;
    }
    .op-create-panel .op-menu-section > .op-field label { font-size: 13px; color: #244B33; }
    .op-menu-hint { margin: -2px 0 8px; color: #879287; font-size: 9px; }
    .op-menu-search-wrap { position: relative; margin-bottom: 9px; }
    .op-menu-search-wrap:before { content: "⌕"; position: absolute; left: 12px; top: 7px; color: #66816A; font-size: 20px; }
    .op-create-panel .op-menu-search {
        width: 100%; min-height: 32px; padding: 6px 10px 6px 32px;
        border: 1px solid #DCE6D9; border-radius: 7px; outline: none;
        background: #F8FAF6; color: #263A2E; font: 10px Inter, sans-serif;
    }
    .op-create-panel .op-menu-search:focus { border-color: #6F9B78; box-shadow: 0 0 0 3px #6F9B7818; background: #fff; }
    .op-create-panel .op-category {
        margin: 13px 0 7px; padding: 7px 10px; border-radius: 7px;
        background: #E4F1E5; border-left: 4px solid #2F7545;
        color: #205B34; font-size: 10px; letter-spacing: .45px; text-transform: uppercase;
    }
    /* Warna kategori dibuat berbeda agar menu lebih mudah dikenali. */
    .op-create-panel .op-menu-section > .op-category:nth-of-type(3) {
        background: #E4F1E5; border-left-color: #2F7545; color: #205B34;
    }
    .op-create-panel .op-menu-section > .op-category:nth-of-type(5) {
        background: #E5EFFA; border-left-color: #3976B8; color: #285B91;
    }
    .op-create-panel .op-menu-section > .op-category:nth-of-type(7) {
        background: #FFF0DF; border-left-color: #D18132; color: #98551D;
    }
    .op-create-panel .op-menu-section > .op-category:nth-of-type(9) {
        background: #F0EAF8; border-left-color: #8660B2; color: #65428F;
    }
    .op-create-panel .op-menu-grid {
        display: flex; flex-wrap: wrap; align-items: flex-start; gap: 5px;
    }
    .op-create-panel .op-menu {
        min-height: 43px; width: max-content; max-width: 100%; min-width: 92px;
        flex: 0 1 auto; padding: 5px 7px; border: 1px solid #C9DCCB;
        border-radius: 7px; background: #F1F7EF; box-shadow: 0 1px 2px rgba(36,84,61,.05);
    }
    .op-create-panel .op-menu:nth-child(n) { background: #F1F7EF; border-color: #C9DCCB; }
    .op-create-panel .op-menu:hover {
        background: #DDEEDC; border-color: #4F9460;
        box-shadow: 0 3px 9px rgba(36,84,61,.13); transform: translateY(-1px);
    }
    .op-create-panel .op-menu strong {
        display: block; color: #263F2D; font-size: 9px; line-height: 1.2;
        font-weight: 700; white-space: normal; overflow-wrap: anywhere;
    }
    .op-create-panel .op-menu span:not(.op-menu-mark) {
        display: inline-block; color: #24543D; font-size: 8px; line-height: 1.15; font-weight: 750;
        margin-top: 3px; padding: 1px 4px; border-radius: 3px; background: #DCEBDD;
    }
    .op-create-panel .op-menu.selected {
        background: #CFE8D1 !important; border: 2px solid #287342 !important;
        box-shadow: inset 0 0 0 1px rgba(40,115,66,.12), 0 3px 9px rgba(36,84,61,.14);
    }
    .op-create-panel .op-menu.selected strong { color: #174D2C; }
    .op-create-panel .op-menu.selected span:not(.op-menu-mark) { background: #B8DDBD; color: #174D2C; }
    .op-create-panel .op-selected-heading { margin-top: 18px; }
    .op-create-panel .op-selected {
        min-height: 66px; margin-top: 8px; border: 1px solid #D8E5D5;
        border-radius: 11px; background: #fff;
    }
    .op-create-panel .op-selected .op-empty { padding: 22px 12px; background: #fff; border: 0; color: #929D91; }
    .op-create-panel .op-selected-row { padding: 12px 14px; background: #fff; }
    .op-create-panel .op-selected-row:nth-child(even) { background: #F7FAF5; }
    .op-create-panel .op-qty button { width: 29px; height: 29px; border-radius: 8px; }
    .op-create-panel .op-form-bottom {
        margin-top: 18px; padding: 15px 17px; border: 1px solid #D4E3D1;
        border-radius: 12px; background: #EAF2E7;
    }
    .op-create-panel .op-total { color: #456B4C; font-size: 11px; }
    .op-create-panel .op-total span { display: block; margin-top: 4px; color: #214B31; font-size: 21px; font-weight: 850; }
    .op-create-panel .op-form-bottom .op-primary { min-height: 42px; padding: 11px 19px; border-radius: 9px; font-size: 11px; }
    .op-create-panel .op-form-bottom .op-primary:before { content: "✓"; font-size: 13px; }

    @media(max-width:1100px) {
        .op-summary { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .op-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .op-toolbar { align-items: flex-start; flex-direction: column; }
        .op-filter-form { width: 100%; justify-content: space-between; }
    }

    @media(max-width:700px) {
        .op-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .op-stat { min-height: 56px; }
        .op-stat-value { font-size: 14px; }
        .op-cards { grid-template-columns: 1fr; }
        .op-edit-fields { grid-template-columns: 1fr; }
        .op-edit-field.full { grid-column: auto; }
        .op-filter-form { align-items: stretch; flex-direction: column; }
        .op-status-filters { width: 100%; }
        .op-filter { flex: 1; padding: 8px 5px; font-size: 9px; }
        .op-add-order { align-self: flex-start; }
        .op-fields { grid-template-columns: 1fr; }
        .op-menu-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .op-panel-body { padding: 13px; }
        .op-search { width: 100%; }
    }

    @media(max-width:1100px) {
        .op-create-panel .op-menu { min-width: 88px; }
    }

    @media(max-width:700px) {
        .op-create-panel .op-panel-body { padding: 13px; }
        .op-create-panel .op-menu-section { padding: 9px; }
        .op-create-panel .op-menu-grid { gap: 4px; }
        .op-create-panel .op-menu { min-width: 82px; min-height: 42px; padding: 5px 6px; }
        .op-create-panel .op-menu strong { font-size: 8px; }
        .op-create-panel .op-menu span:not(.op-menu-mark) { font-size: 7px; }
        .op-create-panel .op-form-bottom { align-items: stretch; flex-direction: column; }
        .op-create-panel .op-form-bottom .op-primary { width: 100%; }
    }

    @media(max-width:420px) {
        .op-create-panel .op-menu { min-width: 76px; }
    }

    /* =========================================================
       LUXE COFFEE POS — KHUSUS KARTU DAFTAR PESANAN
       Ringkas, kontras, aktif, dan 4 kolom pada layar lebar.
       ========================================================= */
    .orders-page .op-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        align-items: start;
    }

    .orders-page .op-card {
        --card-accent: #D78A55;
        position: relative;
        min-width: 0;
        overflow: hidden;
        padding: 0 12px 10px;
        border: 1px solid #E8E2D7;
        border-radius: 13px;
        background: linear-gradient(160deg, #FFFEFB 0%, #F8F7F1 100%);
        box-shadow: 0 3px 10px rgba(38, 50, 42, .055);
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }

    .orders-page .op-card::before {
        content: "";
        position: absolute;
        inset: 0 0 auto;
        height: 3px;
        background: linear-gradient(90deg, var(--card-accent), #E9BC83);
    }

    .orders-page .op-card:hover {
        transform: translateY(-3px);
        border-color: #C9D8C7;
        box-shadow: 0 10px 22px rgba(31, 63, 43, .12);
    }

    .orders-page .op-card.partial { --card-accent: #D5A13D; }
    .orders-page .op-card.paid { --card-accent: #4B9B70; }

    .orders-page .op-card > .op-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 7px;
        margin: 0 -12px;
        padding: 12px 12px 10px;
        border: 0;
        border-bottom: 1px solid rgba(255,255,255,.12);
        background: linear-gradient(115deg, #193F2D 0%, #24543D 65%, #32674A 100%);
    }

    .orders-page .op-number {
        display: inline-block;
        max-width: 100%;
        padding: 4px 7px;
        border: 1px solid rgba(255,255,255,.18);
        border-radius: 6px;
        background: rgba(255,255,255,.12);
        color: #FFF8E9;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .2px;
        overflow-wrap: anywhere;
    }

    .orders-page .op-time {
        margin-top: 5px;
        color: #D5E2D7;
        font-size: 9px;
        font-weight: 500;
    }

    .orders-page .op-badges {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 4px;
        max-width: 55%;
    }

    .orders-page .op-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 19px;
        padding: 3px 6px;
        border: 1px solid transparent;
        border-radius: 5px;
        font-size: 8px;
        font-weight: 750;
        line-height: 1.2;
        white-space: nowrap;
    }

    .orders-page .op-red { background: #FCE8E4; color: #A94337; border-color: #F4D1CA; }
    .orders-page .op-yellow { background: #FFF0D1; color: #8D611A; border-color: #F0DCA9; }
    .orders-page .op-green { background: #DDF1E3; color: #236640; border-color: #BFE1C9; }
    .orders-page .op-blue { background: #DFEAF7; color: #365F8A; border-color: #C9D9EE; }
    .orders-page .op-gray { background: #ECEFEA; color: #5D6B60; border-color: #DCE2DA; }

    .orders-page .op-card > .op-customer {
        margin: 11px 0 0;
        color: #243D2D;
        font-size: 13px;
        font-weight: 800;
        line-height: 1.3;
        letter-spacing: -.2px;
        overflow-wrap: anywhere;
    }

    .orders-page .op-card > .op-customer::before {
        content: "NAMA PELANGGAN / NOMOR MEJA";
        display: block;
        margin-bottom: 3px;
        color: #A17B55;
        font-size: 7px;
        font-weight: 850;
        letter-spacing: 1px;
    }

    .orders-page .op-card > .op-customer-sub {
        margin-top: 4px;
        color: #7B887D;
        font-size: 9px;
    }

    .orders-page .op-card > .op-items {
        margin-top: 9px;
        padding: 2px 9px;
        border: 1px solid #EEE9DE;
        border-radius: 8px;
        background: rgba(255,255,255,.78);
    }

    .orders-page .op-card .op-item {
        align-items: flex-start;
        gap: 7px;
        padding: 7px 0;
        border-bottom: 1px dashed #EAE5DA;
        font-size: 9px;
    }

    .orders-page .op-card .op-item-name {
        color: #35483A;
        font-size: 9px;
        font-weight: 750;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .orders-page .op-card .op-item-meta {
        margin-top: 3px;
        color: #92978D;
        font-size: 8px;
    }

    .orders-page .op-card .op-item-status {
        margin: 3px 0 0;
        padding: 2px 5px;
        border-radius: 4px;
        font-size: 7px;
        font-weight: 750;
    }

    .orders-page .op-card .op-item-status.done { background: #E4F3E8; color: #287447; }
    .orders-page .op-card .op-item-status.pending { background: #FCEBE7; color: #AD4C40; }
    .orders-page .op-card .op-item > strong {
        flex: 0 0 auto;
        color: #435347;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .orders-page .op-card .op-more-items {
        border: 1px solid #EAE5DA;
        border-radius: 7px;
        background: #F8F7F1;
    }

    .orders-page .op-card > .op-more-items {
        margin-top: 6px;
        padding: 0 8px;
    }

    .orders-page .op-card .op-more-items summary {
        padding: 7px 0;
        color: #54735A;
        font-size: 8px;
        font-weight: 750;
    }

    .orders-page .op-card > .op-card-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 7px;
        margin-top: 9px;
        padding: 9px 10px;
        border: 1px solid #E2EBDD;
        border-radius: 8px;
        background: linear-gradient(110deg, #EAF2E8, #F5F5E9);
        color: #647568;
        font-size: 8px;
        line-height: 1.5;
    }

    .orders-page .op-card.partial > .op-card-total {
        border-color: #F0E1C2;
        background: linear-gradient(110deg, #FFF1D9, #FFF8EB);
    }

    .orders-page .op-card.paid > .op-card-total {
        border-color: #D4E8D8;
        background: linear-gradient(110deg, #E2F2E5, #F1F8EF);
    }

    .orders-page .op-card-total strong {
        color: #214B31;
        font-size: 14px;
        font-weight: 900;
        letter-spacing: -.35px;
        white-space: nowrap;
    }

    .orders-page .op-card > .op-payment {
        margin-top: 7px;
        padding: 8px 9px;
        border: 1px solid #DCE8D9;
        border-radius: 8px;
        background: #F7FAF5;
    }

    .orders-page .op-card > .op-payment summary {
        color: #285D39;
        font-size: 9px;
        font-weight: 800;
    }

    .orders-page .op-card .op-pay-item {
        grid-template-columns: 15px minmax(0, 1fr) 58px;
        gap: 5px;
        padding: 7px 5px;
        font-size: 9px;
    }

    .orders-page .op-card .op-pay-item input[type="number"] { width: 58px; }
    .orders-page .op-card .op-payment-select {
        min-height: 34px;
        border-radius: 7px;
        background: #FFFFFF;
        font-size: 10px;
    }

    .orders-page .op-card > .op-edit {
        margin-top: 7px;
        padding: 8px 9px;
        border: 1px solid #E1E8EF;
        border-radius: 8px;
        background: #F7F9FC;
    }

    .orders-page .op-card > .op-edit summary {
        color: #456786;
        font-size: 9px;
        font-weight: 800;
    }

    .orders-page .op-card > .op-card-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 9px 0 0;
        padding-top: 8px;
        border-top: 1px solid #ECE9E1;
    }

    .orders-page .op-card-actions form { flex: 1 1 0; min-width: 0; }
    .orders-page .op-card-actions form:last-child { flex: 0 0 auto; }

    .orders-page .op-card-actions .op-btn {
        min-height: 30px;
        padding: 6px 8px;
        border-radius: 6px;
        font-size: 8px;
        font-weight: 750;
    }

    .orders-page .op-card-actions form:first-child .op-btn {
        width: 100%;
        background: #E7F1E6;
        border: 1px solid #D4E5D2;
        color: #285D39;
    }

    .orders-page .op-card-actions form:first-child .op-btn:hover {
        background: #D6E9D5;
    }

    .orders-page .op-card-actions .op-danger {
        background: #FFF0EC;
        border: 1px solid #F1DAD3;
        color: #A8493E;
    }

    .orders-page .op-card-actions .op-danger:hover { background: #FCE2DC; }

    @media (max-width: 1350px) {
        .orders-page .op-cards { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }

    @media (max-width: 1050px) {
        .orders-page .op-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 620px) {
        .orders-page .op-cards { grid-template-columns: 1fr; gap: 10px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .orders-page .op-card { transition: none; }
        .orders-page .op-card:hover { transform: none; }
    }

    /* PIN DITAMPILKAN DI DALAM HALAMAN, BUKAN POP-UP BROWSER */
    .op-pin-overlay {
        position: fixed;
        inset: 0;
        z-index: 10050;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(22, 38, 28, .48);
        backdrop-filter: blur(3px);
    }

    .op-pin-overlay.is-open { display: flex; }

    .op-pin-dialog {
        width: min(100%, 360px);
        padding: 20px;
        border: 1px solid #DCE7D9;
        border-radius: 14px;
        background: #FFF;
        box-shadow: 0 18px 55px rgba(20, 40, 26, .22);
    }

    .op-pin-dialog h3 {
        margin: 0 0 7px;
        color: #24543D;
        font-size: 15px;
        font-weight: 800;
    }

    .op-pin-dialog p {
        margin: 0 0 14px;
        color: #718075;
        font-size: 11px;
        line-height: 1.55;
    }

    .op-pin-dialog input {
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #D5E1D2;
        border-radius: 8px;
        outline: none;
        font: 13px Inter, sans-serif;
        letter-spacing: 2px;
    }

    .op-pin-dialog input:focus {
        border-color: #6F9B78;
        box-shadow: 0 0 0 3px #6F9B7820;
    }

    .op-pin-error {
        display: none;
        margin-top: 7px;
        color: #A7463D;
        font-size: 10px;
    }

    .op-pin-error.is-visible { display: block; }

    .op-pin-actions {
        display: flex;
        gap: 8px;
        margin-top: 15px;
    }

    .op-pin-actions button { flex: 1; }

    /* =========================================================
       SIKAP COFFEE — PESANAN PAGE
       Visual diselaraskan dengan Dashboard tanpa mengubah
       struktur Blade, alur pesanan, maupun fungsi JavaScript.
       ========================================================= */
    .orders-page {
        --green:#24543D;
        --green-dark:#193F2D;
        --sage:#A9BDA9;
        --text:#26323A;
        --muted:#829087;
        --line:#E2EAE2;
        --soft:#F5F7F3;
        display:flex;
        flex-direction:column;
        gap:15px;
        color:var(--text);
        font-family:Inter,sans-serif;
        font-size:12px;
        position:relative;
    }

    .orders-page .op-day-sheet {
        margin:0;
        padding:8px 10px;
        border:1px solid var(--line);
        border-radius:9px;
        background:#fff;
        box-shadow:0 2px 7px rgba(35,57,43,.025);
    }
    .orders-page .op-days { gap:6px; padding:1px 1px 3px; }
    .orders-page .op-day {
        min-width:91px;
        padding:7px 10px;
        border:1px solid #E4EBE3;
        border-bottom:2px solid #DCE6DC;
        border-radius:7px;
        background:#F7F9F6;
        color:#52665A;
        transition:background .2s ease,border-color .2s ease,transform .2s ease;
    }
    .orders-page .op-day:hover { background:#EAF3EC; border-color:#BFD4C2; transform:translateY(-1px); }
    .orders-page .op-day.active {
        color:#F5FBF7;
        background:linear-gradient(135deg,#193F2D,#2D6549);
        border-color:#24543D;
        border-bottom-color:#8BE0B0;
        box-shadow:0 3px 9px rgba(25,63,45,.13);
    }
    .orders-page .op-day.active small { color:#C7E5D0; }

    /* KPI mengikuti kartu Dashboard: hijau gelap dengan aksen lembut */
    .orders-page .op-summary { gap:9px; margin:0; }
    .orders-page .op-stat {
        --stat-accent:#B8F2CE;
        position:relative;
        isolation:isolate;
        min-height:78px;
        padding:12px 13px 11px;
        border:1px solid rgba(176,225,192,.22);
        border-radius:12px;
        color:#F5FBF7;
        background:linear-gradient(145deg,#193F2D 0%,#24543D 58%,#2D6549 100%);
        box-shadow:0 5px 15px rgba(25,63,45,.12);
        transition:transform .22s ease,box-shadow .22s ease,border-color .22s ease;
    }
    .orders-page .op-stat:before {
        z-index:-1;
        top:auto;
        left:auto;
        right:-35px;
        bottom:-48px;
        width:110px;
        height:110px;
        border-radius:50%;
        background:rgba(167,230,194,.13);
        opacity:1;
    }
    .orders-page .op-stat:after {
        content:"";
        position:absolute;
        left:0;
        top:0;
        width:100%;
        height:3px;
        background:linear-gradient(90deg,#8BE0B0,#D2F4DE);
        opacity:.95;
    }
    .orders-page .op-stat:hover {
        transform:translateY(-3px);
        border-color:rgba(190,241,207,.58);
        box-shadow:0 11px 24px rgba(25,63,45,.19);
    }
    .orders-page .op-stat-label { color:var(--stat-accent); opacity:1; font-size:8px; letter-spacing:.7px; }
    .orders-page .op-stat-value { color:#F5FBF7; font-size:clamp(14px,1.35vw,18px); font-weight:850; }
    .orders-page .stat-total,
    .orders-page .stat-sales,
    .orders-page .stat-delivery,
    .orders-page .stat-unpaid,
    .orders-page .stat-paid,
    .orders-page .stat-cash,
    .orders-page .stat-qris {
        color:#F5FBF7;
        background:linear-gradient(145deg,#193F2D 0%,#24543D 58%,#2D6549 100%);
        border-color:rgba(176,225,192,.22);
    }
    .orders-page .stat-total { --stat-accent:#B8F2CE; }
    .orders-page .stat-sales { --stat-accent:#B8F2CE; }
    .orders-page .stat-delivery { --stat-accent:#A9DCC5; }
    .orders-page .stat-unpaid { --stat-accent:#F0C7A5; }
    .orders-page .stat-paid { --stat-accent:#B8F2CE; }
    .orders-page .stat-cash { --stat-accent:#E5D6A6; }
    .orders-page .stat-qris { --stat-accent:#C5E8D2; }

    /* Panel dan formulir memakai permukaan putih seperti panel menu Dashboard */
    .orders-page .op-panel {
        border:1px solid #E3ECE5;
        border-radius:12px;
        background:linear-gradient(150deg,#FFFFFF 0%,#F8FBF8 100%);
        box-shadow:0 4px 14px rgba(35,74,53,.055);
    }
    .orders-page .op-panel-head {
        padding:13px 16px;
        background:#F4F8F4;
        border-bottom:1px solid #E4ECE4;
    }
    .orders-page .op-panel-head h3 { color:#263B31; font-size:12px; font-weight:800; }
    .orders-page .op-panel-body { background:transparent; }
    .orders-page .op-create-panel {
        border:1px solid #E3ECE5;
        border-radius:12px;
        background:linear-gradient(150deg,#FFFFFF 0%,#F8FBF8 100%);
        box-shadow:0 4px 14px rgba(35,74,53,.055);
    }
    .orders-page .op-create-panel .op-panel-head {
        padding:14px 17px;
        background:linear-gradient(105deg,#F1F6F0 0%,#FAFBF8 58%,#EAF2E9 100%);
        border-bottom:1px solid #E3EBE2;
    }
    .orders-page .op-create-panel .op-panel-head h3 {
        color:#203D2D;
        font-size:13px;
    }
    .orders-page .op-create-panel .op-panel-head h3:before { color:#64866A; }
    .orders-page .op-create-panel .op-panel-head .op-outline {
        color:#24543D;
        background:#fff;
        border:1px solid #DCE7DC;
    }
    .orders-page .op-create-panel .op-panel-body { padding:17px; background:transparent; }
    .orders-page .op-create-intro { color:#78867C; }
    .orders-page .op-create-panel .op-menu-section {
        border:1px solid #E3ECE5;
        border-radius:10px;
        background:#fff;
    }
    .orders-page .op-create-panel .op-menu-search {
        background:#F5F8F5;
        border-color:#E2EAE2;
    }
    .orders-page .op-create-panel .op-category {
        border-left-width:3px;
        border-radius:7px;
        letter-spacing:.35px;
    }

    /* Pilihan menu seperti item pada panel Dashboard */
    .orders-page .op-create-panel .op-menu {
        min-height:47px;
        padding:7px 9px;
        border:1px solid #E5ECE6;
        border-radius:8px;
        background:#F4F7F4;
        box-shadow:none;
        transition:background .18s ease,transform .18s ease,border-color .18s ease;
    }
    .orders-page .op-create-panel .op-menu:nth-child(n) {
        background:#F4F7F4;
        border-color:#E5ECE6;
    }
    .orders-page .op-create-panel .op-menu:hover {
        background:#EAF4ED;
        border-color:#C7DDCC;
        box-shadow:none;
        transform:translateY(-2px);
    }
    .orders-page .op-create-panel .op-menu strong {
        color:#304238;
        font-size:9px;
        font-weight:750;
    }
    .orders-page .op-create-panel .op-menu span:not(.op-menu-mark) {
        color:#28734D;
        background:#E3F7EC;
        font-size:8px;
    }
    .orders-page .op-create-panel .op-menu.selected {
        background:#E3F7EC !important;
        border:1px solid #65B88A !important;
        box-shadow:inset 0 0 0 1px rgba(40,115,77,.08);
    }
    .orders-page .op-create-panel .op-menu.selected strong { color:#17633E; }
    .orders-page .op-create-panel .op-menu.selected span:not(.op-menu-mark) {
        color:#17633E;
        background:#D0F0DD;
    }
    .orders-page .op-create-panel .op-selected {
        border-color:#E3ECE5;
        background:#fff;
    }
    .orders-page .op-create-panel .op-selected-row { background:#F4F7F4; }
    .orders-page .op-create-panel .op-selected-row:nth-child(even) { background:#EDF4EE; }
    .orders-page .op-create-panel .op-form-bottom {
        border:1px solid #DCE9DE;
        border-radius:10px;
        background:#F0F7F1;
    }
    .orders-page .op-create-panel .op-total { color:#64806C; }
    .orders-page .op-create-panel .op-total span { color:#24543D; }

    /* Toolbar dan filter mengikuti kontrol Dashboard */
    .orders-page .op-toolbar { margin:0; align-items:center; }
    .orders-page .op-toolbar h3 { color:#263B31; font-size:13px; font-weight:800; }
    .orders-page .op-toolbar h3 span { color:#849188; }
    .orders-page .op-filter-form {
        padding:4px;
        border:1px solid #E3ECE5;
        border-radius:8px;
        background:#F7F9F6;
    }
    .orders-page .op-search {
        border:1px solid #E2EAE2;
        border-radius:6px;
        background:#fff;
    }
    .orders-page .op-status-filters {
        border:1px solid #E5ECE6;
        border-radius:7px;
        background:#fff;
    }
    .orders-page .op-filter { border-radius:5px; }
    .orders-page .op-filter.active {
        background:#24543D;
        box-shadow:0 2px 5px rgba(25,63,45,.13);
    }
    .orders-page .op-add-order { border-radius:7px; }

    /* Latar halaman dan animasi ringan */
    .orders-page > .op-day-sheet,
    .orders-page > .op-summary,
    .orders-page > .op-create-panel,
    .orders-page > .op-toolbar,
    .orders-page > .op-cards {
        animation:ordersDashboardIn .45s ease both;
    }
    .orders-page > .op-summary { animation-delay:.04s; }
    .orders-page > .op-create-panel { animation-delay:.08s; }
    .orders-page > .op-toolbar { animation-delay:.12s; }
    .orders-page > .op-cards { animation-delay:.16s; }
    @keyframes ordersDashboardIn {
        from { opacity:0; transform:translateY(7px); }
        to { opacity:1; transform:translateY(0); }
    }

    @media(max-width:1100px) {
        .orders-page { gap:12px; }
        .orders-page .op-toolbar { align-items:flex-start; flex-direction:column; }
        .orders-page .op-filter-form { width:100%; justify-content:space-between; }
    }
    @media(max-width:700px) {
        .orders-page { gap:11px; }
        .orders-page .op-day-sheet { padding:7px; }
        .orders-page .op-create-panel .op-panel-body { padding:13px; }
        .orders-page .op-filter-form { align-items:stretch; flex-direction:column; }
    }
    @media(prefers-reduced-motion:reduce) {
        .orders-page > .op-day-sheet,
        .orders-page > .op-summary,
        .orders-page > .op-create-panel,
        .orders-page > .op-toolbar,
        .orders-page > .op-cards {
            animation:none;
        }
        .orders-page .op-stat,
        .orders-page .op-day,
        .orders-page .op-create-panel .op-menu {
            transition:none;
        }
    }

    /* =========================================================
       MOBILE POLISH — KHUSUS LAYAR HP (TIDAK MENGUBAH DESKTOP)
       ========================================================= */
    @media (max-width: 700px) {
        /* 1. KPI: Total Penjualan lebar penuh, sisanya 2 kolom rapi */
        .orders-page .op-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
        }
        .orders-page .op-stat {
            min-height: 64px !important;
            padding: 10px 11px !important;
        }
        .orders-page .op-stat.stat-sales {
            grid-column: 1 / -1;
        }
        .orders-page .op-stat-value {
            font-size: 15px !important;
        }

        /* 2. Toolbar & Filter: Tombol penuh dan mudah ditekan */
        .orders-page .op-toolbar {
            gap: 10px !important;
        }
        .orders-page .op-filter-form {
            width: 100% !important;
            padding: 8px !important;
            gap: 8px !important;
        }
        .orders-page .op-search {
            width: 100% !important;
            min-height: 38px;
            font-size: 12px;
        }
        .orders-page .op-status-filters {
            width: 100% !important;
            overflow-x: auto;
        }
        .orders-page .op-filter {
            flex: 1 1 0;
            padding: 9px 6px !important;
            font-size: 10px !important;
        }
        .orders-page .op-filter-form .op-btn {
            width: 100% !important;
            min-height: 40px;
            justify-content: center;
        }

        /* 3. Form Pesanan Baru: Grid menu 2 kolom simetris */
        .orders-page .op-create-panel .op-menu-grid {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 7px !important;
        }
        .orders-page .op-create-panel .op-menu {
            width: 100% !important;
            min-width: 0 !important;
            min-height: 54px !important;
            padding: 8px 9px !important;
        }
        .orders-page .op-create-panel .op-menu strong {
            font-size: 11px !important;
        }
        .orders-page .op-create-panel .op-menu span:not(.op-menu-mark) {
            font-size: 10px !important;
        }
        .orders-page .op-selected-row {
            grid-template-columns: minmax(0, 1fr) auto !important;
            gap: 8px !important;
        }
        .orders-page .op-selected-row .op-remove {
            grid-column: 2;
            justify-self: end;
        }

        /* 4. Kartu Pesanan: Pembayaran & Edit tidak terpotong */
        .orders-page .op-card > .op-card-top {
            padding: 11px 12px !important;
        }
        .orders-page .op-badges {
            max-width: 50%;
        }
        .orders-page .op-edit-payment-row {
            grid-template-columns: 1fr 1fr !important;
            gap: 8px !important;
        }
        .orders-page .op-edit-payment-row .op-edit-remove {
            grid-column: 1 / -1;
            width: 100%;
            min-height: 34px;
        }
        .orders-page .op-card > .op-card-actions {
            flex-wrap: wrap;
        }
        .orders-page .op-card-actions .op-btn {
            min-height: 36px !important;
            font-size: 10px !important;
        }
    }
</style>

<div class="orders-page">

    {{-- NOTIFIKASI SUKSES: TIDAK MENGAMBIL RUANG HALAMAN --}}
    @if(session('success'))
        <div class="op-toast" id="opSuccessToast" role="status" aria-live="polite">
            <span class="op-toast-icon" aria-hidden="true">✓</span>
            <span class="op-toast-message">{{ session('success') }}</span>
            <button type="button"
                    class="op-toast-close"
                    aria-label="Tutup notifikasi"
                    onclick="opCloseToast()">×</button>
        </div>
    @endif

    @if($errors->any())
        <div class="op-alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- PILIHAN HARI PESANAN --}}
    <section class="op-day-sheet" aria-label="Pilih hari pesanan">
        <div class="op-days">
            @foreach($days as $day)
                <a class="op-day {{ $selectedDay->id === $day->id ? 'active' : '' }}"
                   href="{{ route('pesanan.index', ['hari' => $day->id]) }}">
                    <span class="op-day-name">
                        {{ \Carbon\Carbon::parse($day->work_date)->locale('id')->translatedFormat('l') }}
                    </span>
                    <small>
                        {{ \Carbon\Carbon::parse($day->work_date)->locale('id')->translatedFormat('d F Y') }}
                    </small>
                </a>
            @endforeach
        </div>
    </section>

    {{-- RINGKASAN PESANAN --}}
    @php
        $collection = $orders->getCollection();
        $totalOrders = $orders->total();
        $totalValue = collect($paymentSummaries)->sum('total');
        $totalPaid = collect($paymentSummaries)->sum('paid');
        $unpaidAmount = max(0, $totalValue - $totalPaid);
        $notDelivered = $collection->where('order_status', 'dibuat')->count();

        // Hitung nominal pembayaran berdasarkan metode dan detail jumlah menu yang dibayar.
        $cashTotal = $collection->sum(function ($order) {
            return $order->payments
                ->filter(fn ($payment) => strtolower(trim($payment->payment_method ?? '')) === 'cash')
                ->sum(function ($payment) use ($order) {
                    return $payment->details->sum(function ($detail) use ($order) {
                        $item = $order->items->firstWhere('id', $detail->order_item_id);
                        return (int) ($detail->quantity_paid ?? 0) * (float) ($item->unit_price ?? 0);
                    });
                });
        });

        $qrisTotal = $collection->sum(function ($order) {
            return $order->payments
                ->filter(fn ($payment) => strtolower(trim($payment->payment_method ?? '')) === 'qris')
                ->sum(function ($payment) use ($order) {
                    return $payment->details->sum(function ($detail) use ($order) {
                        $item = $order->items->firstWhere('id', $detail->order_item_id);
                        return (int) ($detail->quantity_paid ?? 0) * (float) ($item->unit_price ?? 0);
                    });
                });
        });
    @endphp

    <div class="op-summary">
        <div class="op-stat stat-sales">
            <span class="op-stat-label">Total Penjualan</span>
            <strong class="op-stat-value">Rp{{ number_format($totalValue, 0, ',', '.') }}</strong>
        </div>
        <div class="op-stat stat-total">
            <span class="op-stat-label">Total Pesanan</span>
            <strong class="op-stat-value">{{ number_format($totalOrders, 0, ',', '.') }}</strong>
        </div>
        <div class="op-stat stat-delivery">
            <span class="op-stat-label">Belum Diantar</span>
            <strong class="op-stat-value">{{ number_format($notDelivered, 0, ',', '.') }}</strong>
        </div>
        <div class="op-stat stat-unpaid">
            <span class="op-stat-label">Belum Bayar</span>
            <strong class="op-stat-value">Rp{{ number_format($unpaidAmount, 0, ',', '.') }}</strong>
        </div>
        <div class="op-stat stat-paid">
            <span class="op-stat-label">Sudah Dibayar</span>
            <strong class="op-stat-value">Rp{{ number_format($totalPaid, 0, ',', '.') }}</strong>
        </div>
        <div class="op-stat stat-cash">
            <span class="op-stat-label">Cash</span>
            <strong class="op-stat-value">Rp{{ number_format($cashTotal, 0, ',', '.') }}</strong>
        </div>
        <div class="op-stat stat-qris">
            <span class="op-stat-label">QRIS</span>
            <strong class="op-stat-value">Rp{{ number_format($qrisTotal, 0, ',', '.') }}</strong>
        </div>
    </div>

    {{-- FORM TAMBAH PESANAN --}}
    <section class="op-panel op-form op-create-panel" id="opCreatePanel">
        <div class="op-panel-head">
            <h3>Pesanan Baru</h3>
            <button type="button" class="op-btn op-outline" onclick="opToggleCreate()">
                Tutup
            </button>
        </div>

        <div class="op-panel-body">
            <p class="op-create-intro">Buat transaksi baru dengan memilih menu di bawah. Tekan menu untuk menambahkannya ke pesanan, lalu atur jumlahnya sebelum disimpan.</p>
            <form method="POST" action="{{ route('pesanan.store') }}" id="opCreateForm">
                @csrf

                <input type="hidden" name="order_day_id" value="{{ $selectedDay->id }}">

                <div class="op-fields">
                    <div class="op-field">
                        <label>Nomor Meja / Nama Pelanggan (Opsional)</label>
                        <input name="customer_name" maxlength="100" placeholder="Masukkan nama pelanggan / nomor meja">
                    </div>
                </div>

                <div class="op-menu-section">
                    <div class="op-field">
                        <label>Pilih Menu</label>
                    </div>
                    <p class="op-menu-hint">Pilih satu atau beberapa menu. Menu yang sama bisa ditekan kembali untuk menambah jumlah.</p>
                    <div class="op-menu-search-wrap">
                        <input type="search" class="op-menu-search" id="opMenuSearch" placeholder="Cari nama menu..." autocomplete="off" aria-label="Cari menu">
                    </div>

                    @forelse($menuCategories as $category => $categoryMenus)
                        <div class="op-category">{{ $category }}</div>

                        <div class="op-menu-grid">
                            @foreach($categoryMenus as $menu)
                                <button type="button"
                                        class="op-menu"
                                        data-menu-id="{{ $menu->id }}"
                                        onclick="opAddMenu({{ $menu->id }}, @js($menu->nama_menu), {{ (float) $menu->harga }})">
                                    <strong>{{ $menu->nama_menu }}</strong>
                                    <span>Rp{{ number_format($menu->harga, 0, ',', '.') }}</span>
                                </button>
                            @endforeach
                        </div>
                    @empty
                        <div class="op-empty">
                            Belum ada menu aktif. Tambahkan menu melalui halaman Produk.
                        </div>
                    @endforelse
                </div>

                <div class="op-category op-selected-heading">Menu yang dipilih</div>

                <div class="op-selected" id="opSelected">
                    <div class="op-empty">Belum ada menu dipilih.</div>
                </div>

                <div class="op-field" style="margin-top:15px">
                    <label>Catatan Pesanan (Opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Catatan tambahan..."></textarea>
                </div>

                <div class="op-form-bottom">
                    <div class="op-total">
                        Total: <span id="opTotal">Rp0</span>
                    </div>
                    <button type="submit" class="op-btn op-primary">Simpan Pesanan</button>
                </div>
            </form>
        </div>
    </section>

    {{-- DAFTAR PESANAN DAN FILTER --}}
    <div class="op-toolbar">
        <h3>
            Daftar Pesanan
            <span>· {{ \Carbon\Carbon::parse($selectedDay->work_date)->locale('id')->translatedFormat('d F Y') }}</span>
        </h3>

        <form method="GET" action="{{ route('pesanan.index') }}" class="op-filter-form">
            <input type="hidden" name="hari" value="{{ $selectedDay->id }}">

            <input class="op-search"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari pesanan / pelanggan">

            <div class="op-status-filters">
                <button class="op-filter {{ request('order_status', '') === '' ? 'active' : '' }}"
                        type="submit" name="order_status" value="">
                    Semua Status
                </button>

                <button class="op-filter {{ request('order_status') === 'dibuat' ? 'active' : '' }}"
                        type="submit" name="order_status" value="dibuat">
                    Belum Diantar
                </button>

                <button class="op-filter {{ request('order_status') === 'sudah_diantar' ? 'active' : '' }}"
                        type="submit" name="order_status" value="sudah_diantar">
                    Sudah Diantar
                </button>
            </div>

            <button class="op-btn op-light" type="submit">Terapkan</button>

            <button type="button" class="op-btn op-primary op-add-order" onclick="opToggleCreate()">
                <span aria-hidden="true">＋</span>
                Tambah Pesanan
            </button>
        </form>
    </div>

    {{-- CARD PESANAN --}}
    @if($orders->count())
        <div class="op-cards">
            @foreach($orders as $order)
                @php
                    $summary = $paymentSummaries[$order->id] ?? [
                        'total' => 0,
                        'paid' => 0,
                        'remaining' => 0,
                        'status' => 'belum_bayar'
                    ];

                    $statusClass = match($summary['status']) {
                        'lunas' => 'paid',
                        'sebagian' => 'partial',
                        default => ''
                    };

                    $paymentBadge = match($summary['status']) {
                        'lunas' => 'op-green',
                        'sebagian' => 'op-yellow',
                        default => 'op-red'
                    };
                @endphp

                <article class="op-card {{ $statusClass }}">
                    <div class="op-card-top">
                        <div>
                            <div class="op-number">{{ $order->order_number }}</div>
                            <div class="op-time">{{ $order->created_at->format('H:i') }}</div>
                        </div>

                        <div class="op-badges">
                            <span class="op-badge {{ $paymentBadge }}">
                                {{ $summary['status'] === 'lunas'
                                    ? 'Lunas'
                                    : ($summary['status'] === 'sebagian' ? 'Sebagian' : 'Belum Bayar') }}
                            </span>

                            <span class="op-badge {{ $order->order_status === 'sudah_diantar' ? 'op-blue' : 'op-gray' }}">
                                {{ $order->order_status === 'sudah_diantar' ? 'Sudah Diantar' : 'Belum Diantar' }}
                            </span>
                        </div>
                    </div>

                    <div class="op-customer">
                        {{ $order->customer_name ?: 'Pelanggan Umum' }}
                    </div>

                    @if($order->table_number)
                        <div class="op-customer-sub">
                            Meja / Nomor: {{ $order->table_number }}
                        </div>
                    @endif

                    <div class="op-items">
                        @foreach($order->items as $item)
                            @php
                                $itemSummary = $itemPaymentSummaries[$item->id] ?? [
                                    'paid_quantity' => 0,
                                    'remaining_quantity' => $item->quantity,
                                    'status' => 'belum_bayar'
                                ];
                            @endphp

                            <div class="op-item">
                                <div>
                                    <div class="op-item-name">{{ $item->menu_name }}</div>
                                    <div class="op-item-meta">
                                        {{ $item->quantity }} × Rp{{ number_format($item->unit_price, 0, ',', '.') }}
                                    </div>
                                    <span class="op-item-status {{ $itemSummary['status'] === 'lunas' ? 'done' : 'pending' }}">
                                        @if($itemSummary['status'] === 'lunas')
                                            Lunas
                                        @elseif($itemSummary['paid_quantity'] > 0)
                                            Dibayar {{ $itemSummary['paid_quantity'] }}/{{ $item->quantity }}
                                        @else
                                            Belum bayar
                                        @endif
                                    </span>
                                </div>
                                <strong>Rp{{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}</strong>
                            </div>
                        @endforeach

                    </div>

                    @if($order->notes)
                        <details class="op-more-items" style="margin-top:7px">
                            <summary>Catatan pesanan</summary>
                            <div style="padding:0 0 8px;color:#68756B;font-size:10px;line-height:1.5">
                                {{ $order->notes }}
                            </div>
                        </details>
                    @endif

                    <div class="op-card-total">
                        <span>
                            Dibayar Rp{{ number_format($summary['paid'], 0, ',', '.') }}
                            <br>
                            <span style="display:inline-block;margin-top:4px">
                                Sisa Rp{{ number_format($summary['remaining'], 0, ',', '.') }}
                            </span>
                        </span>

                        <strong>Rp{{ number_format($summary['total'], 0, ',', '.') }}</strong>
                    </div>

                    {{-- FORM PEMBAYARAN --}}
                    @if($summary['remaining'] > 0)
                        <details class="op-payment">
                            <summary>Catat Pembayaran</summary>

                            <form class="op-payment-form"
                                  method="POST"
                                  action="{{ route('pesanan.pembayaran', $order->id) }}">
                                @csrf

                                @foreach($order->items as $item)
                                    @php
                                        $itemSummary = $itemPaymentSummaries[$item->id];
                                    @endphp

                                    @if($itemSummary['remaining_quantity'] > 0)
                                        <label class="op-pay-item">
                                            <input type="checkbox" onchange="opTogglePayItem(this)">

                                            <span>
                                                <strong>{{ $item->menu_name }}</strong>
                                                <br>
                                                Sisa {{ $itemSummary['remaining_quantity'] }} unit
                                            </span>

                                            <input type="number"
                                                   name="items[{{ $loop->index }}][quantity_paid]"
                                                   min="1"
                                                   max="{{ $itemSummary['remaining_quantity'] }}"
                                                   value="{{ $itemSummary['remaining_quantity'] }}"
                                                   disabled>

                                            <input type="hidden"
                                                   name="items[{{ $loop->index }}][order_item_id]"
                                                   value="{{ $item->id }}"
                                                   disabled>
                                        </label>
                                    @endif
                                @endforeach

                                <select class="op-payment-select" name="payment_method" required>
                                    <option value="cash">Cash / Tunai</option>
                                    <option value="qris">QRIS</option>
                                </select>

                                <button type="submit"
                                        class="op-btn op-primary"
                                        style="width:100%;margin-top:10px">
                                    Simpan Pembayaran
                                </button>
                            </form>
                        </details>
                    @endif

                    {{-- FORM EDIT PESANAN --}}
                    <details class="op-edit" data-edit-details>
                        <summary>Edit Pesanan</summary>

                        <form class="op-edit-form"
                              method="POST"
                              action="{{ route('pesanan.update', $order->id) }}"
                              data-pin-protected="{{ $summary['paid'] > 0 ? '1' : '0' }}">
                            @csrf
                            @method('PUT')

                            <div class="op-edit-fields">
                                <div class="op-edit-field full">
                                    <label>Nama Pelanggan / Nomor Meja</label>
                                    <input type="text"
                                           name="customer_name"
                                           maxlength="100"
                                           value="{{ $order->customer_name }}"
                                           placeholder="Pelanggan Umum / Meja 03">
                                </div>

                                <div class="op-edit-field full">
                                    <label>Catatan Pesanan</label>
                                    <textarea name="notes" rows="2">{{ $order->notes }}</textarea>
                                </div>
                            </div>

                            <div class="op-category">Menu Pesanan</div>

                            @php
                                $editNextIndex = $order->items->count();
                            @endphp

                            <div class="op-edit-items"
                                 data-edit-items
                                 data-next-index="{{ $editNextIndex }}">
                                @foreach($order->items as $item)
                                    @php
                                        $itemPaidDetails = $order->payments->flatMap(function ($payment) use ($item) {
                                            return $payment->details
                                                ->where('order_item_id', $item->id)
                                                ->map(function ($detail) use ($payment) {
                                                    return [
                                                        'quantity' => (int) $detail->quantity_paid,
                                                        'method' => strtolower($payment->payment_method),
                                                    ];
                                                });
                                        });

                                        $itemPaidQuantity = (int) $itemPaidDetails->sum('quantity');
                                        $itemPaymentMethod = $itemPaidDetails->first()['method'] ?? 'cash';
                                    @endphp

                                    <div class="op-edit-item" data-edit-row>
                                        <div class="op-edit-item-main">
                                            <select name="items[{{ $loop->index }}][menu_id]" required>
                                                @if(!$menus->contains('id', $item->menu_id))
                                                    <option value="{{ $item->menu_id }}" selected>
                                                        {{ $item->menu_name }} — Rp{{ number_format($item->unit_price, 0, ',', '.') }} (menu nonaktif)
                                                    </option>
                                                @endif

                                                @foreach($menus as $menu)
                                                    <option value="{{ $menu->id }}"
                                                        {{ (int) $item->menu_id === (int) $menu->id ? 'selected' : '' }}>
                                                        {{ $menu->nama_menu }} — Rp{{ number_format($menu->harga, 0, ',', '.') }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <input type="number"
                                                   name="items[{{ $loop->index }}][quantity]"
                                                   min="1"
                                                   value="{{ $item->quantity }}"
                                                   required
                                                   aria-label="Jumlah menu">
                                        </div>

                                        <input type="hidden" name="items[{{ $loop->index }}][id]" value="{{ $item->id }}">
                                        <input type="hidden" name="items[{{ $loop->index }}][notes]" value="{{ $item->notes }}">

                                        <div class="op-edit-payment-row">
                                            <label>
                                                Sudah dibayar
                                                <input type="number"
                                                       name="items[{{ $loop->index }}][paid_quantity]"
                                                       min="0"
                                                       max="{{ $item->quantity }}"
                                                       value="{{ min($itemPaidQuantity, $item->quantity) }}">
                                            </label>

                                            <label>
                                                Metode
                                                <select name="items[{{ $loop->index }}][payment_method]">
                                                    <option value="cash" {{ $itemPaymentMethod === 'cash' ? 'selected' : '' }}>Cash</option>
                                                    <option value="qris" {{ $itemPaymentMethod === 'qris' ? 'selected' : '' }}>QRIS</option>
                                                </select>
                                            </label>

                                            <button type="button"
                                                    class="op-edit-remove"
                                                    onclick="opRemoveEditItem(this)">Hapus</button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <button type="button"
                                    class="op-btn op-outline"
                                    style="width:100%;margin-top:8px"
                                    onclick="opAddEditItem(this)">+ Tambah Menu</button>

                            <small class="op-edit-hint">
                                Jumlah dibayar akan disesuaikan dengan jumlah menu terbaru. Jika menu dihapus atau diganti, pembayaran pada menu tersebut ikut dibatalkan.
                            </small>

                            <input type="hidden" name="protection_pin" value="">

                            <div class="op-edit-actions">
                                <button type="submit" class="op-btn op-primary">Simpan Perubahan</button>
                                <button type="button" class="op-btn op-outline" onclick="opCancelEdit(this)">Batal</button>
                            </div>
                        </form>
                    </details>

                    {{-- AKSI PESANAN --}}
                    <div class="op-card-actions">
                        <form method="POST" action="{{ route('pesanan.status', $order->id) }}">
                            @csrf
                            @method('PATCH')

                            <input type="hidden"
                                   name="order_status"
                                   value="{{ $order->order_status === 'dibuat' ? 'sudah_diantar' : 'dibuat' }}">

                            <button class="op-btn op-light" type="submit">
                                {{ $order->order_status === 'dibuat' ? 'Tandai Diantar' : 'Belum Diantar' }}
                            </button>
                        </form>

                        <form method="POST"
                              action="{{ route('pesanan.destroy', $order->id) }}"
                              data-pin-protected="{{ $summary['paid'] > 0 ? '1' : '0' }}">
                            @csrf
                            @method('DELETE')

                            <input type="hidden" name="protection_pin" value="">

                            <button class="op-btn op-danger" type="submit">Hapus</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <div style="margin-top:17px">
            {{ $orders->links() }}
        </div>
    @else
        <div class="op-empty">
            <strong>Belum ada pesanan pada lembar ini.</strong>
            Klik Tambah Pesanan untuk mulai mencatat transaksi.
        </div>
    @endif
</div>

<div class="op-pin-overlay" id="opPinOverlay" aria-hidden="true">
    <div class="op-pin-dialog" role="dialog" aria-modal="true" aria-labelledby="opPinTitle">
        <h3 id="opPinTitle">Verifikasi PIN</h3>
        <p>Pesanan ini sudah memiliki pembayaran. Masukkan PIN untuk melanjutkan aksi.</p>
        <input type="password"
               id="opPinInput"
               inputmode="numeric"
               autocomplete="off"
               placeholder="Masukkan PIN"
               aria-label="PIN verifikasi">
        <div class="op-pin-error" id="opPinError">PIN wajib diisi.</div>
        <div class="op-pin-actions">
            <button type="button" class="op-btn op-outline" onclick="opClosePinModal()">Batal</button>
            <button type="button" class="op-btn op-primary" onclick="opConfirmPin()">Lanjutkan</button>
        </div>
    </div>
</div>

<script>
    const opSelectedItems = new Map();

    // NOTIFIKASI SUKSES HILANG OTOMATIS SETELAH 3,2 DETIK
    let opToastTimer = null;

    function opCloseToast() {
        const toast = document.getElementById('opSuccessToast');
        if (!toast) return;

        toast.classList.add('is-hiding');

        window.setTimeout(() => {
            toast.remove();
        }, 280);

        if (opToastTimer) {
            window.clearTimeout(opToastTimer);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const toast = document.getElementById('opSuccessToast');

        if (toast) {
            opToastTimer = window.setTimeout(opCloseToast, 3200);
        }
    });

    function opToggleCreate() {
        const panel = document.getElementById('opCreatePanel');
        panel.classList.toggle('open');

        if (panel.classList.contains('open')) {
            panel.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }

    function opMoney(value) {
        return 'Rp' + Number(value).toLocaleString('id-ID');
    }

    function opEscape(value) {
        return String(value).replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char]));
    }

    // PENCARIAN MENU PADA FORM PESANAN BARU
    const opMenuSearch = document.getElementById('opMenuSearch');
    if (opMenuSearch) {
        opMenuSearch.addEventListener('input', function () {
            const keyword = this.value.trim().toLocaleLowerCase('id');
            document.querySelectorAll('#opCreatePanel .op-menu').forEach(button => {
                const matched = button.textContent.toLocaleLowerCase('id').includes(keyword);
                button.style.display = matched ? '' : 'none';
            });
            document.querySelectorAll('#opCreatePanel .op-menu-grid').forEach(grid => {
                const visible = [...grid.querySelectorAll('.op-menu')].some(button => button.style.display !== 'none');
                const category = grid.previousElementSibling;
                if (category && category.classList.contains('op-category')) {
                    category.style.display = visible ? '' : 'none';
                }
                grid.style.display = visible ? '' : 'none';
            });
        });
    }

    function opAddMenu(id, name, price) {
        if (opSelectedItems.has(id)) {
            opSelectedItems.get(id).quantity++;
        } else {
            opSelectedItems.set(id, {
                id,
                name,
                price,
                quantity: 1
            });
        }

        opRenderSelected();
        opUpdateMenuSelection();
    }

    function opUpdateMenuSelection() {
        document.querySelectorAll('.op-menu[data-menu-id]').forEach(button => {
            const selected = opSelectedItems.has(Number(button.dataset.menuId));

            button.classList.toggle('selected', selected);

            const oldMark = button.querySelector('.op-menu-mark');
            if (oldMark) oldMark.remove();

            if (selected) {
                const mark = document.createElement('span');
                mark.className = 'op-menu-mark';
                mark.textContent = '✓ Dipilih';
                button.appendChild(mark);
            }
        });
    }

    function opChangeQuantity(id, amount) {
        const item = opSelectedItems.get(id);
        if (!item) return;

        item.quantity += amount;

        if (item.quantity <= 0) {
            opSelectedItems.delete(id);
        }

        opRenderSelected();
        opUpdateMenuSelection();
    }

    function opRenderSelected() {
        const container = document.getElementById('opSelected');
        const totalElement = document.getElementById('opTotal');

        container.innerHTML = '';

        let total = 0;
        let index = 0;

        if (opSelectedItems.size === 0) {
            container.innerHTML = '<div class="op-empty">Belum ada menu dipilih.</div>';
        }

        opSelectedItems.forEach(item => {
            total += item.price * item.quantity;

            const row = document.createElement('div');
            row.className = 'op-selected-row';

            row.innerHTML = `
                <div>
                    <strong>${opEscape(item.name)}</strong>
                    <div class="op-customer-sub">
                        ${opMoney(item.price)} / item
                    </div>
                </div>

                <div class="op-qty">
                    <button type="button" data-minus>−</button>
                    <span>${item.quantity}</span>
                    <button type="button" data-plus>+</button>
                </div>

                <button type="button"
                        class="op-remove"
                        aria-label="Hapus">×</button>

                <input type="hidden"
                       name="items[${index}][menu_id]"
                       value="${item.id}">

                <input type="hidden"
                       name="items[${index}][quantity]"
                       value="${item.quantity}">
            `;

            row.querySelector('[data-minus]').onclick = () =>
                opChangeQuantity(item.id, -1);

            row.querySelector('[data-plus]').onclick = () =>
                opChangeQuantity(item.id, 1);

            row.querySelector('.op-remove').onclick = () => {
                opSelectedItems.delete(item.id);
                opRenderSelected();
                opUpdateMenuSelection();
            };

            container.appendChild(row);
            index++;
        });

        totalElement.textContent = opMoney(total);
    }

    document.getElementById('opCreateForm').addEventListener('submit', function(event) {
        if (opSelectedItems.size === 0) {
            event.preventDefault();
            alert('Pilih minimal satu menu terlebih dahulu.');
        }
    });

    function opTogglePayItem(checkbox) {
        const row = checkbox.closest('.op-pay-item');

        const inputs = row.querySelectorAll(
            'input:not([type=checkbox])'
        );

        inputs.forEach(input => {
            input.disabled = !checkbox.checked;
        });
    }

    let opPendingProtectedForm = null;

    function opOpenPinModal(form) {
        opPendingProtectedForm = form;

        const overlay = document.getElementById('opPinOverlay');
        const input = document.getElementById('opPinInput');
        const error = document.getElementById('opPinError');

        input.value = '';
        error.classList.remove('is-visible');
        overlay.classList.add('is-open');
        overlay.setAttribute('aria-hidden', 'false');

        window.setTimeout(() => input.focus(), 30);
    }

    function opClosePinModal() {
        const overlay = document.getElementById('opPinOverlay');
        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
        document.getElementById('opPinInput').value = '';
        document.getElementById('opPinError').classList.remove('is-visible');
        opPendingProtectedForm = null;
    }

    function opConfirmPin() {
        const input = document.getElementById('opPinInput');
        const error = document.getElementById('opPinError');
        const pin = input.value.trim();

        if (!pin) {
            error.classList.add('is-visible');
            input.focus();
            return;
        }

        if (!opPendingProtectedForm) {
            opClosePinModal();
            return;
        }

        const pinField = opPendingProtectedForm.querySelector('input[name="protection_pin"]');

        if (pinField) {
            pinField.value = pin;
        }

        const form = opPendingProtectedForm;
        opPendingProtectedForm = null;

        document.getElementById('opPinOverlay').classList.remove('is-open');
        document.getElementById('opPinOverlay').setAttribute('aria-hidden', 'true');

        // Submit langsung setelah PIN dimasukkan, tanpa memicu konfirmasi browser.
        HTMLFormElement.prototype.submit.call(form);
    }

    document.getElementById('opPinInput').addEventListener('keydown', function(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            opConfirmPin();
        }

        if (event.key === 'Escape') {
            opClosePinModal();
        }
    });

    function opAddEditItem(button) {
        const form = button.closest('form');
        const container = form.querySelector('[data-edit-items]');

        let index = Number(container.dataset.nextIndex || 0);
        container.dataset.nextIndex = String(index + 1);

        const options = @js($menus->map(fn ($menu) => [
            'id' => $menu->id,
            'name' => $menu->nama_menu,
            'price' => (float) $menu->harga,
        ])->values());

        if (!options.length) {
            alert('Belum ada menu aktif.');
            return;
        }

        const row = document.createElement('div');
        row.className = 'op-edit-item';
        row.setAttribute('data-edit-row', '');

        const main = document.createElement('div');
        main.className = 'op-edit-item-main';

        const select = document.createElement('select');
        select.name = `items[${index}][menu_id]`;
        select.required = true;

        options.forEach(menu => {
            const option = document.createElement('option');
            option.value = menu.id;
            option.textContent = `${menu.name} — ${opMoney(menu.price)}`;
            select.appendChild(option);
        });

        const quantity = document.createElement('input');
        quantity.type = 'number';
        quantity.name = `items[${index}][quantity]`;
        quantity.min = '1';
        quantity.value = '1';
        quantity.required = true;
        quantity.setAttribute('aria-label', 'Jumlah menu');

        main.append(select, quantity);

        const payment = document.createElement('div');
        payment.className = 'op-edit-payment-row';

        payment.innerHTML = `
            <label>Sudah dibayar
                <input type="number"
                       name="items[${index}][paid_quantity]"
                       min="0"
                       max="1"
                       value="0">
            </label>

            <label>Metode
                <select name="items[${index}][payment_method]">
                    <option value="cash">Cash</option>
                    <option value="qris">QRIS</option>
                </select>
            </label>

            <button type="button"
                    class="op-edit-remove"
                    onclick="opRemoveEditItem(this)">Hapus</button>
        `;

        row.append(main, payment);
        container.appendChild(row);
    }

    function opRemoveEditItem(button) {
        const row = button.closest('[data-edit-row]');
        if (row) row.remove();
    }

    function opCancelEdit(button) {
        const details = button.closest('details');
        const form = button.closest('form');

        form.reset();
        details.open = false;
    }

    document.querySelectorAll('.op-edit-form').forEach(form => {
        form.addEventListener('submit', function(event) {
            const rows = form.querySelectorAll('[data-edit-row]');

            if (!rows.length) {
                event.preventDefault();
                alert('Pesanan harus memiliki minimal satu menu.');
                return;
            }

            for (const row of rows) {
                const quantity = Number(
                    row.querySelector('input[name$="[quantity]"]').value
                );

                const paid = row.querySelector('input[name$="[paid_quantity]"]');
                paid.max = String(quantity);

                if (Number(paid.value) > quantity) {
                    event.preventDefault();
                    alert('Jumlah yang sudah dibayar tidak boleh melebihi jumlah menu.');
                    paid.focus();
                    return;
                }
            }
        });
    });

    document.querySelectorAll('.op-payment-form').forEach(form => {
        form.addEventListener('submit', function(event) {
            const checked = form.querySelectorAll(
                'input[type=checkbox]:checked'
            );

            if (checked.length === 0) {
                event.preventDefault();
                alert('Pilih minimal satu menu yang akan dibayar.');
            }
        });
    });

    // Dijalankan setelah validasi form edit agar PIN tidak muncul jika form tidak valid.
    document.querySelectorAll('form[data-pin-protected]').forEach(form => {
        form.addEventListener('submit', function(event) {
            if (event.defaultPrevented) return;

            if (form.dataset.pinProtected === '1') {
                event.preventDefault();
                opOpenPinModal(form);
            }
        });
    });
</script>
@endsection
