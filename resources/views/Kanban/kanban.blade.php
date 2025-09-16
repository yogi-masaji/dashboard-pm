<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trello Clone</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #fff;
            color: #172b4d;
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
        }

        /* --- New Layout Styles --- */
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
            border-right: 1px solid #dfe1e6;
            padding: 20px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .sidebar-nav-item {
            display: block;
            padding: 8px 12px;
            border-radius: 4px;
            text-decoration: none;
            color: #172b4d;
            margin-bottom: 4px;
            font-size: 14px;
            cursor: pointer;
        }

        .sidebar-nav-item:hover {
            background-color: #e9ebee;
        }

        .sidebar-nav-item.create-board {
            font-weight: 500;
        }

        .sidebar-nav-item.active {
            background-color: #e4f0f6;
            color: #0079bf;
            font-weight: bold;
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
            /* Enable scrolling for this container */
            background-color: #fff;
        }

        /* --- Original Style Adjustments for Light Theme --- */
        .view-switcher {
            position: relative;
            margin-left: 16px;
        }

        .view-switcher-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background-color: #2a2a2a;
            border: 1px solid #4a4a4a;
            border-radius: 6px;
            padding: 6px 12px;
            color: #fff;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.2s ease;
        }

        .view-switcher-btn:hover {
            background-color: #3a3a3a;
        }

        .view-switcher-btn svg {
            width: 16px;
            height: 16px;
        }

        .view-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            margin-top: 8px;
            background-color: #2a2a2a;
            border: 1px solid #4a4a4a;
            border-radius: 8px;
            width: 280px;
            padding: 8px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            color: #fff;
        }

        .view-menu.show {
            display: block;
        }

        .view-menu-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 4px 8px 12px;
            border-bottom: 1px solid #4a4a4a;
            margin-bottom: 8px;
        }

        .view-menu-title {
            font-weight: 600;
            color: #ccc;
        }

        .view-menu-close {
            background: none;
            border: none;
            color: #888;
            font-size: 20px;
            cursor: pointer;
            padding: 4px;
        }

        .view-menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s ease;
            font-size: 14px;
        }

        .view-menu-item:hover {
            background-color: #3a3a3a;
        }

        .view-menu-item.active {
            background-color: #3b82f6;
            color: #fff;
        }

        .view-menu-item svg {
            width: 20px;
            height: 20px;
            color: #ccc;
        }

        .view-menu-item.active svg {
            color: #fff;
        }

        .main-content::-webkit-scrollbar {
            width: 12px;
            height: 12px;
        }

        .main-content::-webkit-scrollbar-track {
            background: #e9ebee;
        }

        .main-content::-webkit-scrollbar-thumb {
            background-color: #bdc3c7;
            border-radius: 10px;
            border: 2px solid #e9ebee;
        }

        .main-content::-webkit-scrollbar-thumb:hover {
            background-color: #95a5a6;
        }

        .kanban-board {
            display: flex;
            gap: 10px;
            padding: 0 20px 20px 20px;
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
            background: #f1f2f4;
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
            color: #172b4d;
            cursor: grab;
            position: relative;
        }

        .column-options-btn {
            background: none;
            border: none;
            color: #5e6c84;
            cursor: pointer;
            padding: 5px;
            border-radius: 4px;
        }

        .column-options-btn:hover {
            background-color: #dfe1e6;
            color: #172b4d;
        }

        .column-options-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background-color: #fff;
            border: 1px solid #dfe1e6;
            border-radius: 6px;
            width: 200px;
            padding: 5px;
            z-index: 10;
            box-shadow: 0 4px 12px rgba(9, 30, 66, .15);
        }

        .column-options-menu.show {
            display: block;
        }

        .column-options-menu-item {
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
            font-size: 13px;
        }

        .column-options-menu-item:hover {
            background-color: #f1f2f4;
        }

        .column-title {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-grow: 1;
            min-width: 0;
        }

        .column-name {
            cursor: pointer;
            padding: 5px;
            border-radius: 3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .column-name:hover {
            background-color: #dfe1e6;
        }

        .column-name-input {
            background-color: #fff;
            color: #172b4d;
            border: 1px solid #0079bf;
            border-radius: 3px;
            padding: 5px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            display: none;
            width: 100%;
        }

        .cards-container {
            flex-grow: 1;
            min-height: 50px;
            overflow-y: auto;
            /* Enable vertical scroll inside cards container */
            padding: 0 8px;
        }

        .cards-container::-webkit-scrollbar {
            width: 8px;
        }

        .cards-container::-webkit-scrollbar-track {
            background: transparent;
        }

        .cards-container::-webkit-scrollbar-thumb {
            background-color: #ccc;
            border-radius: 10px;
        }

        .cards-container::-webkit-scrollbar-thumb:hover {
            background-color: #aaa;
        }

        .card {
            background: #fff;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 1px rgba(9, 30, 66, .25);
            border: 1px solid #dfe1e6;
        }

        .card:hover {
            border-color: #0079bf;
        }

        .add-card {
            padding: 10px;
            background: transparent;
            border: none;
            border-radius: 6px;
            color: #5e6c84;
            cursor: pointer;
            text-align: left;
            font-size: 14px;
            transition: all 0.2s ease;
            flex-shrink: 0;
            margin-top: 8px;
        }

        .add-card:hover {
            background-color: #dfe1e6;
            color: #172b4d;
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
            color: #5e6c84;
            font-size: 14px;
            text-align: left;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        #add-column-btn:hover {
            background-color: #dfe1e6;
            color: #172b4d;
        }

        #add-column-form {
            display: none;
            background-color: #f1f2f4;
            padding: 8px;
            border-radius: 8px;
        }

        #new-column-name {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 4px;
            color: #172b4d;
        }

        #new-column-name:focus {
            outline: none;
            border-color: #0079bf;
        }

        #add-column-submit {
            background: #0079bf;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
        }

        #add-column-cancel {
            background: transparent;
            color: #5e6c84;
            border: none;
            cursor: pointer;
            margin-left: 8px;
        }

        /* --- Styles that can remain dark for contrast/modals --- */
        #timelineView,
        .modal,
        .labels-modal,
        .edit-label-modal {
            color: #ffffff;
        }

        #timelineView {
            background-color: #1a1a1a;
        }

        /* --- Unchanged/Minor Tweaks from Original --- */
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 8px;
            gap: 8px;
        }

        .card-title-container {
            flex-grow: 1;
            min-width: 0;
        }

        .card-title {
            font-size: 14px;
            font-weight: 500;
            line-height: 1.4;
            overflow-wrap: break-word;
            word-break: break-word;
        }

        .card-id {
            font-size: 11px;
            color: #5e6c84;
            margin-left: 8px;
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

        .card-complete-marker::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            background-color: #111;
            color: #fff;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s ease, visibility 0.2s ease;
            pointer-events: none;
            z-index: 10;
        }

        .card-complete-marker:hover::after {
            opacity: 1;
            visibility: visible;
        }

        .card-labels {
            display: flex;
            gap: 4px;
            margin-bottom: 8px;
            flex-wrap: wrap;
        }

        .label {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 500;
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            color: #5e6c84;
        }

        .card-assignees {
            display: flex;
            gap: 4px;
        }

        .assignee-avatar {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #555;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            font-weight: 600;
            color: #fff;
        }

        .card-due-date {
            font-size: 10px;
            color: #5e6c84;
            margin-top: 8px;
            padding: 4px 8px;
            background-color: #f1f2f4;
            border-radius: 4px;
            display: inline-block;
        }

        .card-due-date.overdue {
            color: #fff;
            background-color: #ef4444;
        }

        /* TIMELINE STYLES (Keep as is) */
        #timelineView {
            padding: 20px;
            height: 100%;
            display: flex;
            flex-direction: column;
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

        .timeline-nav button,
        .timeline-view-toggle button {
            background-color: #2a2a2a;
            border: 1px solid #4a4a4a;
            color: #fff;
            padding: 6px 12px;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .timeline-nav button:hover,
        .timeline-view-toggle button:hover {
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

        .timeline-view-toggle {
            margin-left: auto;
        }

        .timeline-view-toggle button:first-child {
            border-radius: 6px 0 0 6px;
        }

        .timeline-view-toggle button:last-child {
            border-radius: 0 6px 6px 0;
            border-left: none;
        }

        .timeline-view-toggle button.active {
            background-color: #3b82f6;
            border-color: #3b82f6;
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
            touch-action: none;
            user-select: none;
        }

        .timeline-task.completed {
            background: #10b981;
            text-decoration: line-through;
        }

        .timeline-task:hover {
            border-color: #3b82f6;
            z-index: 5;
        }

        .timeline-task.dragging {
            opacity: 0.7;
            z-index: 10;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        /* Modal Styles (Keep dark theme) */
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
        }

        .modal-content {
            position: relative;
            top: auto;
            left: auto;
            transform: none;
            background: #2a2a2a;
            border-radius: 8px;
            width: 90%;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .modal-body {
            padding: 20px;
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
            min-width: 250px;
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #444;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 600;
        }

        .close-btn {
            background: none;
            border: none;
            color: #888;
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-btn:hover {
            color: #fff;
        }

        .modal-section {
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #fff;
        }

        .input-field,
        .textarea-field {
            width: 100%;
            padding: 8px 12px;
            background: #3a3a3a;
            border: 1px solid #555;
            border-radius: 4px;
            color: #fff;
            font-size: 13px;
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

        .drag-over {
            background: rgba(0, 121, 191, 0.1);
        }

        .column.drag-over .cards-container {
            background: rgba(0, 121, 191, 0.1);
        }

        .dragging {
            opacity: 0.5;
        }

        .column.dragging {
            transform: rotate(3deg);
            box-shadow: 0 10px 20px rgba(9, 30, 66, .25);
        }

        /* Other modals (keep as is) */
        .members-section,
        .labels-section,
        .date-section,
        .modal-actions,
        .comments-section-header,
        .activity-item,
        .comment,
        .labels-modal,
        .edit-label-modal,
        #archivedModal,
        #confirmModal {
            /* Existing styles are fine */
        }

        .members-section {
            position: relative;
        }

        .selected-members {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .selected-member {
            display: flex;
            align-items: center;
            gap: 6px;
            background: #3a3a3a;
            border: 1px solid #555;
            border-radius: 20px;
            padding: 4px 8px 4px 4px;
            font-size: 12px;
        }

        .selected-member-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .selected-member-name {
            color: #fff;
            font-weight: 500;
        }

        .remove-member {
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
            padding: 2px;
            margin-left: 4px;
            border-radius: 2px;
            width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .remove-member:hover {
            background: #555;
            color: #fff;
        }

        .add-member-btn {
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

        .add-member-btn:hover {
            background: #2563eb;
        }

        .members-dropdown {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: #3a3a3a;
            border: 1px solid #555;
            border-radius: 4px;
            z-index: 10;
            max-height: 200px;
            overflow-y: auto;
        }

        .members-dropdown.show {
            display: block;
        }

        .members-search {
            width: 100%;
            padding: 8px 12px;
            background: #2a2a2a;
            border: none;
            border-bottom: 1px solid #555;
            color: #fff;
            font-size: 13px;
        }

        .members-search:focus {
            outline: none;
            background: #1a1a1a;
        }

        .member-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .member-item:hover {
            background: #4a4a4a;
        }

        .member-item.selected {
            background: rgba(59, 130, 246, 0.2);
        }

        .member-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .member-info {
            flex: 1;
        }

        .member-name {
            font-size: 13px;
            font-weight: 500;
        }

        .member-username {
            font-size: 11px;
            color: #888;
        }

        .labels-section .section-title {
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .labels-section .section-title:hover {
            color: #3b82f6;
        }

        .selected-labels {
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .selected-label {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 500;
            color: white;
        }

        .date-section {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .date-label {
            display: block;
            font-size: 12px;
            color: #ccc;
            margin-bottom: 4px;
        }

        .date-input {
            width: 100%;
            padding: 8px 12px;
            background: #3a3a3a;
            border: 1px solid #555;
            border-radius: 4px;
            color: #fff;
            font-size: 13px;
            cursor: pointer;
        }

        .date-input:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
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

        .modal-actions {
            padding: 20px;
            border-top: 1px solid #444;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .comments-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        #toggleDetailsBtn {
            padding: 4px 8px;
            font-size: 12px;
        }

        .activity-item {
            display: flex;
            gap: 12px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .activity-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #3a3a3a;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .activity-content {
            flex: 1;
            color: #ddd;
        }

        .activity-content span {
            font-weight: 600;
            color: #fff;
        }

        .activity-time {
            font-size: 11px;
            color: #888;
            margin-top: 4px;
            display: block;
        }

        .hidden {
            display: none;
        }

        .comment {
            display: flex;
            gap: 12px;
            margin-bottom: 15px;
        }

        .comment-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #555;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .comment-content {
            flex: 1;
        }

        .comment-author {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .comment-time {
            font-size: 11px;
            color: #888;
            margin-left: 8px;
        }

        .comment-text {
            font-size: 13px;
            line-height: 1.4;
            color: #ddd;
        }

        .labels-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1001;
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

        .labels-search-input {
            width: 100%;
            padding: 10px 12px;
            background: #3a3a3a;
            border: 1px solid #3b82f6;
            border-radius: 4px;
            color: #fff;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .labels-search-input:focus {
            outline: none;
            border-color: #2563eb;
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
            transition: all 0.2s ease;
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
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
        }

        .label-edit-icon {
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
            padding: 6px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .label-edit-icon:hover {
            color: #fff;
            background: #555;
        }

        .create-label-section {
            text-align: center;
            padding: 15px 0;
            border-top: 1px solid #444;
        }

        .create-label-btn-full {
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
            font-size: 14px;
            padding: 10px;
            border-radius: 4px;
            transition: all 0.2s ease;
        }

        .create-label-btn-full:hover {
            color: #fff;
            background: #3a3a3a;
        }

        .edit-label-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1002;
        }

        .edit-label-modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #2a2a2a;
            border-radius: 8px;
            width: 400px;
            padding: 0;
        }

        .edit-label-header {
            padding: 20px;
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

        .back-btn:hover {
            color: #fff;
        }

        .edit-label-title {
            font-size: 16px;
            font-weight: 600;
            flex: 1;
        }

        .edit-label-body {
            padding: 20px;
        }

        .label-preview {
            width: 100%;
            height: 40px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            padding: 0 12px;
            font-size: 14px;
            font-weight: 500;
            color: white;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
            margin-bottom: 20px;
        }

        .label-title-input {
            width: 100%;
            padding: 10px 12px;
            background: #3a3a3a;
            border: 1px solid #555;
            border-radius: 4px;
            color: #fff;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .label-title-input:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .color-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
            margin-bottom: 20px;
        }

        .color-swatch {
            width: 40px;
            height: 40px;
            border-radius: 4px;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.2s ease;
        }

        .color-swatch.selected {
            border-color: #fff;
            transform: scale(0.9);
        }

        .remove-color-section {
            text-align: center;
            padding: 15px 0;
            border-top: 1px solid #444;
            margin-bottom: 20px;
        }

        .remove-color-btn {
            background: none;
            border: none;
            color: #888;
            cursor: pointer;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 auto;
        }

        .remove-color-btn:hover {
            color: #fff;
        }

        .edit-label-actions {
            padding: 20px;
            border-top: 1px solid #444;
            display: flex;
            gap: 10px;
            justify-content: space-between;
        }

        #archivedModal .modal-content {
            max-width: 600px;
        }

        .archived-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            border-bottom: 1px solid #444;
        }

        .archived-item:last-child {
            border-bottom: none;
        }

        .archived-item-name {
            font-weight: 500;
        }

        .archived-item-actions button {
            margin-left: 10px;
        }

        #confirmModal .modal-content {
            max-width: 400px;
            text-align: center;
        }

        #confirmModal .modal-body {
            display: block;
        }

        #confirmMessage {
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.5;
        }
    </style>
</head>

<body>
    <div class="top-navbar">
        <h1 class="navbar-title">Board</h1>
        <div class="view-switcher">
            <button class="view-switcher-btn" id="view-switcher-btn">
                <svg id="viewIcon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"></rect>
                    <rect x="14" y="3" width="7" height="7"></rect>
                    <rect x="14" y="14" width="7" height="7"></rect>
                    <rect x="3" y="14" width="7" height="7"></rect>
                </svg>
                <span id="viewName">Board</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </button>
            <div class="view-menu" id="view-menu">
                <div class="view-menu-header">
                    <span class="view-menu-title">Views</span>
                    <button class="view-menu-close" id="view-menu-close">&times;</button>
                </div>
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
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                    </svg>
                    <span>Timeline</span>
                </div>
                <div class="view-menu-item" id="openArchivedBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                    <span>Archived items</span>
                </div>
            </div>
        </div>
    </div>
    <div class="app-container">
        <div class="sidebar">
            <h2 class="sidebar-header">Board</h2>
            <nav class="sidebar-nav">
                <a href="#" class="sidebar-nav-item create-board">+ Create Board</a>
                <a href="#" class="sidebar-nav-item active">Board 1</a>
                <a href="#" class="sidebar-nav-item">Board 2</a>
            </nav>
        </div>
        <div class="content-wrapper">
            <div class="content-header">
                <h2 class="board-title">Board 1</h2>
                <!-- Add Column -->
                <div id="add-column-container">
                    <button id="add-column-btn">+ Add another list</button>
                    <div id="add-column-form">
                        <input type="text" id="new-column-name" placeholder="Enter list title...">
                        <button id="add-column-submit">Add list</button>
                        <button id="add-column-cancel">✕</button>
                    </div>
                </div>
            </div>
            <div class="main-content">
                <div class="kanban-board" id="kanbanBoard">
                    <!-- Columns will be dynamically added here -->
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
                        <div class="timeline-view-toggle">
                            <button id="monthViewBtn" class="active">Month</button>
                            <button id="listViewBtn">List</button>
                        </div>
                    </div>
                    <div class="timeline-container" id="timelineContainer">
                        <!-- Timeline will be rendered here by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Enhanced Card Details Modal -->
    <div id="cardModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title" id="modalTitle">Card Details</div>
                <button class="close-btn" onclick="closeModal('cardModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="modal-main-content">
                    <div class="modal-section">
                        <div class="section-title">Title</div>
                        <input type="text" class="input-field" id="cardTitle" placeholder="Enter card title">
                    </div>
                    <div class="modal-section">
                        <div class="section-title">Description</div>
                        <textarea class="textarea-field" id="cardDescription" placeholder="Add a description..."></textarea>
                    </div>

                    <!-- Enhanced Members Section -->
                    <div class="modal-section members-section">
                        <div class="section-title">Members</div>
                        <div class="selected-members" id="selectedMembersDisplay">
                            <button class="add-member-btn" onclick="toggleMembersDropdown()">+</button>
                        </div>
                        <div class="members-dropdown" id="membersDropdown">
                            <input type="text" class="members-search" id="membersSearch"
                                placeholder="Search members...">
                            <div id="membersList">
                                <!-- Members will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>

                    <!-- Enhanced Labels Section -->
                    <div class="modal-section labels-section">
                        <div class="section-title" onclick="openLabelsModal()">🏷️ Labels</div>
                        <div class="selected-labels" id="selectedLabelsDisplay">
                            <!-- Selected labels will be displayed here -->
                        </div>
                    </div>

                    <!-- Due Date Section -->
                    <div class="modal-section">
                        <div class="section-title">Dates</div>
                        <div class="date-section">
                            <div>
                                <label for="dateRangePicker" class="date-label">Start Date - End Date</label>
                                <input type="text" class="date-input" id="dateRangePicker"
                                    placeholder="Select date range">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-sidebar">
                    <div class="comments-section-header">
                        <div class="section-title">Comments and Activity</div>
                        <button id="toggleDetailsBtn" class="btn btn-secondary">Hide details</button>
                    </div>

                    <div style="margin-bottom: 15px;">
                        <textarea class="textarea-field" id="newComment" placeholder="Write a comment..." style="margin-bottom: 10px;"></textarea>
                        <button class="btn btn-primary" onclick="addComment()">Comment</button>
                    </div>

                    <div id="commentsContainer">
                        <!-- Comments will be populated here -->
                    </div>
                    <div id="activityLog">
                        <!-- Activity items will be populated here -->
                    </div>
                </div>
            </div>
            <div class="modal-actions">
                <button class="btn btn-secondary" onclick="closeModal('cardModal')">Cancel</button>
                <button class="btn btn-primary" id="createCardBtn">Create Card</button>
            </div>
        </div>
    </div>

    <!-- Labels Management Modal -->
    <div id="labelsModal" class="labels-modal">
        <div class="labels-modal-content">
            <div class="labels-modal-header">
                <h3>Labels</h3>
                <button class="close-btn" onclick="closeLabelsModal()">&times;</button>
            </div>
            <div class="labels-modal-body">
                <input type="text" class="labels-search-input" id="labelsSearchInput"
                    placeholder="Search labels...">
                <div class="labels-list-container">
                    <div class="section-title" style="margin-bottom: 10px;">Labels</div>
                    <div id="labelsListFull">
                        <!-- Labels will be populated here -->
                    </div>
                </div>

                <div class="create-label-section">
                    <button class="create-label-btn-full" onclick="createNewLabel()">Create a new label</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Label Modal -->
    <div id="editLabelModal" class="edit-label-modal">
        <div class="edit-label-modal-content">
            <div class="edit-label-header">
                <button class="back-btn" onclick="backToLabels()">‹</button>
                <div class="edit-label-title">Edit label</div>
                <button class="close-btn" onclick="closeEditLabelModal()">&times;</button>
            </div>
            <div class="edit-label-body">
                <div class="label-preview" id="labelPreview">testt</div>
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-size: 13px; color: #ccc;">Title</label>
                    <input type="text" class="label-title-input" id="labelTitleInput" placeholder="Label name">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 10px; font-size: 13px; color: #ccc;">Select a
                        color</label>
                    <div class="color-grid" id="colorGrid">
                        <!-- Color swatches will be populated here -->
                    </div>
                </div>

                <div class="remove-color-section">
                    <button class="remove-color-btn">
                        ✕ Remove color
                    </button>
                </div>
            </div>
            <div class="edit-label-actions">
                <button class="btn btn-primary" onclick="saveLabelChanges()">Save</button>
                <button class="btn btn-danger" onclick="deleteLabel()">Delete</button>
            </div>
        </div>
    </div>

    <!-- Archived Items Modal -->
    <div id="archivedModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Archived Items</h3>
                <button class="close-btn" onclick="closeModal('archivedModal')">&times;</button>
            </div>
            <div class="modal-body" style="display:block;">
                <div id="archivedListsContainer">
                    <!-- Archived lists will be populated here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Confirm Deletion</h3>
            </div>
            <div class="modal-body">
                <p id="confirmMessage">Are you sure you want to permanently delete this list? This action cannot be
                    undone.</p>
            </div>
            <div class="modal-actions">
                <button class="btn btn-secondary" id="confirmCancelBtn">Cancel</button>
                <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/litepicker/dist/litepicker.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js"></script>
    <script>
        // ALL JAVASCRIPT LOGIC IS PRESERVED AS REQUESTED
        let currentCard = null;
        let currentColumn = null;
        let selectedLabels = [];
        let selectedMembers = [];
        let cardCounter = 1007;
        let editingLabelId = null;
        let datePicker = null;
        let archivedColumns = [];

        let currentView = 'board';
        let timelineDate = new Date();
        const DAY_WIDTH = 50;

        let cardData = {};

        const boardMembers = [{
                id: 'ym',
                name: 'Yogi Masaji',
                username: 'yogi-masaji',
                avatar: '#3b82f6'
            },
            {
                id: 'jd',
                name: 'John Doe',
                username: 'johndoe',
                avatar: '#ef4444'
            },
            {
                id: 'am',
                name: 'Alice Miller',
                username: 'alicemiller',
                avatar: '#10b981'
            },
            {
                id: 'sm',
                name: 'Sarah Mitchell',
                username: 'sarahmitchell',
                avatar: '#8b5cf6'
            },
            {
                id: 'ks',
                name: 'Kevin Smith',
                username: 'kevinsmith',
                avatar: '#06b6d4'
            },
            {
                id: 'rb',
                name: 'Rachel Brown',
                username: 'rachelbrown',
                avatar: '#ec4899'
            },
            {
                id: 'th',
                name: 'Tom Harris',
                username: 'tomharris',
                avatar: '#10b981'
            }
        ];

        let boardLabels = [{
                id: 'bug',
                name: 'Bug',
                color: '#ef4444'
            },
            {
                id: 'feature',
                name: 'Feature',
                color: '#10b981'
            },
            {
                id: 'enhancement',
                name: 'Enhancement',
                color: '#3b82f6'
            },
            {
                id: 'docs',
                name: 'Documentation',
                color: '#8b5cf6'
            }
        ];

        const colorPalette = [
            '#10b981', '#B8860B', '#D2691E', '#DC143C', '#8A2BE2',
            '#059669', '#92400e', '#ea580c', '#b91c1c', '#7c3aed',
            '#34d399', '#fbbf24', '#fb923c', '#f87171', '#a78bfa',
            '#1E90FF', '#20B2AA', '#228B22', '#CD5C5C', '#DDA0DD',
            '#4682B4', '#5F9EA0', '#2E8B57', '#B22222', '#9370DB',
            '#87CEEB', '#48D1CC', '#90EE90', '#F08080', '#DDA0DD',
            '#6B7280', '#4B5563', '#374151', '#1F2937', '#111827'
        ];

        document.addEventListener('DOMContentLoaded', function() {
            initializeBoard();
            initializeSearch();
            populateMembers();
            setupMembersDropdown();
            setupAddColumn();
            initializeDatePicker();
            initializeNavbar();
            initializeTimeline();
            document.getElementById('toggleDetailsBtn').addEventListener('click', toggleActivityDetails);
            document.getElementById('openArchivedBtn').addEventListener('click', openArchiveModal);

        });

        function initializeDatePicker() {
            const datePickerEl = document.getElementById('dateRangePicker');
            datePicker = new Litepicker({
                element: datePickerEl,
                singleMode: false,
                allowRepick: true,
                format: 'YYYY-MM-DD',
                setup: (picker) => {
                    picker.on('selected', (date1, date2) => {
                        if (currentCard) {
                            updateCardDataAndRender();
                        }
                    });
                }
            });
        }

        function initializeNavbar() {
            const viewBtn = document.getElementById('view-switcher-btn');
            const viewMenu = document.getElementById('view-menu');
            const closeMenuBtn = document.getElementById('view-menu-close');

            viewBtn.addEventListener('click', () => viewMenu.classList.toggle('show'));
            closeMenuBtn.addEventListener('click', () => viewMenu.classList.remove('show'));

            window.addEventListener('click', (e) => {
                if (!viewBtn.contains(e.target) && !viewMenu.contains(e.target)) {
                    viewMenu.classList.remove('show');
                }
            });

            document.querySelectorAll('.view-menu-item[data-view]').forEach(item => {
                item.addEventListener('click', () => {
                    switchView(item.dataset.view);
                    viewMenu.classList.remove('show');
                });
            });
        }


        function initializeBoard() {
            document.querySelectorAll('.column').forEach(reinitializeColumn);
            document.querySelectorAll('.add-card').forEach(btn => {
                btn.addEventListener('click', (e) => openNewCardModal(e.target.closest('.column')));
            });
            document.getElementById('createCardBtn').addEventListener('click', createCard);
        }

        function reinitializeColumn(column) {
            addDnDToColumn(column);
            column.querySelectorAll('.card').forEach(addDnDToCard);

            const addCardBtn = column.querySelector('.add-card');
            if (addCardBtn) addCardBtn.addEventListener('click', (e) => openNewCardModal(e.target.closest('.column')));

            const colName = column.querySelector('.column-name');
            if (colName) colName.addEventListener('click', handleColumnNameClick);

            const optionsBtn = column.querySelector('.column-options-btn');
            if (optionsBtn) optionsBtn.addEventListener('click', toggleColumnOptions);

            const archiveBtn = column.querySelector('.archive-list');
            if (archiveBtn) archiveBtn.addEventListener('click', archiveColumn);
        }

        function addDnDToCard(card) {
            card.addEventListener('dragstart', handleCardDragStart);
            card.addEventListener('dragend', handleCardDragEnd);
            card.addEventListener('click', function(e) {
                if (e.target.closest('.card-complete-marker')) {
                    return;
                }
                openCardModal(card);
            });
            const marker = card.querySelector('.card-complete-marker');
            if (marker) {
                marker.addEventListener('click', (e) => {
                    e.stopPropagation();
                    toggleCardComplete(e);
                });
            }
        }

        function toggleCardComplete(e) {
            const marker = e.currentTarget;
            const card = marker.closest('.card');
            const cardId = card.dataset.cardId;

            card.classList.toggle('completed');
            cardData[cardId].isCompleted = card.classList.contains('completed');

            if (cardData[cardId].isCompleted) {
                marker.dataset.tooltip = 'Mark incomplete';
            } else {
                marker.dataset.tooltip = 'Mark complete';
            }
            if (currentView === 'timeline') {
                renderTimeline();
            }
        }

        function addDnDToColumn(column) {
            const columnHeader = column.querySelector('.column-header');

            column.addEventListener('dragstart', handleColumnDragStart);
            column.addEventListener('dragend', handleColumnDragEnd);
            column.addEventListener('dragover', handleColumnDragOver);
            column.addEventListener('dragenter', (e) => e.preventDefault());
            column.addEventListener('dragleave', handleColumnDragLeave);
            column.addEventListener('drop', handleColumnDrop);

            const cardsContainer = column.querySelector('.cards-container');
            cardsContainer.addEventListener('dragover', handleCardDragOver);
            cardsContainer.addEventListener('drop', handleCardDrop);
            cardsContainer.addEventListener('dragenter', handleDragEnter);
            cardsContainer.addEventListener('dragleave', handleDragLeave);
        }

        function setupMembersDropdown() {
            document.addEventListener('click', function(e) {
                const dropdown = document.getElementById('membersDropdown');
                const addBtn = document.querySelector('.add-member-btn');
                if (dropdown && addBtn && !dropdown.contains(e.target) && !addBtn.contains(e.target)) {
                    dropdown.classList.remove('show');
                }
            });
        }


        function toggleMembersDropdown() {
            const dropdown = document.getElementById('membersDropdown');
            dropdown.classList.toggle('show');
            if (dropdown.classList.contains('show')) {
                document.getElementById('membersSearch').focus();
            }
        }

        function handleColumnNameClick(e) {
            const nameSpan = e.target;
            const input = nameSpan.nextElementSibling;

            nameSpan.style.display = 'none';
            input.style.display = 'inline-block';
            input.value = nameSpan.textContent;
            input.focus();

            input.addEventListener('blur', saveColumnName);
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    input.blur();
                } else if (e.key === 'Escape') {
                    nameSpan.style.display = 'inline-block';
                    input.style.display = 'none';
                    input.removeEventListener('blur', saveColumnName);
                }
            });
        }

        function saveColumnName(e) {
            const input = e.target;
            const nameSpan = input.previousElementSibling;
            const newName = input.value.trim();

            if (newName) {
                nameSpan.textContent = newName;
            }

            nameSpan.style.display = 'inline-block';
            input.style.display = 'none';
            input.removeEventListener('blur', saveColumnName);

            if (currentView === 'timeline') renderTimeline();
        }

        function setupAddColumn() {
            const addBtn = document.getElementById('add-column-btn');
            const addForm = document.getElementById('add-column-form');
            const cancelBtn = document.getElementById('add-column-cancel');
            const submitBtn = document.getElementById('add-column-submit');
            const nameInput = document.getElementById('new-column-name');

            addBtn.addEventListener('click', () => {
                addForm.style.display = 'block';
                addBtn.style.display = 'none';
                nameInput.focus();
            });

            cancelBtn.addEventListener('click', () => {
                addForm.style.display = 'none';
                addBtn.style.display = 'block';
                nameInput.value = '';
            });

            submitBtn.addEventListener('click', () => {
                const name = nameInput.value.trim();
                if (name) {
                    createNewColumn(name);
                    nameInput.value = '';
                    addForm.style.display = 'none';
                    addBtn.style.display = 'block';
                }
            });
        }

        function createNewColumn(name) {
            const column = document.createElement('div');
            const statusId = name.toLowerCase().replace(/\s+/g, '-');
            column.className = 'column';
            column.draggable = true;
            column.dataset.status = statusId;

            column.innerHTML = `
                <div class="column-header">
                    <div class="column-title">
                        <span class="column-name">${name.toUpperCase()}</span>
                        <input type="text" class="column-name-input">
                    </div>
                    <span class="card-count">0</span>
                    <button class="column-options-btn">...</button>
                    <div class="column-options-menu">
                        <div class="column-options-menu-item archive-list">Archive this list</div>
                    </div>
                </div>
                <div class="cards-container"></div>
                <div class="add-card">+ Add a card</div>
             `;

            const board = document.getElementById('kanbanBoard');
            board.appendChild(column); // Append to the board, will be placed before add container by flex order

            reinitializeColumn(column);
            if (currentView === 'timeline') renderTimeline();
        }

        function toggleColumnOptions(e) {
            const menu = e.target.nextElementSibling;
            menu.classList.toggle('show');
        }

        function archiveColumn(e) {
            const column = e.target.closest('.column');
            const columnName = column.querySelector('.column-name').textContent;
            archivedColumns.push({
                name: columnName,
                html: column.outerHTML
            });
            column.remove();
            if (currentView === 'timeline') renderTimeline();
        }

        function updateSelectedMembersDisplay() {
            const container = document.getElementById('selectedMembersDisplay');
            const addBtn = container.querySelector('.add-member-btn');
            container.innerHTML = '';
            selectedMembers.forEach(memberId => {
                const memberData = boardMembers.find(m => m.id === memberId);
                if (memberData) {
                    const memberElement = document.createElement('div');
                    memberElement.className = 'selected-member';
                    memberElement.innerHTML = `
                        <div class="selected-member-avatar" style="background: ${memberData.avatar};">
                            ${memberData.name.split(' ').map(n => n[0]).join('')}
                        </div>
                        <span class="selected-member-name">${memberData.name}</span>
                        <button class="remove-member" onclick="removeMember('${memberId}')">&times;</button>
                    `;
                    container.appendChild(memberElement);
                }
            });
            container.appendChild(addBtn);

            if (currentCard) updateCardDataAndRender();
        }

        function removeMember(memberId) {
            selectedMembers = selectedMembers.filter(m => m !== memberId);
            updateSelectedMembersDisplay();
            updateMembersList();
        }

        function updateSelectedLabelsDisplay() {
            const container = document.getElementById('selectedLabelsDisplay');
            container.innerHTML = '';
            selectedLabels.forEach(labelId => {
                const labelData = boardLabels.find(l => l.id === labelId);
                if (labelData) {
                    const labelElement = document.createElement('div');
                    labelElement.className = 'selected-label';
                    labelElement.style.background = labelData.color;
                    labelElement.textContent = labelData.name;
                    container.appendChild(labelElement);
                }
            });
            if (currentCard) updateCardDataAndRender();
        }

        function openLabelsModal() {
            document.getElementById('labelsModal').style.display = 'block';
            populateLabelsModal();
            document.getElementById('labelsSearchInput').focus();
        }

        function closeLabelsModal() {
            document.getElementById('labelsModal').style.display = 'none';
        }

        function populateLabelsModal() {
            const container = document.getElementById('labelsListFull');
            container.innerHTML = '';

            boardLabels.forEach(label => {
                const labelItem = document.createElement('div');
                labelItem.className = 'label-item-full';
                labelItem.dataset.labelId = label.id;
                const isSelected = selectedLabels.includes(label.id);
                labelItem.innerHTML = `
                    <div class="label-checkbox-full ${isSelected ? 'checked' : ''}" data-label="${label.id}"></div>
                    <div class="label-display-full" style="background: ${label.color};">${label.name}</div>
                    <button class="label-edit-icon" onclick="editLabel('${label.id}')">✏️</button>
                `;

                labelItem.addEventListener('click', function(e) {
                    if (!e.target.classList.contains('label-edit-icon')) {
                        toggleLabelSelection(label.id);
                    }
                });

                container.appendChild(labelItem);
            });
        }

        function toggleLabelSelection(labelId) {
            const checkbox = document.querySelector(`[data-label="${labelId}"]`);
            if (selectedLabels.includes(labelId)) {
                selectedLabels = selectedLabels.filter(id => id !== labelId);
                checkbox.classList.remove('checked');
            } else {
                selectedLabels.push(labelId);
                checkbox.classList.add('checked');
            }
            updateSelectedLabelsDisplay();
        }

        function filterLabelsModal(searchTerm) {
            const labelItems = document.querySelectorAll('.label-item-full');
            labelItems.forEach(item => {
                const labelName = item.querySelector('.label-display-full').textContent.toLowerCase();
                if (labelName.includes(searchTerm.toLowerCase())) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        function createNewLabel() {
            editingLabelId = null;
            openEditLabelModal();
            document.getElementById('labelTitleInput').value = '';
            document.getElementById('labelPreview').textContent = 'Label preview';
            document.getElementById('labelPreview').style.background = colorPalette[0];
            populateColorGrid();
            selectColor(colorPalette[0]);
        }

        function editLabel(labelId) {
            editingLabelId = labelId;
            const label = boardLabels.find(l => l.id === labelId);
            if (label) {
                openEditLabelModal();
                document.getElementById('labelTitleInput').value = label.name;
                document.getElementById('labelPreview').textContent = label.name;
                document.getElementById('labelPreview').style.background = label.color;
                populateColorGrid();
                selectColor(label.color);
            }
        }

        function openEditLabelModal() {
            document.getElementById('labelsModal').style.display = 'none';
            document.getElementById('editLabelModal').style.display = 'block';
        }

        function closeEditLabelModal() {
            document.getElementById('editLabelModal').style.display = 'none';
        }

        function backToLabels() {
            document.getElementById('editLabelModal').style.display = 'none';
            document.getElementById('labelsModal').style.display = 'block';
            populateLabelsModal();
        }

        function populateColorGrid() {
            const grid = document.getElementById('colorGrid');
            grid.innerHTML = '';

            colorPalette.forEach(color => {
                const swatch = document.createElement('div');
                swatch.className = 'color-swatch';
                swatch.style.background = color;
                swatch.dataset.color = color;
                swatch.addEventListener('click', () => selectColor(color));
                grid.appendChild(swatch);
            });
        }

        function selectColor(color) {
            document.querySelectorAll('.color-swatch').forEach(s => s.classList.remove('selected'));
            const swatch = document.querySelector(`[data-color="${color}"]`);
            if (swatch) {
                swatch.classList.add('selected');
            }
            const preview = document.getElementById('labelPreview');
            preview.style.background = color;
        }

        function saveLabelChanges() {
            const title = document.getElementById('labelTitleInput').value.trim();
            const color = document.querySelector('.color-swatch.selected')?.dataset.color;
            if (!title) {
                alert('Please enter a label name');
                return;
            }

            if (editingLabelId) {
                const labelIndex = boardLabels.findIndex(l => l.id === editingLabelId);
                if (labelIndex !== -1) {
                    boardLabels[labelIndex].name = title;
                    boardLabels[labelIndex].color = color;
                }
            } else {
                const newLabel = {
                    id: 'label-' + Date.now(),
                    name: title,
                    color: color
                };
                boardLabels.push(newLabel);
            }

            backToLabels();
            document.querySelectorAll('.card').forEach(renderCard);
            if (currentView === 'timeline') renderTimeline();
        }

        function deleteLabel() {
            if (editingLabelId && confirm('Are you sure you want to delete this label?')) {
                const labelIdToDelete = editingLabelId;
                boardLabels = boardLabels.filter(l => l.id !== labelIdToDelete);
                Object.values(cardData).forEach(data => {
                    data.labels = data.labels.filter(id => id !== labelIdToDelete);
                });
                backToLabels();
                document.querySelectorAll('.card').forEach(renderCard);
                if (currentView === 'timeline') renderTimeline();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const labelTitleInput = document.getElementById('labelTitleInput');
            if (labelTitleInput) {
                labelTitleInput.addEventListener('input', function(e) {
                    document.getElementById('labelPreview').textContent = e.target.value || 'Label preview';
                });
            }

            const labelsSearchInput = document.getElementById('labelsSearchInput');
            if (labelsSearchInput) {
                labelsSearchInput.addEventListener('input', function(e) {
                    filterLabelsModal(e.target.value);
                });
            }
        });

        function initializeSearch() {
            const membersSearch = document.getElementById('membersSearch');
            if (membersSearch) {
                membersSearch.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    filterMembers(searchTerm);
                });
            }
        }

        function populateMembers() {
            const membersList = document.getElementById('membersList');
            if (!membersList) return;
            membersList.innerHTML = '';

            boardMembers.forEach(member => {
                const memberItem = document.createElement('div');
                memberItem.className = 'member-item';
                memberItem.dataset.memberId = member.id;
                memberItem.innerHTML = `
                    <div class="member-avatar" style="background: ${member.avatar};">
                        ${member.name.split(' ').map(n => n[0]).join('')}
                    </div>
                    <div class="member-info">
                        <div class="member-name">${member.name}</div>
                        <div class="member-username">@${member.username}</div>
                    </div>
                `;

                memberItem.addEventListener('click', function() {
                    const memberId = this.dataset.memberId;
                    if (!selectedMembers.includes(memberId)) {
                        selectedMembers.push(memberId);
                        updateSelectedMembersDisplay();
                        updateMembersList();
                        document.getElementById('membersDropdown').classList.remove('show');
                    }
                });

                membersList.appendChild(memberItem);
            });
        }

        function updateMembersList() {
            const memberItems = document.querySelectorAll('.member-item');
            memberItems.forEach(item => {
                const memberId = item.dataset.memberId;
                if (selectedMembers.includes(memberId)) {
                    item.classList.add('selected');
                    item.style.display = 'none';
                } else {
                    item.classList.remove('selected');
                    item.style.display = 'flex';
                }
            });
        }

        function filterMembers(searchTerm) {
            const memberItems = document.querySelectorAll('.member-item');
            memberItems.forEach(item => {
                const name = item.querySelector('.member-name').textContent.toLowerCase();
                const username = item.querySelector('.member-username').textContent.toLowerCase();
                const isSelected = selectedMembers.includes(item.dataset.memberId);
                if (!isSelected && (name.includes(searchTerm) || username.includes(searchTerm))) {
                    item.style.display = 'flex';
                } else if (isSelected) {
                    item.style.display = 'none';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        let draggedCard = null;
        let draggedColumn = null;
        let sourceColumnStatus = null;

        function handleCardDragStart(e) {
            draggedCard = this;
            sourceColumnStatus = this.closest('.column').dataset.status;
            setTimeout(() => {
                this.classList.add('dragging');
            }, 0);
            e.dataTransfer.effectAllowed = 'move';
            e.dataTransfer.setData('text/plain', this.dataset.cardId);
        }

        function handleCardDragEnd(e) {
            this.classList.remove('dragging');
            draggedCard = null;
            sourceColumnStatus = null;
        }

        function handleCardDragOver(e) {
            e.preventDefault();
        }

        function handleDragEnter(e) {
            e.preventDefault();
            this.closest('.column').classList.add('drag-over');
        }

        function handleDragLeave(e) {
            this.closest('.column').classList.remove('drag-over');
        }

        function getDragAfterElement(container, y) {
            const draggableElements = [...container.querySelectorAll('.card:not(.dragging)')];

            return draggableElements.reduce((closest, child) => {
                const box = child.getBoundingClientRect();
                const offset = y - box.top - box.height / 2;
                if (offset < 0 && offset > closest.offset) {
                    return {
                        offset: offset,
                        element: child
                    };
                } else {
                    return closest;
                }
            }, {
                offset: Number.NEGATIVE_INFINITY
            }).element;
        }


        function handleCardDrop(e) {
            e.preventDefault();
            e.stopPropagation();

            const dropZone = e.target.closest('.cards-container');
            const destColumn = e.target.closest('.column');

            if (dropZone && draggedCard && destColumn) {
                const afterElement = getDragAfterElement(dropZone, e.clientY);
                if (afterElement == null) {
                    dropZone.appendChild(draggedCard);
                } else {
                    dropZone.insertBefore(draggedCard, afterElement);
                }

                if (sourceColumnStatus !== destColumn.dataset.status) {
                    const cardId = draggedCard.dataset.cardId;
                    const sourceColumnName = document.querySelector(`[data-status="${sourceColumnStatus}"] .column-name`)
                        .textContent;
                    const destColumnName = destColumn.querySelector('.column-name').textContent;

                    if (!cardData[cardId].activities) cardData[cardId].activities = [];
                    cardData[cardId].activities.push({
                        type: 'move',
                        user: 'Yogi Masaji',
                        text: `memindahkan kartu ini dari ${sourceColumnName} ke ${destColumnName}`,
                        timestamp: new Date()
                    });
                }
                updateColumnCounts();
                if (currentView === 'timeline') renderTimeline();
            }
            document.querySelectorAll('.column').forEach(c => c.classList.remove('drag-over'));
        }

        function handleColumnDragStart(e) {
            if (e.target.classList.contains('column')) {
                draggedColumn = this;
                this.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/plain', this.dataset.status);
            }
        }

        function handleColumnDragEnd(e) {
            if (draggedColumn) {
                draggedColumn.classList.remove('dragging');
                draggedColumn = null;
                if (currentView === 'timeline') renderTimeline();
            }
        }

        function handleColumnDragOver(e) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            const targetColumn = e.target.closest('.column');
            if (targetColumn && draggedColumn && targetColumn !== draggedColumn) {
                const board = document.getElementById('kanbanBoard');
                const rect = targetColumn.getBoundingClientRect();
                const midX = rect.left + rect.width / 2;

                if (e.clientX < midX) {
                    board.insertBefore(draggedColumn, targetColumn);
                } else {
                    board.insertBefore(draggedColumn, targetColumn.nextSibling);
                }
            }
        }

        function handleColumnDragLeave(e) {}

        function handleColumnDrop(e) {
            e.preventDefault();
            e.stopPropagation();
        }


        function updateColumnCounts() {
            document.querySelectorAll('.column').forEach(column => {
                const cardCount = column.querySelectorAll('.card').length;
                const countSpan = column.querySelector('.card-count');
                if (countSpan) countSpan.textContent = cardCount;
            });
        }

        function attachAutoSaveListeners() {
            document.getElementById('cardTitle').addEventListener('input', updateCardDataAndRender);
            document.getElementById('cardDescription').addEventListener('input', updateCardDataAndRender);
        }

        function detachAutoSaveListeners() {
            document.getElementById('cardTitle').removeEventListener('input', updateCardDataAndRender);
            document.getElementById('cardDescription').removeEventListener('input', updateCardDataAndRender);
        }

        function openCardModal(card) {
            currentCard = card;
            const cardId = card.dataset.cardId;
            const data = cardData[cardId];
            const modal = document.getElementById('cardModal');

            modal.querySelector('.modal-actions').style.display = 'none';

            document.getElementById('modalTitle').textContent = data.title;
            document.getElementById('cardTitle').value = data.title;
            document.getElementById('cardDescription').value = data.description;

            if (data.startDate && data.endDate) {
                datePicker.setDateRange(data.startDate, data.endDate);
            } else if (data.endDate) {
                datePicker.setDate(data.endDate);
            } else {
                datePicker.clearSelection();
            }

            selectedLabels = [...data.labels];
            selectedMembers = [...data.members];

            updateSelectedMembersDisplay();
            updateSelectedLabelsDisplay();
            updateMembersList();
            renderCommentsAndActivities(cardId);

            attachAutoSaveListeners();
            modal.style.display = 'flex';
        }

        function openNewCardModal(column) {
            currentCard = null;
            currentColumn = column;
            const modal = document.getElementById('cardModal');

            modal.querySelector('.modal-actions').style.display = 'flex';

            document.getElementById('modalTitle').textContent = 'New Card';
            document.getElementById('cardTitle').value = '';
            document.getElementById('cardDescription').value = '';
            datePicker.clearSelection();

            selectedLabels = [];
            selectedMembers = [];
            document.getElementById('commentsContainer').innerHTML = '';
            document.getElementById('activityLog').innerHTML = '';

            updateSelectedMembersDisplay();
            updateSelectedLabelsDisplay();
            updateMembersList();

            modal.style.display = 'flex';
        }

        function closeModal(modalId) {
            if (modalId === 'cardModal' && currentCard) {
                detachAutoSaveListeners();
                currentCard = null;
            }
            document.getElementById(modalId).style.display = 'none';
        }

        function createCard() {
            const title = document.getElementById('cardTitle').value;
            if (!title.trim()) {
                return;
            }

            const cardsContainer = currentColumn.querySelector('.cards-container');
            const card = document.createElement('div');
            card.className = 'card';
            card.draggable = true;
            const newCardId = `card-${cardCounter++}`;
            card.dataset.cardId = newCardId;

            const columnName = currentColumn.querySelector('.column-name').textContent;

            const startDate = datePicker.getStartDate() ? datePicker.getStartDate().format('YYYY-MM-DD') : null;
            const endDate = datePicker.getEndDate() ? datePicker.getEndDate().format('YYYY-MM-DD') : null;

            cardData[newCardId] = {
                title: title,
                description: document.getElementById('cardDescription').value,
                labels: [...selectedLabels],
                members: [...selectedMembers],
                startDate: startDate,
                endDate: endDate,
                isCompleted: false,
                comments: [],
                activities: [{
                    type: 'create',
                    user: 'Yogi Masaji',
                    text: `menambahkan kartu ini ke ${columnName}`,
                    timestamp: new Date()
                }]
            };

            card.innerHTML = `
                 <div class="card-header">
                    <div class="card-complete-marker" data-tooltip="Mark complete">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    </div>
                    <div class="card-title-container">
                        <div class="card-title">${title}</div>
                    </div>
                    <div class="card-id">#${newCardId.split('-')[1]}</div>
                </div>
                <div class="card-labels"></div>
                <div class="card-meta">
                    <div class="card-assignees"></div>
                    <span>Just now</span>
                </div>
                <div class="card-due-date" style="display: none;"></div>
            `;

            addDnDToCard(card);
            renderCard(card);
            cardsContainer.appendChild(card);
            updateColumnCounts();
            closeModal('cardModal');
            if (currentView === 'timeline') renderTimeline();
        }

        function updateCardDataAndRender() {
            if (!currentCard) return;
            const cardId = currentCard.dataset.cardId;
            const data = cardData[cardId];

            data.title = document.getElementById('cardTitle').value;
            data.description = document.getElementById('cardDescription').value;
            data.labels = [...selectedLabels];
            data.members = [...selectedMembers];
            data.startDate = datePicker.getStartDate() ? datePicker.getStartDate().format('YYYY-MM-DD') : null;
            data.endDate = datePicker.getEndDate() ? datePicker.getEndDate().format('YYYY-MM-DD') : null;

            document.getElementById('modalTitle').textContent = data.title;
            renderCard(currentCard);
            if (currentView === 'timeline') {
                renderTimeline();
            }
        }

        function renderCard(cardElement) {
            const cardId = cardElement.dataset.cardId;
            const data = cardData[cardId];
            if (!data) return;

            cardElement.querySelector('.card-title').textContent = data.title;

            const labelsContainer = cardElement.querySelector('.card-labels');
            labelsContainer.innerHTML = '';
            data.labels.forEach(labelId => {
                const labelData = boardLabels.find(l => l.id === labelId);
                if (labelData) {
                    const label = document.createElement('span');
                    label.className = 'label';
                    label.style.background = labelData.color;
                    label.textContent = labelData.name;
                    labelsContainer.appendChild(label);
                }
            });

            const assigneesContainer = cardElement.querySelector('.card-assignees');
            assigneesContainer.innerHTML = '';
            data.members.forEach(memberId => {
                const memberData = boardMembers.find(m => m.id === memberId);
                if (memberData) {
                    const avatar = document.createElement('div');
                    avatar.className = 'assignee-avatar';
                    avatar.style.background = memberData.avatar;
                    avatar.textContent = memberData.name.split(' ').map(n => n[0]).join('');
                    assigneesContainer.appendChild(avatar);
                }
            });

            const dueDateElement = cardElement.querySelector('.card-due-date');
            if (data.startDate || data.endDate) {
                const formatDate = (dateString) => new Date(dateString + 'T00:00:00').toLocaleDateString('en-US', {
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric'
                });

                let dateText = '';
                if (data.startDate && data.endDate) {
                    if (data.startDate === data.endDate) {
                        dateText = `Due: ${formatDate(data.endDate)}`;
                    } else {
                        dateText = `${formatDate(data.startDate)} - ${formatDate(data.endDate)}`;
                    }
                } else if (data.endDate) {
                    dateText = `Due: ${formatDate(data.endDate)}`;
                } else if (data.startDate) {
                    dateText = `Starts: ${formatDate(data.startDate)}`;
                }

                dueDateElement.textContent = dateText;
                dueDateElement.style.display = 'inline-block';

                const now = new Date();
                now.setHours(0, 0, 0, 0);
                const endDate = data.endDate ? new Date(data.endDate + 'T00:00:00') : null;
                const isOverdue = endDate && endDate < now;
                dueDateElement.className = `card-due-date ${isOverdue ? 'overdue' : ''}`;
            } else {
                dueDateElement.style.display = 'none';
            }
        }


        function addComment() {
            const commentText = document.getElementById('newComment').value.trim();
            if (!commentText || !currentCard) return;

            const cardId = currentCard.dataset.cardId;
            const commentData = {
                user: 'Yogi Masaji',
                text: commentText,
                timestamp: new Date()
            };

            if (!cardData[cardId].comments) cardData[cardId].comments = [];
            cardData[cardId].comments.push(commentData);

            renderCommentsAndActivities(cardId);
            document.getElementById('newComment').value = '';
        }

        function renderCommentsAndActivities(cardId) {
            const commentsContainer = document.getElementById('commentsContainer');
            const activityLog = document.getElementById('activityLog');
            commentsContainer.innerHTML = '';
            activityLog.innerHTML = '';

            const data = cardData[cardId];
            if (!data) return;

            (data.comments || []).slice().reverse().forEach(comment => {
                const member = boardMembers.find(m => m.name === comment.user);
                const avatarInitial = member ? member.name.split(' ').map(n => n[0]).join('') : 'YM';
                const avatarColor = member ? member.avatar : '#3b82f6';

                const commentEl = document.createElement('div');
                commentEl.className = 'comment';
                commentEl.innerHTML = `
                    <div class="comment-avatar" style="background: ${avatarColor};">${avatarInitial}</div>
                    <div class="comment-content">
                        <div class="comment-author">
                            ${comment.user}
                            <span class="comment-time">${formatTimestamp(comment.timestamp)}</span>
                        </div>
                        <div class="comment-text">${comment.text}</div>
                    </div>
                `;
                commentsContainer.appendChild(commentEl);
            });

            (data.activities || []).slice().reverse().forEach(activity => {
                const member = boardMembers.find(m => m.name === activity.user);
                const avatarInitial = member ? member.name.split(' ').map(n => n[0]).join('') : 'YM';
                const avatarColor = member ? member.avatar : '#3b82f6';

                const activityEl = document.createElement('div');
                activityEl.className = 'activity-item';
                activityEl.innerHTML = `
                    <div class="activity-icon" style="background-color: ${avatarColor}">${avatarInitial}</div>
                    <div class="activity-content">
                        <span>${activity.user}</span> ${activity.text}
                        <span class="activity-time">${formatTimestamp(activity.timestamp)}</span>
                    </div>
                 `;
                activityLog.appendChild(activityEl);
            });
        }


        function formatTimestamp(date) {
            return new Intl.DateTimeFormat('id-ID', {
                dateStyle: 'medium',
                timeStyle: 'short'
            }).format(new Date(date));
        }

        function toggleActivityDetails() {
            const logContainer = document.getElementById('activityLog');
            const btn = document.getElementById('toggleDetailsBtn');
            logContainer.classList.toggle('hidden');

            if (logContainer.classList.contains('hidden')) {
                btn.textContent = 'Show details';
            } else {
                btn.textContent = 'Hide details';
            }
        }

        function openArchiveModal() {
            const container = document.getElementById('archivedListsContainer');
            container.innerHTML = '';

            if (archivedColumns.length === 0) {
                container.innerHTML = '<p style="text-align:center; color: #888;">No archived lists.</p>';
            } else {
                archivedColumns.forEach((col, index) => {
                    const item = document.createElement('div');
                    item.className = 'archived-item';
                    item.innerHTML = `
                        <span class="archived-item-name">${col.name}</span>
                        <div class="archived-item-actions">
                            <button class="btn btn-secondary" onclick="restoreColumn(${index})">Restore</button>
                            <button class="btn btn-danger" onclick="confirmDeleteColumn(${index})">Delete</button>
                        </div>
                    `;
                    container.appendChild(item);
                });
            }

            document.getElementById('archivedModal').style.display = 'flex';
        }

        function restoreColumn(index) {
            const columnData = archivedColumns.splice(index, 1)[0];
            const board = document.getElementById('kanbanBoard');
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = columnData.html;
            const restoredColumn = tempDiv.firstElementChild;

            board.appendChild(restoredColumn);
            reinitializeColumn(restoredColumn);
            openArchiveModal(); // Refresh the modal
            if (currentView === 'timeline') renderTimeline();
        }

        function confirmDeleteColumn(index) {
            const confirmModal = document.getElementById('confirmModal');
            confirmModal.style.display = 'flex';

            const cancelBtn = document.getElementById('confirmCancelBtn');
            const deleteBtn = document.getElementById('confirmDeleteBtn');

            const newDeleteBtn = deleteBtn.cloneNode(true);
            deleteBtn.parentNode.replaceChild(newDeleteBtn, deleteBtn);

            newDeleteBtn.addEventListener('click', () => {
                deleteColumn(index);
                closeModal('confirmModal');
            });

            cancelBtn.onclick = () => closeModal('confirmModal');
        }

        function deleteColumn(index) {
            archivedColumns.splice(index, 1)[0];
            openArchiveModal(); // Refresh the modal
            if (currentView === 'timeline') renderTimeline();
        }

        window.addEventListener('click', function(e) {
            document.querySelectorAll('.column-options-menu').forEach(menu => {
                if (!menu.previousElementSibling.contains(e.target) && !menu.contains(e.target)) {
                    menu.classList.remove('show');
                }
            });

            if (e.target.matches('.modal')) {
                closeModal(e.target.id);
            }
        });

        // --- TIMELINE LOGIC ---

        function initializeTimeline() {
            document.getElementById('prevMonthBtn').addEventListener('click', () => {
                timelineDate.setMonth(timelineDate.getMonth() - 1);
                renderTimeline();
            });
            document.getElementById('nextMonthBtn').addEventListener('click', () => {
                timelineDate.setMonth(timelineDate.getMonth() + 1);
                renderTimeline();
            });
            document.getElementById('todayBtn').addEventListener('click', () => {
                timelineDate = new Date();
                renderTimeline();
            });
        }

        function switchView(view) {
            currentView = view;
            const boardView = document.getElementById('kanbanBoard');
            const timelineView = document.getElementById('timelineView');
            const viewName = document.getElementById('viewName');
            const viewIcon = document.getElementById('viewIcon');

            document.querySelectorAll('.view-menu-item').forEach(item => item.classList.remove('active'));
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
                viewIcon.innerHTML = `<path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>`;
                renderTimeline();
            }
        }

        function getDaysInMonth(year, month) {
            return new Date(year, month + 1, 0).getDate();
        }

        function addDays(date, days) {
            const result = new Date(date);
            result.setDate(result.getDate() + days);
            return result;
        }

        function renderTimeline() {
            const container = document.getElementById('timelineContainer');
            container.innerHTML = '';

            const year = timelineDate.getFullYear();
            const month = timelineDate.getMonth();
            const daysInMonth = getDaysInMonth(year, month);

            document.getElementById('currentMonthYear').textContent = timelineDate.toLocaleDateString('en-US', {
                month: 'long',
                year: 'numeric'
            });

            const columns = Array.from(document.querySelectorAll('#kanbanBoard .column'));
            const columnCount = columns.length;

            const rowLayouts = [];
            const maxLanesByRow = [];
            for (let i = 0; i < columnCount; i++) {
                rowLayouts.push([]);
                maxLanesByRow.push(-1);
            }
            const tasksToRender = [];

            columns.forEach((col, rowIndex) => {
                col.querySelectorAll('.card').forEach(card => {
                    const cardId = card.dataset.cardId;
                    const data = cardData[cardId];

                    if (!data.startDate || !data.endDate) return;

                    const startDate = new Date(data.startDate + 'T00:00:00');
                    const endDate = new Date(data.endDate + 'T00:00:00');

                    if (startDate.getFullYear() > year || (startDate.getFullYear() === year && startDate
                            .getMonth() > month)) return;
                    if (endDate.getFullYear() < year || (endDate.getFullYear() === year && endDate
                        .getMonth() < month)) return;

                    let startDay = 1;
                    if (startDate.getMonth() === month && startDate.getFullYear() === year) {
                        startDay = startDate.getDate();
                    }

                    let endDay = daysInMonth;
                    if (endDate.getMonth() === month && endDate.getFullYear() === year) {
                        endDay = endDate.getDate();
                    }

                    const durationDays = (endDay - startDay) + 1;
                    if (durationDays <= 0) return;

                    let lane = 0;
                    while (true) {
                        const hasOverlap = rowLayouts[rowIndex].some(placedTask =>
                            placedTask.lane === lane && !(endDay < placedTask.startDay || startDay >
                                placedTask.endDay)
                        );
                        if (hasOverlap) {
                            lane++;
                        } else {
                            break;
                        }
                    }
                    rowLayouts[rowIndex].push({
                        startDay,
                        endDay,
                        lane
                    });
                    if (lane > maxLanesByRow[rowIndex]) {
                        maxLanesByRow[rowIndex] = lane;
                    }

                    tasksToRender.push({
                        cardId: card.dataset.cardId,
                        data: data,
                        rowIndex: rowIndex,
                        lane: lane,
                        startDay: startDay,
                        durationDays: durationDays
                    });
                });
            });

            const BASE_ROW_HEIGHT = 60;
            const TASK_HEIGHT = 24;
            const TASK_V_MARGIN = 4;
            const rowHeights = [];
            const rowTopOffsets = [];
            let totalHeight = 0;

            for (let i = 0; i < columnCount; i++) {
                const lanesUsed = maxLanesByRow[i] + 1;
                const contentHeight = (lanesUsed * (TASK_HEIGHT + TASK_V_MARGIN)) + (TASK_V_MARGIN * 2);
                const height = Math.max(BASE_ROW_HEIGHT, contentHeight);

                rowHeights.push(height);
                rowTopOffsets.push(totalHeight);
                totalHeight += height;
            }

            const grid = document.createElement('div');
            grid.className = 'timeline-grid';
            container.appendChild(grid);

            const sidebar = document.createElement('div');
            sidebar.className = 'timeline-sidebar';
            sidebar.innerHTML = `<div class="timeline-sidebar-header"></div>`;
            columns.forEach((col, rowIndex) => {
                const row = document.createElement('div');
                row.className = 'timeline-list-row';
                row.textContent = col.querySelector('.column-name').textContent;
                row.style.height = `${rowHeights[rowIndex]}px`;
                sidebar.appendChild(row);
            });
            grid.appendChild(sidebar);

            const main = document.createElement('div');
            main.className = 'timeline-main';
            grid.appendChild(main);

            const calendarHeader = document.createElement('div');
            calendarHeader.className = 'timeline-calendar-header';
            calendarHeader.style.gridTemplateColumns = `repeat(${daysInMonth}, ${DAY_WIDTH}px)`;

            const today = new Date();
            const todayDate = today.getDate();
            const todayMonth = today.getMonth();
            const todayYear = today.getFullYear();

            for (let i = 1; i <= daysInMonth; i++) {
                const day = document.createElement('div');
                day.className = 'timeline-day';
                const date = new Date(year, month, i);
                const isToday = i === todayDate && month === todayMonth && year === todayYear;
                if (isToday) day.classList.add('today');

                day.innerHTML = `
                    <div class="timeline-day-name">${date.toLocaleDateString('en-US', { weekday: 'short' }).toUpperCase()}</div>
                    <div class="timeline-day-number">${i}</div>
                `;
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

                let rowHtml = '';
                for (let j = 0; j < columnCount; j++) {
                    rowHtml += `<div class="timeline-grid-row-bg" style="height: ${rowHeights[j]}px"></div>`;
                }
                colBg.innerHTML = rowHtml;
                bg.appendChild(colBg);
            }
            body.appendChild(bg);

            tasksToRender.forEach(taskInfo => {
                const taskEl = document.createElement('div');
                taskEl.className = 'timeline-task';
                if (taskInfo.data.isCompleted) taskEl.classList.add('completed');
                taskEl.textContent = taskInfo.data.title;
                taskEl.dataset.cardId = taskInfo.cardId;

                taskEl.style.width = `${taskInfo.durationDays * DAY_WIDTH}px`;
                taskEl.style.height = `${TASK_HEIGHT}px`;
                taskEl.style.top =
                    `${rowTopOffsets[taskInfo.rowIndex] + 5 + (taskInfo.lane * (TASK_HEIGHT + TASK_V_MARGIN))}px`;
                taskEl.style.left = `${(taskInfo.startDay - 1) * DAY_WIDTH}px`;

                taskEl.addEventListener('click', () => {
                    const boardCard = document.querySelector(`.card[data-card-id="${taskInfo.cardId}"]`);
                    if (boardCard) openCardModal(boardCard);
                });

                body.appendChild(taskEl);
            });

            main.appendChild(body);
            setupTimelineInteraction();
        }

        function setupTimelineInteraction() {
            interact('.timeline-task')
                .resizable({
                    edges: {
                        left: true,
                        right: true
                    },
                    listeners: {
                        start(event) {
                            event.target.classList.add('dragging');
                        },
                        move(event) {
                            let target = event.target;
                            let x = (parseFloat(target.getAttribute('data-x')) || 0);

                            target.style.width = event.rect.width + 'px';
                            x += event.deltaRect.left;

                            target.style.transform = 'translate(' + x + 'px)';
                            target.setAttribute('data-x', x);
                        },
                        end(event) {
                            const target = event.target;
                            target.classList.remove('dragging');
                            const cardId = target.dataset.cardId;
                            const data = cardData[cardId];

                            const transformX = parseFloat(target.getAttribute('data-x')) || 0;
                            const finalWidth = parseFloat(target.style.width);

                            if (transformX !== 0) {
                                const startDaysMoved = Math.round(transformX / DAY_WIDTH);
                                const oldStartDate = new Date(data.startDate + 'T00:00:00');
                                const newStartDate = addDays(oldStartDate, startDaysMoved);

                                if (newStartDate > new Date(data.endDate + 'T00:00:00')) {
                                    data.startDate = data.endDate;
                                } else {
                                    data.startDate = newStartDate.toISOString().split('T')[0];
                                }
                            } else {
                                const newDuration = Math.max(1, Math.round(finalWidth / DAY_WIDTH));
                                const currentStartDate = new Date(data.startDate + 'T00:00:00');
                                data.endDate = addDays(currentStartDate, newDuration - 1).toISOString().split('T')[0];
                            }

                            target.style.transform = '';
                            target.removeAttribute('data-x');

                            const boardCard = document.querySelector(`.card[data-card-id="${cardId}"]`);
                            if (boardCard) renderCard(boardCard);

                            renderTimeline();
                        }
                    },
                    modifiers: [
                        interact.modifiers.restrictSize({
                            min: {
                                width: DAY_WIDTH
                            }
                        }),
                        interact.modifiers.snap({
                            targets: [interact.snappers.grid({
                                x: DAY_WIDTH
                            })],
                            range: Infinity,
                            relativePoints: [{
                                x: 0,
                                y: 0
                            }]
                        })
                    ],
                    inertia: false
                })
                .draggable({
                    listeners: {
                        start(event) {
                            event.target.classList.add('dragging');
                        },
                        move(event) {
                            var target = event.target
                            var x = (parseFloat(target.getAttribute('data-x')) || 0) + event.dx
                            target.style.transform = 'translate(' + x + 'px)'
                            target.setAttribute('data-x', x)
                        },
                        end(event) {
                            const target = event.target;
                            target.classList.remove('dragging');
                            const cardId = target.dataset.cardId;
                            const data = cardData[cardId];

                            const transformX = parseFloat(target.getAttribute('data-x')) || 0;
                            const totalDaysMoved = Math.round(transformX / DAY_WIDTH);

                            if (totalDaysMoved !== 0) {
                                data.startDate = addDays(new Date(data.startDate + 'T00:00:00'), totalDaysMoved)
                                    .toISOString().split('T')[0];
                                data.endDate = addDays(new Date(data.endDate + 'T00:00:00'), totalDaysMoved)
                                    .toISOString().split('T')[0];
                            }

                            target.style.transform = '';
                            target.removeAttribute('data-x');

                            const boardCard = document.querySelector(`.card[data-card-id="${cardId}"]`);
                            if (boardCard) renderCard(boardCard);
                            renderTimeline();
                        }
                    },
                    modifiers: [
                        interact.modifiers.snap({
                            targets: [interact.snappers.grid({
                                x: DAY_WIDTH
                            })],
                            range: Infinity,
                            relativePoints: [{
                                x: 0,
                                y: 0
                            }]
                        }),
                        interact.modifiers.restrictRect({
                            restriction: 'parent'
                        })
                    ],
                    inertia: false
                });
        }
    </script>
</body>

</html>
