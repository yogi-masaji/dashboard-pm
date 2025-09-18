<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kanban Board</title>
    {{-- Library & CSS Utama --}}
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/litepicker/dist/litepicker.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css" />

    {{-- Style dari Trello 9.html yang disesuaikan --}}
    <style>
        :root {
            --board-bg: #fff;
            --column-bg: #f1f2f4;
            --card-bg: #fff;
            --text-dark: #172b4d;
            --text-light: #5e6c84;
            --border-color: #dfe1e6;
            --hover-light: #e9ebee;
            --primary-blue: #0079bf;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--board-bg);
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
        }

        .top-navbar {
            display: flex;
            align-items: center;
            padding: 0 20px;
            height: 50px;
            background-color: #1c1c21;
            border-bottom: 1px solid #3a3a3a;
            color: #fff;
            flex-shrink: 0;
            z-index: 200;
        }

        .navbar-title {
            font-size: 18px;
            font-weight: 600;
        }

        .app-container {
            display: flex;
            flex-grow: 1;
            overflow: hidden;
        }

        .sidebar {
            width: 260px;
            background-color: #f7f8fa;
            border-right: 1px solid var(--border-color);
            padding: 20px;
            flex-shrink: 0;
        }

        .sidebar-header {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
        }

        .sidebar-nav-item {
            display: block;
            padding: 8px 12px;
            border-radius: 4px;
            text-decoration: none;
            color: var(--text-dark);
            margin-bottom: 4px;
            font-size: 14px;
            cursor: pointer;
        }

        .sidebar-nav-item:hover {
            background-color: var(--hover-light);
        }

        .sidebar-nav-item.create-board {
            font-weight: 500;
        }

        .sidebar-nav-item.active {
            background-color: #e4f0f6;
            color: var(--primary-blue);
            font-weight: bold;
        }

        .sidebar-nav-item.disabled {
            display: none;
        }

        .content-wrapper {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .content-header {
            display: flex;
            align-items: center;
            padding: 10px 20px;
            height: 60px;
            flex-shrink: 0;
        }

        .board-title {
            font-size: 20px;
            font-weight: 600;
            margin-right: auto;
        }

        .main-content {
            flex-grow: 1;
            overflow: auto;
        }

        .main-content::-webkit-scrollbar {
            width: 12px;
            height: 12px;
        }

        .main-content::-webkit-scrollbar-track {
            background: var(--hover-light);
        }

        .main-content::-webkit-scrollbar-thumb {
            background-color: #bdc3c7;
            border-radius: 10px;
            border: 2px solid var(--hover-light);
        }

        .division-header {
            padding: 10px 15px;
            background-color: #e9ecef;
            color: var(--text-light);
            font-weight: bold;
            border-radius: 5px;
            margin: 10px 20px 0;
            text-transform: uppercase;
            font-size: 14px;
        }

        .kanban-board {
            display: flex;
            gap: 10px;
            padding: 20px;
            min-height: 100%;
            width: fit-content;
            align-items: flex-start;
        }

        .kanban-board.hidden {
            display: none;
        }

        .column {
            min-width: 280px;
            width: 280px;
            background: var(--column-bg);
            border-radius: 8px;
            padding: 8px;
            display: flex;
            flex-direction: column;
            max-height: calc(100vh - 120px);
        }

        .column-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 8px;
            margin-bottom: 10px;
            font-weight: 600;
            font-size: 14px;
            color: var(--text-dark);
        }

        .column-title-wrapper {
            flex-grow: 1;
        }

        .column-title {
            cursor: pointer;
            padding: 4px;
            border-radius: 3px;
        }

        .column-title:hover {
            background-color: #dfe1e6;
        }

        .column-title-input {
            display: none;
            width: 100%;
            padding: 4px;
            border: 2px solid var(--primary-blue);
            border-radius: 3px;
            font-size: 14px;
            font-weight: 600;
        }

        .cards-container {
            flex-grow: 1;
            min-height: 50px;
            overflow-y: auto;
            padding: 0 4px;
        }

        .card {
            background: var(--card-bg);
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 1px rgba(9, 30, 66, .25);
            border: 1px solid var(--border-color);
        }

        .card:hover {
            border-color: var(--primary-blue);
        }

        .card-header {
            display: flex;
            gap: 8px;
            align-items: flex-start;
        }

        .card-title-container {
            flex-grow: 1;
        }

        .card-title {
            font-size: 14px;
            font-weight: 500;
            line-height: 1.4;
            overflow-wrap: break-word;
            cursor: text;
        }

        .card-title-edit {
            width: 100%;
            padding: 4px 6px;
            margin: -4px -6px;
            border: 2px solid var(--primary-blue);
            border-radius: 4px;
            outline: none;
            font-family: inherit;
            font-size: 14px;
            font-weight: 500;
            line-height: 1.4;
            resize: none;
            overflow: hidden;
            background-color: var(--card-bg);
            display: none;
        }

        .card.completed .card-title {
            text-decoration: line-through;
            color: var(--text-light);
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            color: var(--text-light);
            margin-top: 8px;
        }

        .card-assignees {
            display: flex;
            gap: -8px;
        }

        .assignee-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #555;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 600;
            color: #fff;
            border: 2px solid var(--card-bg);
        }

        .card-date-range {
            font-size: 11px;
            color: var(--text-light);
            padding: 2px 6px;
            background-color: var(--column-bg);
            border-radius: 4px;
        }

        .card-date-range.overdue {
            color: #fff;
            background-color: #ef4444;
        }

        .card-footer {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--text-light);
            margin-top: 8px;
        }

        .add-card {
            padding: 10px;
            background: transparent;
            border: none;
            border-radius: 6px;
            color: var(--text-light);
            cursor: pointer;
            text-align: left;
            font-size: 14px;
            transition: all 0.2s ease;
            flex-shrink: 0;
            margin-top: 8px;
        }

        .add-card:hover {
            background-color: var(--border-color);
            color: var(--text-dark);
        }

        .sortable-ghost {
            background: #cce5ff;
            border: 1px dashed var(--primary-blue);
        }

        #add-column-container {
            min-width: 280px;
            background-color: #f1f2f4;
            border-radius: 8px;
            height: fit-content;
        }

        #add-column-btn {
            width: 100%;
            padding: 15px;
            background: transparent;
            border: none;
            border-radius: 8px;
            color: var(--text-light);
            font-size: 14px;
            text-align: left;
            cursor: pointer;
        }

        #add-column-btn:hover {
            background-color: #dfe1e6;
            color: var(--text-dark);
        }

        #add-column-form {
            display: none;
            padding: 8px;
        }

        #new-column-name {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 2px solid var(--primary-blue);
            border-radius: 4px;
        }

        #add-column-form .btn-primary {
            background: var(--primary-blue);
        }

        #add-column-form .btn-secondary {
            background: none;
            color: var(--text-light);
            padding: 8px;
        }

        .card-complete-marker {
            width: 20px;
            height: 20px;
            border: 2px solid #ccc;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .card-complete-marker:hover {
            border-color: #0079bf;
        }

        .card-complete-marker svg {
            width: 12px;
            height: 12px;
            stroke: #fff;
            stroke-width: 2.5;
            display: none;
        }

        .card.completed .card-complete-marker {
            background-color: #10b981;
            border-color: #10b981;
        }

        .card.completed .card-complete-marker svg {
            display: block;
        }

        .card-labels {
            display: flex;
            gap: 4px;
            margin-top: 8px;
            flex-wrap: wrap;
        }

        .label-pill-sm {
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            color: white;
        }

        /* --- View Switcher --- */
        .view-switcher {
            position: relative;
            margin-left: auto;
        }

        .view-switcher-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background-color: #4a4a4a;
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            color: #fff;
            cursor: pointer;
            font-size: 14px;
        }

        .view-switcher-btn:hover {
            background-color: #5a5a5a;
        }

        .view-switcher-btn svg {
            width: 16px;
            height: 16px;
        }

        .view-menu {
            display: none;
            position: absolute;
            top: 110%;
            right: 0;
            background-color: #2a2a2a;
            border: 1px solid #4a4a4a;
            border-radius: 8px;
            width: 200px;
            padding: 8px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            z-index: 100;
        }

        .view-menu.show {
            display: block;
        }

        .view-menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
            color: #fff;
        }

        .view-menu-item:hover {
            background-color: #3a3a3a;
        }

        .view-menu-item.active {
            background-color: #3b82f6;
        }

        .view-menu-item.active svg,
        .view-menu-item:hover svg {
            color: #fff;
        }

        .view-menu-item svg {
            width: 20px;
            height: 20px;
            color: #ccc;
        }

        /* --- TIMELINE STYLES --- */
        #timelineView {
            padding: 20px;
            height: 100%;
            display: flex;
            flex-direction: column;
            background-color: #1a1a1a;
            color: #fff;
        }

        #timelineView.hidden {
            display: none;
        }

        .timeline-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            flex-shrink: 0;
        }

        .timeline-nav button {
            background-color: #2a2a2a;
            border: 1px solid #4a4a4a;
            color: #fff;
            padding: 6px 12px;
            cursor: pointer;
        }

        .timeline-nav button:hover {
            background-color: #3a3a3a;
        }

        .timeline-nav button:first-child {
            border-radius: 6px 0 0 6px;
        }

        .timeline-nav button:last-child {
            border-radius: 0 6px 6px 0;
            border-left: none;
        }

        #todayBtn {
            border-left: none;
        }

        #currentMonthYear {
            font-size: 18px;
            font-weight: 600;
            margin: 0 20px;
            width: 150px;
            text-align: center;
        }

        .timeline-container {
            flex-grow: 1;
            overflow: auto;
            position: relative;
            border: 1px solid #3a3a3a;
            border-radius: 8px;
        }

        .timeline-grid {
            display: grid;
            grid-template-columns: 200px auto;
        }

        .timeline-sidebar {
            background-color: #2a2a2a;
            position: sticky;
            left: 0;
            z-index: 2;
            border-right: 1px solid #3a3a3a;
        }

        .timeline-sidebar-header {
            height: 60px;
            display: flex;
            align-items: center;
            padding: 0 15px;
            font-weight: 600;
            border-bottom: 1px solid #3a3a3a;
            position: sticky;
            top: 0;
            background-color: #2a2a2a;
        }

        .timeline-list-row {
            display: flex;
            align-items: flex-start;
            padding: 10px 15px;
            border-bottom: 1px solid #3a3a3a;
            font-size: 14px;
        }

        .timeline-main {
            position: relative;
        }

        .timeline-calendar-header {
            display: grid;
            position: sticky;
            top: 0;
            background-color: #1a1a1a;
            z-index: 1;
            border-bottom: 1px solid #3a3a3a;
        }

        .timeline-day {
            text-align: center;
            padding: 8px 0;
            border-right: 1px solid #3a3a3a;
        }

        .timeline-day-name {
            font-size: 10px;
            color: #888;
        }

        .timeline-day-number {
            font-size: 14px;
            font-weight: 600;
        }

        .timeline-day.today .timeline-day-number {
            background-color: #3b82f6;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .timeline-body {
            position: relative;
        }

        .timeline-grid-bg {
            display: grid;
            grid-auto-flow: column;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: -1;
        }

        .timeline-grid-col {
            border-right: 1px solid #3a3a3a;
        }

        .timeline-grid-row-bg {
            border-bottom: 1px solid #3a3a3a;
        }

        .timeline-task {
            position: absolute;
            height: 24px;
            background-color: #3a3a3a;
            border-radius: 4px;
            color: white;
            font-size: 12px;
            padding: 0 8px;
            display: flex;
            align-items: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: pointer;
            border: 1px solid #555;
            z-index: 1;
        }

        .timeline-task.completed {
            background: #10b981;
            text-decoration: line-through;
        }

        .timeline-task:hover {
            border-color: #3b82f6;
            z-index: 5;
        }

        /* --- MODAL STYLES --- */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .modal-content {
            background: #2a2a2a;
            border-radius: 8px;
            width: 90%;
            max-width: 850px;
            max-height: 90vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .modal-header {
            padding: 16px 24px;
            border-bottom: 1px solid #444;
            display: flex;
            align-items: center;
        }

        .modal-header-title {
            font-size: 18px;
            font-weight: 600;
            flex-grow: 1;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #888;
        }

        .close-btn:hover {
            color: #fff;
        }

        .modal-body {
            padding: 8px 24px 24px;
            display: flex;
            gap: 30px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .modal-main-content {
            flex: 2;
        }

        .modal-sidebar {
            flex: 1;
            min-width: 280px;
        }

        .modal-section {
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #ccc;
        }

        .input-field,
        .textarea-field {
            width: 100%;
            padding: 8px 12px;
            background: #3a3a3a;
            border: 1px solid #555;
            border-radius: 4px;
            color: #fff;
            font-size: 14px;
        }

        .input-field:focus,
        .textarea-field:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .textarea-field {
            min-height: 80px;
            resize: vertical;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background: #4b5563;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .pills-container {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .member-pill {
            display: flex;
            align-items: center;
            gap: 6px;
            background: #3a3a3a;
            border: 1px solid #555;
            border-radius: 20px;
            padding: 4px 8px 4px 4px;
            font-size: 13px;
        }

        .member-pill-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 600;
        }

        .remove-pill-btn {
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
            padding: 2px;
            margin-left: 4px;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            line-height: 1;
        }

        .remove-pill-btn:hover {
            background: #555;
            color: #fff;
        }

        .label-pill {
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .add-pill-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #3b82f6;
            border: none;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .add-pill-btn:hover {
            background: #2563eb;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background: #3a3a3a;
            border: 1px solid #555;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            border-radius: 4px;
            z-index: 10;
            width: 300px;
            max-height: 250px;
            overflow-y: auto;
            padding: 8px 0;
            margin-top: 5px;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-search {
            width: calc(100% - 16px);
            margin: 0 8px 8px;
            padding: 8px;
            border: 1px solid #555;
            border-radius: 3px;
            background: #2a2a2a;
            color: #fff;
        }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px 12px;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background: #4a4a4a;
        }

        .sidebar-header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .comment,
        .activity-item {
            display: flex;
            gap: 12px;
            margin-bottom: 15px;
        }

        .comment-avatar,
        .activity-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            font-size: 12px;
            font-weight: 600;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .comment-content,
        .activity-content {
            flex: 1;
        }

        .comment-author,
        .activity-author {
            font-weight: 700;
            font-size: 14px;
        }

        .comment-time,
        .activity-time {
            font-size: 12px;
            color: #888;
            margin-left: 8px;
        }

        .comment-text,
        .activity-text {
            font-size: 14px;
            line-height: 1.5;
            color: #ddd;
            margin-top: 4px;
        }

        .activity-container.hidden {
            display: none;
        }

        .labels-modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #2a2a2a;
            border-radius: 8px;
            width: 400px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .labels-modal-header {
            padding: 20px;
            border-bottom: 1px solid #444;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .labels-modal-body {
            padding: 20px;
        }

        .labels-list-container {
            margin-bottom: 20px;
        }

        .label-item-full {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px;
            margin-bottom: 8px;
            border-radius: 4px;
            cursor: pointer;
        }

        .label-item-full:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .label-checkbox-full {
            width: 16px;
            height: 16px;
            border-radius: 2px;
            border: 2px solid #555;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            cursor: pointer;
        }

        .label-checkbox-full.checked {
            background: #3b82f6;
            border-color: #3b82f6;
        }

        .label-checkbox-full.checked::after {
            content: '✓';
            color: white;
            font-size: 10px;
            font-weight: bold;
        }

        .label-display-full {
            flex: 1;
            height: 32px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            padding: 0 12px;
            font-size: 12px;
            font-weight: 500;
            color: white;
        }

        .label-edit-icon {
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
            padding: 6px;
            border-radius: 4px;
        }

        .label-edit-icon:hover {
            color: #fff;
            background: #555;
        }

        .create-label-btn-full {
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
            font-size: 14px;
            padding: 10px;
            border-radius: 4px;
            width: 100%;
            margin-top: 10px;
            border-top: 1px solid #444;
            padding-top: 15px;
        }

        .create-label-btn-full:hover {
            color: #fff;
            background: #3a3a3a;
        }

        .edit-label-modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #2a2a2a;
            border-radius: 8px;
            width: 350px;
        }

        .edit-label-header {
            padding: 16px;
            border-bottom: 1px solid #444;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .back-btn {
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
            font-size: 18px;
            padding: 4px;
        }

        .edit-label-title {
            font-size: 16px;
            font-weight: 600;
            flex: 1;
            text-align: center;
        }

        .edit-label-body {
            padding: 16px;
        }

        .label-preview {
            width: 100%;
            height: 40px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 500;
            color: white;
            margin-bottom: 20px;
        }

        .color-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 8px;
        }

        .color-swatch {
            width: 100%;
            padding-bottom: 100%;
            border-radius: 4px;
            cursor: pointer;
            border: 3px solid transparent;
        }

        .color-swatch.selected {
            border-color: #fff;
            transform: scale(0.9);
        }

        .edit-label-actions {
            padding: 16px;
            border-top: 1px solid #444;
            display: flex;
            gap: 10px;
            justify-content: space-between;
        }
    </style>
</head>

<body>
    <div class="top-navbar">
        <h1 class="navbar-title">Kanban</h1>
    </div>
    <div class="app-container">
        <div class="sidebar">
            <h2 class="sidebar-header">Boards</h2>
            <nav class="sidebar-nav" id="sidebar-nav">
                <a href="#" class="sidebar-nav-item create-board">+ Create Board</a>
            </nav>
        </div>
        <div class="content-wrapper">
            <div class="content-header">
                <h2 class="board-title" id="board-title">Loading...</h2>
                <div class="view-switcher">
                    <button class="view-switcher-btn" id="view-switcher-btn">
                        <svg id="viewIcon" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7"></rect>
                            <rect x="14" y="3" width="7" height="7"></rect>
                            <rect x="14" y="14" width="7" height="7"></rect>
                            <rect x="3" y="14" width="7" height="7"></rect>
                        </svg>
                        <span id="viewName">Board</span>
                    </button>
                    <div class="view-menu" id="view-menu">
                        <div class="view-menu-item active" data-view="board">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                            <span>Board</span>
                        </div>
                        <div class="view-menu-item" data-view="timeline">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <line x1="3" y1="12" x2="21" y2="12"></line>
                                <line x1="3" y1="6" x2="21" y2="6"></line>
                                <line x1="3" y1="18" x2="21" y2="18"></line>
                            </svg>
                            <span>Timeline</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="main-content">
                <div class="kanban-board" id="kanban-board">
                    <!-- Columns will be populated here by JS -->
                    <div id="add-column-container">
                        <button id="add-column-btn">+ Add another list</button>
                        <div id="add-column-form">
                            <input type="text" id="new-column-name" placeholder="Enter list title...">
                            <div>
                                <button class="btn btn-primary" id="add-column-submit">Add list</button>
                                <button class="btn btn-secondary" id="add-column-cancel">✕</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- TIMELINE VIEW -->
                <div id="timelineView" class="hidden">
                    <div class="timeline-header">
                        <div class="timeline-nav">
                            <button id="prevMonthBtn">&lt;</button>
                            <button id="todayBtn">Today</button>
                            <button id="nextMonthBtn">&gt;</button>
                        </div>
                        <div id="currentMonthYear"></div>
                    </div>
                    <div class="timeline-container" id="timelineContainer">
                        <!-- Timeline will be rendered here by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Board Modal -->
    <div id="createBoardModal" class="modal">
        <div class="modal-content" style="max-width: 400px; background: #f4f5f7; color: var(--text-dark);">
            <div class="modal-header" style="border-bottom: 1px solid var(--border-color);">
                <h3 class="modal-header-title">Create Board</h3>
                <button class="close-btn" style="color: #42526e;"
                    onclick="closeModal('createBoardModal')">&times;</button>
            </div>
            <div class="modal-body" style="display:block;">
                <input type="text" class="input-field" id="newBoardName" placeholder="Enter board title..."
                    style="background: #fafbfc; border-color: var(--border-color); color: var(--text-dark);">
            </div>
            <div class="modal-actions"
                style="background: #f4f5f7; padding: 10px 16px; border-top: 1px solid var(--border-color);">
                <button class="btn btn-secondary" onclick="closeModal('createBoardModal')">Cancel</button>
                <button class="btn btn-primary" id="createBoardSubmitBtn">Create</button>
            </div>
        </div>
    </div>

    <!-- Card Details Modal -->
    <div id="cardModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div id="modalCardTitle" class="modal-header-title">Loading card...</div>
                <button class="close-btn" onclick="closeModal('cardModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="modal-main-content">
                    <div class="modal-section">
                        <div class="section-title">Title</div>
                        <input type="text" class="input-field" id="cardTitle">
                    </div>
                    <div class="modal-section">
                        <div class="section-title">Description</div>
                        <textarea class="textarea-field" id="cardDescription" placeholder="Add a more detailed description..."></textarea>
                    </div>
                    <div class="modal-section members-section" style="position: relative;">
                        <div class="section-title">Members</div>
                        <div class="pills-container" id="selectedMembersDisplay"></div>
                        <div class="dropdown-menu" id="membersDropdown">
                            <input type="text" class="dropdown-search" id="membersSearch"
                                placeholder="Search members...">
                            <div id="membersListContainer"></div>
                        </div>
                    </div>
                    <div class="modal-section labels-section" style="position: relative;">
                        <div class="section-title">Labels</div>
                        <div class="pills-container" id="selectedLabelsDisplay"></div>
                    </div>
                    <div class="modal-section">
                        <div class="section-title">Dates</div>
                        <input type="text" class="input-field" id="dateRangePicker"
                            placeholder="Select start - end date">
                    </div>
                    <div class="modal-section">
                        <button class="btn btn-secondary" id="markAsCompleteBtn">
                            <span id="markAsCompleteBtnIcon">✓</span> Mark as complete
                        </button>
                    </div>
                </div>
                <div class="modal-sidebar">
                    <div class="sidebar-header-container">
                        <div class="section-title">Activity</div>
                        <button class="btn btn-secondary" id="toggleDetailsBtn"
                            style="padding: 4px 8px; font-size: 12px;">Hide details</button>
                    </div>
                    <div id="activityContainer" class="activity-container" style="margin-top: 20px;"></div>

                    <div class="section-title" style="margin-top: 20px;">Comments</div>
                    <div class="comment-input-area">
                        <textarea class="textarea-field" id="newCommentText" placeholder="Write a comment..." style="margin-bottom: 10px;"></textarea>
                        <button class="btn btn-primary" id="addCommentBtn">Comment</button>
                    </div>
                    <div id="commentsContainer" style="margin-top: 20px;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Labels Management Modal -->
    <div id="labelsModal" class="modal">
        <div class="labels-modal-content">
            <div class="labels-modal-header">
                <h3>Labels</h3>
                <button class="close-btn" onclick="closeModal('labelsModal')">&times;</button>
            </div>
            <div class="labels-modal-body">
                <div class="labels-list-container">
                    <div id="labelsListFull"></div>
                </div>
                <button class="create-label-btn-full" onclick="openEditLabelModal(null)">Create a new label</button>
            </div>
        </div>
    </div>

    <!-- Edit/Create Label Modal -->
    <div id="editLabelModal" class="modal">
        <div class="edit-label-modal-content">
            <div class="edit-label-header">
                <button class="back-btn" onclick="backToLabels()">&lt;</button>
                <div class="edit-label-title" id="editLabelTitle">Create label</div>
                <button class="close-btn" onclick="closeModal('editLabelModal')">&times;</button>
            </div>
            <div class="edit-label-body">
                <div class="section-title">Preview</div>
                <div class="label-preview" id="labelPreview">Label preview</div>
                <div class="section-title">Title</div>
                <input type="text" class="input-field" id="labelTitleInput">
                <div class="section-title" style="margin-top: 20px;">Colors</div>
                <div class="color-grid" id="colorGrid"></div>
            </div>
            <div class="edit-label-actions">
                <button class="btn btn-primary" id="saveLabelBtn">Save</button>
                <button class="btn btn-danger" id="deleteLabelBtn" style="display: none;">Delete</button>
            </div>
        </div>
    </div>

    <script>
        // --- GLOBAL STATE & CONFIG ---
        const USER = {
            role: '{{ Auth::user()->role }}',
            division: '{{ Auth::user()->division }}',
            name: '{{ Auth::user()->name }}'
        };

        let appState = {
            boards: [],
            activeBoard: null,
            activeBoardId: null,
            allMembers: {},
            currentCard: null,
            datePicker: null,
            editingLabelId: null,
            currentView: 'board',
            timelineDate: new Date(),
            availableLabels: [{
                    id: 'enhancement',
                    name: 'Enhancement',
                    color: '#3b82f6'
                },
                {
                    id: 'documentation',
                    name: 'Documentation',
                    color: '#8b5cf6'
                },
                {
                    id: 'bug',
                    name: 'Bug',
                    color: '#ef4444'
                },
                {
                    id: 'feature',
                    name: 'Feature',
                    color: '#10b981'
                }
            ],
            colorPalette: [
                '#10b981', '#3b82f6', '#8b5cf6', '#ef4444', '#f59e0b', '#ec4899',
                '#06b6d4', '#6b7280', '#d946ef', '#f97316', '#84cc16', '#22c55e'
            ]
        };

        // --- API HELPER ---
        const api = {
            async request(method, url, data = null) {
                const options = {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    }
                };
                if (data) {
                    options.body = JSON.stringify(data);
                }
                const response = await fetch(url, options);
                if (!response.ok) {
                    const errorData = await response.json();
                    console.error('API Error:', errorData);
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            },
            get(url) {
                return this.request('GET', url);
            },
            post(url, data) {
                return this.request('POST', url, data);
            },
            put(url, data) {
                return this.request('PUT', url, data);
            }
        };

        // --- INITIALIZATION ---
        document.addEventListener('DOMContentLoaded', initializeApp);

        async function initializeApp() {
            setupEventListeners();
            if (USER.role !== 'Manajer') {
                document.querySelector('.create-board').classList.add('disabled');
            }
            try {
                await loadInitialData();
                const lastBoardId = localStorage.getItem('lastActiveBoardId') || (appState.boards[0]?.id);
                if (lastBoardId) {
                    await switchBoard(lastBoardId);
                } else {
                    renderEmptyState();
                }
            } catch (error) {
                console.error("Initialization failed:", error);
                document.getElementById('board-title').textContent = "Error loading data.";
            }
        }

        async function loadInitialData() {
            const [boards, members] = await Promise.all([
                api.get('/api/boards'),
                api.get('/api/users-by-division')
            ]);
            appState.boards = boards;
            appState.allMembers = members;
            renderSidebar();
        }

        // --- EVENT LISTENERS ---
        function setupEventListeners() {
            // Board Creation
            document.querySelector('.create-board').addEventListener('click', () => openModal('createBoardModal'));
            document.getElementById('createBoardSubmitBtn').addEventListener('click', handleCreateBoard);

            // View Switcher
            const viewBtn = document.getElementById('view-switcher-btn');
            const viewMenu = document.getElementById('view-menu');
            viewBtn.addEventListener('click', () => viewMenu.classList.toggle('show'));
            document.querySelectorAll('.view-menu-item[data-view]').forEach(item => {
                item.addEventListener('click', () => {
                    switchView(item.dataset.view);
                    viewMenu.classList.remove('show');
                });
            });

            // Card Modal
            const debounce = (func, delay) => {
                let timeout;
                return (...args) => {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), delay);
                };
            };
            document.getElementById('cardTitle').addEventListener('input', debounce(() => saveCardDetails({
                title: document.getElementById('cardTitle').value
            }), 500));
            document.getElementById('cardDescription').addEventListener('input', debounce(() => saveCardDetails({
                description: document.getElementById('cardDescription').value
            }), 500));
            document.getElementById('addCommentBtn').addEventListener('click', handleAddComment);
            document.getElementById('membersSearch').addEventListener('input', (e) => filterMembersDropdown(e.target
            .value));
            document.getElementById('markAsCompleteBtn').addEventListener('click', () => toggleCardComplete(null, appState
                .currentCard.id));
            document.getElementById('toggleDetailsBtn').addEventListener('click', (e) => {
                const container = document.getElementById('activityContainer');
                container.classList.toggle('hidden');
                e.target.textContent = container.classList.contains('hidden') ? 'Show details' : 'Hide details';
            });

            // Labels Modal
            document.getElementById('saveLabelBtn').addEventListener('click', saveLabelChanges);
            document.getElementById('deleteLabelBtn').addEventListener('click', deleteLabel);

            // Add Column
            document.getElementById('add-column-btn').addEventListener('click', showAddColumnForm);
            document.getElementById('add-column-cancel').addEventListener('click', hideAddColumnForm);
            document.getElementById('add-column-submit').addEventListener('click', handleAddColumn);

            // Timeline Navigation
            document.getElementById('prevMonthBtn').addEventListener('click', () => {
                appState.timelineDate.setMonth(appState.timelineDate.getMonth() - 1);
                renderTimeline();
            });
            document.getElementById('nextMonthBtn').addEventListener('click', () => {
                appState.timelineDate.setMonth(appState.timelineDate.getMonth() + 1);
                renderTimeline();
            });
            document.getElementById('todayBtn').addEventListener('click', () => {
                appState.timelineDate = new Date();
                renderTimeline();
            });

            // Global Click Listener
            window.addEventListener('click', (e) => {
                if (e.target.classList.contains('modal')) closeModal(e.target.id);
                if (!viewBtn.contains(e.target) && !viewMenu.contains(e.target)) viewMenu.classList.remove('show');

                const membersDropdown = document.getElementById('membersDropdown');
                if (membersDropdown && !membersDropdown.contains(e.target) && !e.target.closest(
                    '.members-section')) {
                    membersDropdown.classList.remove('show');
                }
            });
        }

        // --- VIEW MANAGEMENT ---
        function switchView(view) {
            appState.currentView = view;
            const boardView = document.getElementById('kanban-board');
            const timelineView = document.getElementById('timelineView');
            const viewName = document.getElementById('viewName');
            const viewIcon = document.getElementById('viewIcon');

            document.querySelectorAll('.view-menu-item[data-view]').forEach(item => item.classList.remove('active'));
            document.querySelector(`.view-menu-item[data-view="${view}"]`).classList.add('active');

            if (view === 'board') {
                boardView.classList.remove('hidden');
                timelineView.classList.add('hidden');
                viewName.textContent = 'Board';
                viewIcon.innerHTML =
                    `<rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect>`;
            } else {
                boardView.classList.add('hidden');
                timelineView.classList.remove('hidden');
                viewName.textContent = 'Timeline';
                viewIcon.innerHTML =
                    `<line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line>`;
                renderTimeline();
            }
        }

        // --- BOARD & RENDERING ---
        async function switchBoard(boardId) {
            if (!appState.boards.find(b => b.id == boardId)) {
                boardId = appState.boards[0]?.id;
            }
            if (!boardId) {
                renderEmptyState();
                return;
            }
            appState.activeBoardId = boardId;
            localStorage.setItem('lastActiveBoardId', boardId);
            try {
                appState.activeBoard = await api.get(`/api/boards/${boardId}`);
                renderActiveBoard();
                renderSidebar();
                if (appState.currentView === 'timeline') {
                    renderTimeline();
                }
            } catch (error) {
                console.error(`Failed to load board ${boardId}:`, error);
                alert('Could not load the selected board.');
            }
        }

        function renderSidebar() {
            const nav = document.getElementById('sidebar-nav');
            nav.querySelectorAll('.sidebar-nav-item:not(.create-board)').forEach(el => el.remove());
            appState.boards.forEach(board => {
                const link = document.createElement('a');
                link.className = `sidebar-nav-item ${board.id == appState.activeBoardId ? 'active' : ''}`;
                link.textContent = board.name;
                link.onclick = () => switchBoard(board.id);
                nav.appendChild(link);
            });
        }

        function renderEmptyState() {
            document.getElementById('board-title').textContent = "No Boards Found";
            const container = document.getElementById('kanban-board');
            container.innerHTML = `<p style="text-align:center; padding: 20px;">Create a new board to get started.</p>`;
        }

        async function handleCreateBoard() {
            const boardName = document.getElementById('newBoardName').value.trim();
            if (!boardName) return;
            try {
                const newBoard = await api.post('/api/boards', {
                    name: boardName
                });
                closeModal('createBoardModal');
                appState.boards.push(newBoard);
                await switchBoard(newBoard.id);
            } catch (error) {
                alert('Could not create board.');
            }
        }

        function renderActiveBoard() {
            if (!appState.activeBoard) return;
            document.getElementById('board-title').textContent = appState.activeBoard.name;
            const boardEl = document.getElementById('kanban-board');

            boardEl.querySelectorAll('.column').forEach(col => col.remove());
            const addColumnContainer = document.getElementById('add-column-container');

            document.querySelector('.main-content').querySelectorAll('.division-header').forEach(h => h.remove());

            appState.activeBoard.data.divisions.forEach(division => {
                if (USER.role === 'Manajer') {
                    const divisionHeader = document.createElement('div');
                    divisionHeader.className = 'division-header';
                    divisionHeader.textContent = `Division: ${division.division}`;
                    boardEl.parentElement.insertBefore(divisionHeader, boardEl);
                }
                division.lists.forEach(list => {
                    const columnEl = createColumnElement(list, division);
                    boardEl.insertBefore(columnEl, addColumnContainer);
                });
            });
            initializeDragAndDrop();
        }

        function createColumnElement(list, division) {
            const column = document.createElement('div');
            column.className = 'column';
            column.dataset.listId = list.id;
            column.dataset.divisionId = division.id_division;
            column.dataset.divisionName = division.division;

            column.innerHTML = `
                <div class="column-header">
                    <div class="column-title-wrapper">
                        <span class="column-title">${list.title.toUpperCase()}</span>
                        <input type="text" class="column-title-input" value="${list.title.toUpperCase()}">
                    </div>
                    <span class="card-count">${list.cards.length}</span>
                </div>
                <div class="cards-container"></div>
                <div class="add-card">+ Add a card</div>
            `;
            const cardsContainer = column.querySelector('.cards-container');
            list.cards.forEach(card => cardsContainer.appendChild(createCardElement(card)));
            column.querySelector('.add-card').onclick = () => openNewCardModal(column);

            const titleSpan = column.querySelector('.column-title');
            titleSpan.onclick = () => editListTitle(column);

            return column;
        }

        function createCardElement(card) {
            const cardEl = document.createElement('div');
            cardEl.className = `card ${card.is_completed ? 'completed' : ''}`;
            cardEl.dataset.cardId = card.id;

            cardEl.onclick = (e) => {
                if (e.target.closest('.card-complete-marker') || e.target.closest('.card-title-edit')) return;
                openCardModal(card.id);
            };

            const labelsHTML = (card.labels || []).map(label =>
                `<div class="label-pill-sm" style="background-color:${label.color}">${label.name}</div>`).join('');
            const assigneesHTML = (card.members || []).map(member =>
                `<div class="assignee-avatar" style="background-color: ${stringToColor(member.name)}" title="${member.name}">${getInitials(member.name)}</div>`
                ).join('');

            const startDate = card.start_date ? new Date(card.start_date) : null;
            const dueDate = card.due_date ? new Date(card.due_date) : null;
            const isOverdue = dueDate && new Date(dueDate.toDateString()) < new Date(new Date().toDateString());
            let dateHTML = '';
            if (startDate || dueDate) {
                const startStr = startDate ? startDate.toLocaleDateString('en-GB', {
                    month: 'short',
                    day: 'numeric'
                }) : '';
                const dueStr = dueDate ? dueDate.toLocaleDateString('en-GB', {
                    month: 'short',
                    day: 'numeric'
                }) : '';
                const dateText = [startStr, dueStr].filter(Boolean).join(' - ');
                dateHTML = `<div class="card-date-range ${isOverdue ? 'overdue' : ''}">${dateText}</div>`;
            }

            const commentsCount = (card.comments || []).length;
            const commentsHTML = commentsCount > 0 ?
                `<div class="card-footer"><svg width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2z"></path></svg><span>${commentsCount}</span></div>` :
                '';

            cardEl.innerHTML = `
                <div class="card-header">
                    <div class="card-title-container">
                        <div class="card-labels">${labelsHTML}</div>
                        <div class="card-title">${card.title}</div>
                        <textarea class="card-title-edit">${card.title}</textarea>
                    </div>
                    <div class="card-complete-marker" onclick="toggleCardComplete(event, '${card.id}')">
                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    </div>
                </div>
                <div class="card-meta">
                    <div class="card-assignees">${assigneesHTML}</div>
                    ${dateHTML}
                </div>
                ${commentsHTML}
            `;

            const titleDiv = cardEl.querySelector('.card-title');
            const titleEdit = cardEl.querySelector('.card-title-edit');

            titleDiv.addEventListener('click', (e) => {
                e.stopPropagation();
                editCardTitle(titleDiv, titleEdit);
            });

            return cardEl;
        }

        // --- LIST/COLUMN MANAGEMENT ---
        function showAddColumnForm() {
            document.getElementById('add-column-btn').style.display = 'none';
            document.getElementById('add-column-form').style.display = 'block';
            document.getElementById('new-column-name').focus();
        }

        function hideAddColumnForm() {
            document.getElementById('add-column-form').style.display = 'none';
            document.getElementById('add-column-btn').style.display = 'block';
            document.getElementById('new-column-name').value = '';
        }

        async function handleAddColumn() {
            const input = document.getElementById('new-column-name');
            const newTitle = input.value.trim();
            if (!newTitle) return;

            const division = appState.activeBoard.data.divisions[0];
            if (!division) {
                alert('No division found to add the list to.');
                return;
            }

            const newList = {
                id: `list-${Date.now()}`,
                title: newTitle,
                cards: []
            };

            division.lists.push(newList);
            await saveBoardState();
            renderActiveBoard();
            hideAddColumnForm();
        }

        function editListTitle(column) {
            const titleSpan = column.querySelector('.column-title');
            const titleInput = column.querySelector('.column-title-input');

            titleSpan.style.display = 'none';
            titleInput.style.display = 'block';
            titleInput.focus();
            titleInput.select();

            const save = async () => {
                const newTitle = titleInput.value.trim();
                const listId = column.dataset.listId;
                const divisionId = column.dataset.divisionId;

                const division = appState.activeBoard.data.divisions.find(d => d.id_division == divisionId);
                const list = division.lists.find(l => l.id == listId);

                if (newTitle && list.title.toUpperCase() !== newTitle) {
                    list.title = newTitle;
                    await saveBoardState();
                }

                titleSpan.textContent = list.title.toUpperCase();
                titleSpan.style.display = 'block';
                titleInput.style.display = 'none';
            };

            titleInput.onblur = save;
            titleInput.onkeydown = (e) => {
                if (e.key === 'Enter') titleInput.blur();
                if (e.key === 'Escape') {
                    titleInput.onblur = null;
                    titleSpan.style.display = 'block';
                    titleInput.style.display = 'none';
                }
            };
        }

        // --- DRAG & DROP ---
        function initializeDragAndDrop() {
            const containers = document.querySelectorAll('.cards-container');
            containers.forEach(container => {
                new Sortable(container, {
                    group: 'kanban',
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    onEnd: handleCardDrop
                });
            });
        }

        async function handleCardDrop(evt) {
            const cardId = evt.item.dataset.cardId;
            const fromListId = evt.from.closest('.column').dataset.listId;
            const toListId = evt.to.closest('.column').dataset.listId;
            const fromColumn = evt.from.closest('.column');
            const toColumn = evt.to.closest('.column');
            const fromDivisionId = parseInt(fromColumn.dataset.divisionId);
            const toDivisionId = parseInt(toColumn.dataset.divisionId);

            const {
                card: cardData,
                division: sourceDivision,
                list: fromList
            } = findCardData(cardId);
            if (USER.role !== 'Manajer' && USER.division !== sourceDivision.division) {
                alert('You can only move cards from your own division.');
                evt.from.appendChild(evt.item);
                return;
            }
            if (USER.role !== 'Manajer' && USER.division !== toColumn.dataset.divisionName) {
                alert('You can only move cards to your own division.');
                evt.from.appendChild(evt.item);
                return;
            }

            const sourceDiv = appState.activeBoard.data.divisions.find(d => d.id_division === fromDivisionId);
            const sourceList = sourceDiv.lists.find(l => l.id == fromListId);
            const cardIndex = sourceList.cards.findIndex(c => c.id === cardId);
            const [movedCardData] = sourceList.cards.splice(cardIndex, 1);

            const destDiv = appState.activeBoard.data.divisions.find(d => d.id_division === toDivisionId);
            const destList = destDiv.lists.find(l => l.id == toListId);
            destList.cards.splice(evt.newDraggableIndex, 0, movedCardData);

            if (fromListId !== toListId) {
                const activity = {
                    user: USER.name,
                    text: `moved this card from <b>${fromList.title}</b> to <b>${destList.title}</b>`,
                    timestamp: new Date().toISOString()
                };
                if (!movedCardData.activities) movedCardData.activities = [];
                movedCardData.activities.unshift(activity);
            }

            await saveBoardState();
            renderActiveBoard();
        }

        async function saveBoardState() {
            try {
                await api.put(`/api/boards/${appState.activeBoardId}`, {
                    data: appState.activeBoard.data
                });
            } catch (error) {
                alert('Could not save changes. Please refresh the page.');
                await switchBoard(appState.activeBoardId);
            }
        }

        // --- MODAL & CARD LOGIC ---
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            if (modalId === 'cardModal') appState.currentCard = null;
            if (modalId === 'editLabelModal') backToLabels();
        }

        async function openNewCardModal(column) {
            if (USER.role !== 'Manajer' && USER.division !== column.dataset.divisionName) {
                alert(`You can only add cards to your own division (${USER.division}).`);
                return;
            }
            const title = prompt("Enter new card title:");
            if (!title?.trim()) return;
            try {
                const newCard = await api.post(
                    `/api/boards/${appState.activeBoardId}/lists/${column.dataset.listId}/cards`, {
                        title,
                        division_id: column.dataset.divisionId
                    });
                const division = appState.activeBoard.data.divisions.find(d => d.id_division == column.dataset
                    .divisionId);
                const list = division.lists.find(l => l.id == column.dataset.listId);
                list.cards.push(newCard);
                renderActiveBoard();
            } catch (error) {
                alert("Could not create card.");
            }
        }

        function openCardModal(cardId) {
            const {
                card
            } = findCardData(cardId);
            if (!card) return;
            appState.currentCard = JSON.parse(JSON.stringify(card));

            document.getElementById('modalCardTitle').textContent = appState.currentCard.title || 'Card Details';
            document.getElementById('cardTitle').value = appState.currentCard.title || '';
            document.getElementById('cardDescription').value = appState.currentCard.description || '';

            updateMarkAsCompleteButton(appState.currentCard.is_completed);
            renderSelectedMembers();
            renderSelectedLabels();
            renderComments();
            renderActivityLog();
            setupDatePicker();

            openModal('cardModal');
        }

        async function saveCardDetails(updateData) {
            if (!appState.currentCard) return;
            const cardId = appState.currentCard.id;
            const boardId = appState.activeBoardId;

            Object.assign(appState.currentCard, updateData);
            const {
                card: originalCard
            } = findCardData(cardId);
            if (originalCard) Object.assign(originalCard, updateData);

            try {
                const updatedCard = await api.put(`/api/boards/${boardId}/cards/${cardId}`, updateData);
                Object.assign(originalCard, updatedCard);

                if (appState.currentView === 'board') renderActiveBoard();
                if (appState.currentView === 'timeline') renderTimeline();

                if (updateData.title) {
                    document.getElementById('modalCardTitle').textContent = updateData.title;
                }
            } catch (error) {
                alert('Failed to save changes.');
                await switchBoard(boardId);
            }
        }

        async function toggleCardComplete(event, cardId) {
            if (event) event.stopPropagation();
            const {
                card
            } = findCardData(cardId);
            if (!card) return;

            const newStatus = !card.is_completed;
            const activityText = newStatus ? 'marked this card as complete' : 'marked this card as incomplete';

            const activity = {
                user: USER.name,
                text: activityText,
                timestamp: new Date().toISOString()
            };
            if (!card.activities) card.activities = [];
            card.activities.unshift(activity);

            card.is_completed = newStatus;

            if (appState.currentCard && appState.currentCard.id === cardId) {
                appState.currentCard.is_completed = newStatus;
                updateMarkAsCompleteButton(newStatus);
                renderActivityLog();
            }

            renderActiveBoard();
            if (appState.currentView === 'timeline') renderTimeline();

            await api.put(`/api/boards/${appState.activeBoardId}/cards/${cardId}`, {
                is_completed: newStatus,
                activities: card.activities
            });
        }

        function editCardTitle(titleDiv, titleEdit) {
            titleDiv.style.display = 'none';
            titleEdit.style.display = 'block';
            titleEdit.focus();
            autosizeTextarea(titleEdit);
            titleEdit.addEventListener('input', () => autosizeTextarea(titleEdit));

            const save = () => {
                const cardEl = titleEdit.closest('.card');
                const cardId = cardEl.dataset.cardId;
                const newTitle = titleEdit.value.trim();
                const {
                    card
                } = findCardData(cardId);

                if (newTitle && newTitle !== card.title) {
                    card.title = newTitle;
                    titleDiv.textContent = newTitle;

                    appState.currentCard = appState.currentCard || {};
                    appState.currentCard.id = cardId;
                    saveCardDetails({
                        title: newTitle
                    });
                } else {
                    titleDiv.textContent = card.title;
                }
                titleDiv.style.display = 'block';
                titleEdit.style.display = 'none';
            };

            titleEdit.addEventListener('blur', save, {
                once: true
            });
            titleEdit.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    titleEdit.blur();
                } else if (e.key === 'Escape') {
                    titleEdit.removeEventListener('blur', save);
                    titleDiv.style.display = 'block';
                    titleEdit.style.display = 'none';
                }
            });
        }

        function autosizeTextarea(textarea) {
            textarea.style.height = 'auto';
            textarea.style.height = (textarea.scrollHeight) + 'px';
        }

        function updateMarkAsCompleteButton(isCompleted) {
            const btn = document.getElementById('markAsCompleteBtn');
            if (isCompleted) {
                btn.innerHTML = `<span id="markAsCompleteBtnIcon">✓</span> Marked as complete`;
                btn.style.backgroundColor = '#10b981';
            } else {
                btn.innerHTML = `<span id="markAsCompleteBtnIcon"></span> Mark as complete`;
                btn.style.backgroundColor = '#6b7280';
            }
        }

        // --- Members & Labels (No changes from previous) ---
        function toggleMembersDropdown() {
            /* ... */ }

        function renderMembersDropdown() {
            /* ... */ }

        function renderSelectedMembers() {
            /* ... */ }
        async function addMemberToCard(member) {
            /* ... */ }
        async function removeMemberFromCard(memberId) {
            /* ... */ }

        function filterMembersDropdown(searchTerm) {
            /* ... */ }

        function openLabelsModal() {
            /* ... */ }

        function populateLabelsModal() {
            /* ... */ }
        async function toggleLabelSelection(labelId) {
            /* ... */ }

        function openEditLabelModal(labelId) {
            /* ... */ }

        function populateColorGrid() {
            /* ... */ }

        function backToLabels() {
            /* ... */ }

        function saveLabelChanges() {
            /* ... */ }

        function deleteLabel() {
            /* ... */ }

        function renderSelectedLabels() {
            /* ... */ }

        // --- Dates (Easepick) ---
        function setupDatePicker() {
            if (appState.datePicker) appState.datePicker.destroy();
            appState.datePicker = new Litepicker({
                element: document.getElementById('dateRangePicker'),
                singleMode: false,
                allowRepick: true,
                format: 'DD MMM YYYY',
                setup: (picker) => {
                    picker.on('selected', (date1, date2) => {
                        saveCardDetails({
                            start_date: date1 ? date1.toJSDate().toISOString().slice(0, 10) :
                                null,
                            due_date: date2 ? date2.toJSDate().toISOString().slice(0, 10) : null
                        });
                    });
                }
            });
            if (appState.currentCard.start_date || appState.currentCard.due_date) {
                appState.datePicker.setDateRange(appState.currentCard.start_date, appState.currentCard.due_date);
            } else {
                appState.datePicker.clearSelection();
            }
        }

        // --- Comments & Activity ---
        async function handleAddComment() {
            const text = document.getElementById('newCommentText').value.trim();
            if (!text) return;
            try {
                const newComment = await api.post(
                    `/api/boards/${appState.activeBoardId}/cards/${appState.currentCard.id}/comments`, {
                        text
                    });
                if (!appState.currentCard.comments) appState.currentCard.comments = [];
                appState.currentCard.comments.unshift(newComment);
                document.getElementById('newCommentText').value = '';
                renderComments();
                const {
                    card
                } = findCardData(appState.currentCard.id);
                if (card) {
                    card.comments = appState.currentCard.comments;
                    renderActiveBoard();
                }
            } catch (error) {
                alert('Failed to add comment.');
            }
        }

        function renderComments() {
            const container = document.getElementById('commentsContainer');
            container.innerHTML = '';
            (appState.currentCard.comments || []).forEach(item => {
                const itemEl = document.createElement('div');
                itemEl.className = 'comment';
                itemEl.innerHTML =
                    `<div class="comment-avatar" style="background-color: ${stringToColor(item.user)}">${getInitials(item.user)}</div><div class="comment-content"><div><span class="comment-author">${item.user}</span><span class="comment-time">${new Date(item.timestamp).toLocaleString('id-ID', {dateStyle: 'medium', timeStyle: 'short'})}</span></div><div class="comment-text">${item.text.replace(/\n/g, '<br>')}</div></div>`;
                container.appendChild(itemEl);
            });
        }

        function renderActivityLog() {
            const container = document.getElementById('activityContainer');
            container.innerHTML = '';
            (appState.currentCard.activities || []).forEach(item => {
                const itemEl = document.createElement('div');
                itemEl.className = 'activity-item';
                itemEl.innerHTML =
                    `<div class="activity-avatar" style="background-color: ${stringToColor(item.user)}">${getInitials(item.user)}</div><div class="activity-content"><div class="activity-text"><b>${item.user}</b> ${item.text}</div><div class="activity-time">${new Date(item.timestamp).toLocaleString('id-ID', {dateStyle: 'medium', timeStyle: 'short'})}</div></div>`;
                container.appendChild(itemEl);
            });
        }

        // --- TIMELINE LOGIC ---
        function renderTimeline() {
            const container = document.getElementById('timelineContainer');
            if (!container) return;
            container.innerHTML = '';

            const year = appState.timelineDate.getFullYear();
            const month = appState.timelineDate.getMonth();
            const daysInMonth = new Date(year, month + 1, 0).getDate();

            document.getElementById('currentMonthYear').textContent = appState.timelineDate.toLocaleDateString('en-US', {
                month: 'long',
                year: 'numeric'
            });

            let allCards = [];
            let allLists = [];
            appState.activeBoard.data.divisions.forEach(div => {
                div.lists.forEach(list => {
                    allLists.push(list);
                    list.cards.forEach(card => allCards.push(card));
                })
            });

            const rowLayouts = [];
            const maxLanesByRow = [];
            allLists.forEach(() => {
                rowLayouts.push([]);
                maxLanesByRow.push(-1);
            });

            const tasksToRender = [];
            allCards.forEach(card => {
                if (!card.start_date || !card.due_date) return;

                const {
                    list,
                    division
                } = findCardData(card.id);
                const rowIndex = allLists.findIndex(l => l.id === list.id);

                const startDate = new Date(card.start_date + 'T00:00:00');
                const endDate = new Date(card.due_date + 'T00:00:00');
                if (startDate > endDate) return;

                if (startDate.getFullYear() > year || (startDate.getFullYear() === year && startDate.getMonth() >
                        month)) return;
                if (endDate.getFullYear() < year || (endDate.getFullYear() === year && endDate.getMonth() < month))
                    return;

                let startDay = (startDate.getMonth() === month && startDate.getFullYear() === year) ? startDate
                    .getDate() : 1;
                let endDay = (endDate.getMonth() === month && endDate.getFullYear() === year) ? endDate.getDate() :
                    daysInMonth;

                const durationDays = (endDay - startDay) + 1;
                if (durationDays <= 0) return;

                let lane = 0;
                while (true) {
                    const hasOverlap = rowLayouts[rowIndex].some(placedTask =>
                        placedTask.lane === lane && !(endDay < placedTask.startDay || startDay > placedTask
                            .endDay)
                    );
                    if (hasOverlap) lane++;
                    else break;
                }
                rowLayouts[rowIndex].push({
                    startDay,
                    endDay,
                    lane
                });
                if (lane > maxLanesByRow[rowIndex]) maxLanesByRow[rowIndex] = lane;

                tasksToRender.push({
                    card,
                    rowIndex,
                    lane,
                    startDay,
                    durationDays
                });
            });

            const BASE_ROW_HEIGHT = 60;
            const TASK_HEIGHT = 24;
            const TASK_V_MARGIN = 4;
            const rowHeights = [];
            let totalHeight = 0;

            const rowTopOffsets = allLists.map((list, i) => {
                const currentOffset = totalHeight;
                const lanesUsed = maxLanesByRow[i] + 1;
                const contentHeight = (lanesUsed * (TASK_HEIGHT + TASK_V_MARGIN)) + (TASK_V_MARGIN * 2);
                const height = Math.max(BASE_ROW_HEIGHT, contentHeight);
                rowHeights.push(height);
                totalHeight += height;
                return currentOffset;
            });

            const grid = document.createElement('div');
            grid.className = 'timeline-grid';
            container.appendChild(grid);

            const sidebar = document.createElement('div');
            sidebar.className = 'timeline-sidebar';
            sidebar.innerHTML = `<div class="timeline-sidebar-header"></div>`;
            allLists.forEach((list, rowIndex) => {
                const row = document.createElement('div');
                row.className = 'timeline-list-row';
                row.textContent = list.title;
                row.style.height = `${rowHeights[rowIndex]}px`;
                sidebar.appendChild(row);
            });
            grid.appendChild(sidebar);

            const main = document.createElement('div');
            main.className = 'timeline-main';
            grid.appendChild(main);

            const calendarHeader = document.createElement('div');
            calendarHeader.className = 'timeline-calendar-header';
            const DAY_WIDTH = 50;
            calendarHeader.style.gridTemplateColumns = `repeat(${daysInMonth}, ${DAY_WIDTH}px)`;

            const today = new Date();
            for (let i = 1; i <= daysInMonth; i++) {
                const day = document.createElement('div');
                const date = new Date(year, month, i);
                const isToday = date.toDateString() === today.toDateString();
                day.className = `timeline-day ${isToday ? 'today' : ''}`;
                day.innerHTML =
                    `<div class="timeline-day-name">${date.toLocaleDateString('en-US', { weekday: 'short' }).toUpperCase()}</div><div class="timeline-day-number">${i}</div>`;
                calendarHeader.appendChild(day);
            }
            main.appendChild(calendarHeader);

            const body = document.createElement('div');
            body.className = 'timeline-body';
            body.style.height = `${totalHeight}px`;

            const bg = document.createElement('div');
            bg.className = 'timeline-grid-bg';
            bg.style.gridTemplateColumns = `repeat(${daysInMonth}, ${DAY_WIDTH}px)`;

            for (let i = 0; i < daysInMonth; i++) {
                const colBg = document.createElement('div');
                colBg.className = 'timeline-grid-col';
                colBg.innerHTML = allLists.map((l, j) =>
                    `<div class="timeline-grid-row-bg" style="height: ${rowHeights[j]}px"></div>`).join('');
                bg.appendChild(colBg);
            }
            body.appendChild(bg);

            tasksToRender.forEach(({
                card,
                rowIndex,
                lane,
                startDay,
                durationDays
            }) => {
                const taskEl = document.createElement('div');
                taskEl.className = `timeline-task ${card.is_completed ? 'completed' : ''}`;
                taskEl.textContent = card.title;
                taskEl.style.width = `${durationDays * DAY_WIDTH}px`;
                taskEl.style.top = `${rowTopOffsets[rowIndex] + 5 + (lane * (TASK_HEIGHT + TASK_V_MARGIN))}px`;
                taskEl.style.left = `${(startDay - 1) * DAY_WIDTH}px`;
                taskEl.onclick = () => openCardModal(card.id);
                body.appendChild(taskEl);
            });
            main.appendChild(body);
        }

        // --- UTILITY ---
        function findCardData(cardId) {
            for (const division of appState.activeBoard.data.divisions) {
                for (const list of division.lists) {
                    const card = list.cards.find(c => c.id === cardId);
                    if (card) return {
                        card,
                        list,
                        division
                    };
                }
            }
            return {};
        }

        function getInitials(name) {
            return name ? name.split(' ').map(n => n[0]).join('').toUpperCase() : '';
        }

        function stringToColor(str) {
            if (!str) return '#CCCCCC';
            let hash = 0;
            for (let i = 0; i < str.length; i++) hash = str.charCodeAt(i) + ((hash << 5) - hash);
            let color = '#';
            for (let i = 0; i < 3; i++) {
                let value = (hash >> (i * 8)) & 0xFF;
                color += ('00' + value.toString(16)).substr(-2);
            }
            return color;
        }
    </script>
</body>

</html>
