<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Ma To-Do List')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ============================================
           VARIABLES
           ============================================ */
        :root {
            --deepseek-blue: #0d1b2a;
            --deepseek-blue-light: #1b2d45;
            --lime-green: #a8e600;
            --lime-green-dark: #7fb800;
            --dark-orange: #e85d04;
            --text-light: #e8edf2;
            --text-muted: #8a9bb5;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: var(--deepseek-blue);
            min-height: 100vh;
            padding: 12px 0 30px 0;
            font-family: -apple-system, 'Segoe UI', Roboto, sans-serif;
            color: var(--text-light);
        }

        .main-container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 12px;
        }

        /* ============================================
           NAVIGATION - Version mobile friendly
           ============================================ */
        .navbar-custom {
            background: var(--deepseek-blue-light);
            border-radius: 16px;
            padding: 12px 16px;
            margin-bottom: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(168, 230, 0, 0.08);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .navbar-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }

        .navbar-brand-custom {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-light);
            font-size: 1.1rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .navbar-brand-custom .brand-icon {
            font-size: 1.5rem;
            color: var(--lime-green);
        }

        .navbar-brand-custom .brand-text {
            background: linear-gradient(135deg, var(--lime-green), var(--lime-green-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }

        /* Menu hamburger mobile */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--text-light);
            font-size: 1.5rem;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .menu-toggle:hover {
            background: rgba(168, 230, 0, 0.1);
        }

        .navbar-links {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            align-items: center;
            width: 100%;
            transition: all 0.3s ease;
        }

        .navbar-links.mobile-hidden {
            display: none;
        }

        .nav-link-custom {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            background: rgba(168, 230, 0, 0.08);
            color: var(--text-muted);
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .nav-link-custom:hover {
            background: rgba(168, 230, 0, 0.15);
            color: var(--lime-green);
        }

        .nav-link-custom.active {
            background: var(--lime-green);
            color: var(--deepseek-blue);
            box-shadow: 0 4px 15px rgba(168, 230, 0, 0.3);
        }

        .nav-link-custom .nav-badge {
            background: var(--dark-orange);
            color: white;
            font-size: 0.55rem;
            padding: 1px 6px;
            border-radius: 50px;
            font-weight: 700;
        }

        /* Dropdown mobile */
        .dropdown-menu-custom {
            background: var(--deepseek-blue-light);
            border: 1px solid rgba(168, 230, 0, 0.1);
            border-radius: 12px;
            padding: 8px 0;
            min-width: 180px;
        }

        .dropdown-menu-custom .dropdown-item {
            color: var(--text-light);
            padding: 8px 16px;
            font-size: 0.85rem;
        }

        .dropdown-menu-custom .dropdown-item:hover {
            background: rgba(168, 230, 0, 0.1);
            color: var(--lime-green);
        }

        .dropdown-menu-custom .dropdown-item.danger {
            color: var(--dark-orange);
        }

        .dropdown-menu-custom .dropdown-item.danger:hover {
            background: rgba(232, 93, 4, 0.15);
        }

        .dropdown-menu-custom .user-email {
            color: var(--text-muted);
            font-size: 0.8rem;
            padding: 8px 16px;
            display: block;
        }

        /* ============================================
           CITATION - Mobile friendly
           ============================================ */
        .quote-card {
            background: linear-gradient(135deg, var(--deepseek-blue-light) 0%, #243b5a 100%);
            border-radius: 16px;
            padding: 18px 20px;
            margin-bottom: 20px;
            border-left: 4px solid var(--lime-green);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .quote-card::before {
            content: '"';
            position: absolute;
            right: 15px;
            top: -10px;
            font-size: 80px;
            color: var(--lime-green);
            opacity: 0.08;
            font-family: Georgia, serif;
        }

        .quote-icon {
            font-size: 1.3rem;
            color: var(--lime-green);
            margin-right: 12px;
            flex-shrink: 0;
        }

        .quote-text {
            font-size: 0.95rem;
            font-style: italic;
            color: var(--text-light);
            line-height: 1.5;
            margin-bottom: 4px;
        }

        .quote-author {
            color: var(--lime-green);
            font-weight: 600;
            font-size: 0.85rem;
        }

        .quote-date {
            color: var(--text-muted);
            font-size: 0.7rem;
            margin-left: 8px;
        }

        /* ============================================
           TASK CARD - Mobile friendly
           ============================================ */
        .task-card {
            background: var(--deepseek-blue-light);
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(168, 230, 0, 0.08);
        }

        .task-header {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 18px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(168, 230, 0, 0.1);
        }

        .task-header h2 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-light);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .task-header h2 i {
            color: var(--lime-green);
            font-size: 1.2rem;
        }

        .task-badge {
            background: var(--dark-orange);
            color: white;
            padding: 2px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .header-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            width: 100%;
        }

        .header-actions .btn-add,
        .header-actions .btn-export {
            flex: 1;
            justify-content: center;
            padding: 8px 16px;
            font-size: 0.8rem;
            min-width: 0;
        }

        /* ============================================
           BOUTONS
           ============================================ */
        .btn-add {
            background: var(--lime-green);
            color: var(--deepseek-blue);
            border: none;
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(168, 230, 0, 0.25);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            font-size: 0.85rem;
        }

        .btn-add:hover {
            background: var(--lime-green-dark);
            color: var(--deepseek-blue);
            transform: translateY(-2px);
        }

        .btn-export {
            background: rgba(232, 93, 4, 0.12);
            color: var(--dark-orange);
            border: 2px solid var(--dark-orange);
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            font-size: 0.85rem;
        }

        .btn-export:hover {
            background: var(--dark-orange);
            color: white;
        }

        /* ============================================
           FILTRES - Mobile first
           ============================================ */
        .filters-section {
            background: rgba(13, 27, 42, 0.5);
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 18px;
            border: 1px solid rgba(168, 230, 0, 0.06);
        }

        .filters-section .form-control,
        .filters-section .form-select {
            background: rgba(13, 27, 42, 0.6);
            border: 2px solid rgba(168, 230, 0, 0.12);
            color: var(--text-light);
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 0.85rem;
            width: 100%;
        }

        .filters-section .form-control:focus,
        .filters-section .form-select:focus {
            border-color: var(--lime-green);
            box-shadow: 0 0 0 3px rgba(168, 230, 0, 0.08);
            outline: none;
        }

        .filters-section .form-control::placeholder {
            color: var(--text-muted);
        }

        .filters-section .form-select option {
            background: var(--deepseek-blue);
            color: var(--text-light);
        }

        .filters-section .form-label {
            font-size: 0.7rem;
            color: var(--text-muted);
            margin-bottom: 4px;
            display: block;
        }

        .btn-filter {
            background: var(--lime-green);
            color: var(--deepseek-blue);
            border: none;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            cursor: pointer;
            font-size: 0.85rem;
        }

        .btn-filter:hover {
            background: var(--lime-green-dark);
        }

        .btn-reset {
            background: rgba(138, 155, 181, 0.15);
            color: var(--text-muted);
            border: 1px solid var(--text-muted);
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            font-size: 0.85rem;
        }

        /* ============================================
           TASK ITEMS - Mobile optimized
           ============================================ */
        .task-item {
            background: rgba(13, 27, 42, 0.5);
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 10px;
            border-left: 4px solid var(--text-muted);
            transition: all 0.3s ease;
        }

        .task-item.priority-Importante,
        .task-item.priority-high {
            border-left-color: #e85d04;
        }

        .task-item.priority-Moyenne,
        .task-item.priority-medium {
            border-left-color: #f4a261;
        }

        .task-item.priority-Basse,
        .task-item.priority-low {
            border-left-color: #a8e600;
        }

        .task-content {
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .task-check {
            margin-top: 2px;
            flex-shrink: 0;
        }

        .btn-complete {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 2px solid var(--text-muted);
            background: transparent;
            color: var(--text-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
            padding: 0;
            font-size: 0.7rem;
        }

        .btn-complete:hover {
            border-color: var(--lime-green);
            color: var(--lime-green);
        }

        .btn-complete.completed {
            background: var(--lime-green);
            border-color: var(--lime-green);
            color: var(--deepseek-blue);
        }

        .task-info {
            flex: 1;
            min-width: 0;
        }

        .task-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-light);
            margin-bottom: 2px;
            word-break: break-word;
        }

        .task-title.completed {
            text-decoration: line-through;
            color: var(--text-muted);
        }

        .task-description {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-bottom: 4px;
            word-break: break-word;
        }

        .task-description.completed {
            text-decoration: line-through;
            opacity: 0.6;
        }

        .task-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            font-size: 0.65rem;
            color: var(--text-muted);
            align-items: center;
            margin-top: 4px;
        }

        .priority-tag {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 1px 8px;
            border-radius: 50px;
            font-size: 0.6rem;
            font-weight: 600;
        }

        .priority-tag.Importante,
        .priority-tag.high {
            background: rgba(232, 93, 4, 0.2);
            color: #e85d04;
        }

        .priority-tag.Moyenne,
        .priority-tag.medium {
            background: rgba(244, 162, 97, 0.2);
            color: #f4a261;
        }

        .priority-tag.Basse,
        .priority-tag.low {
            background: rgba(168, 230, 0, 0.2);
            color: #a8e600;
        }

        .category-tag {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 1px 8px;
            border-radius: 50px;
            font-size: 0.6rem;
            font-weight: 600;
            background: rgba(168, 230, 0, 0.1);
            color: var(--lime-green);
        }

        .due-date {
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }

        .due-date.overdue {
            color: var(--dark-orange);
        }

        .due-date.today {
            color: var(--lime-green);
        }

        .task-actions {
            display: flex;
            gap: 6px;
            margin-top: 10px;
            justify-content: flex-end;
            border-top: 1px solid rgba(168, 230, 0, 0.06);
            padding-top: 10px;
        }

        .btn-action {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: none;
            background: rgba(168, 230, 0, 0.08);
            color: var(--text-muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .btn-action:hover {
            background: rgba(168, 230, 0, 0.2);
            color: var(--lime-green);
        }

        .btn-action.delete:hover {
            background: rgba(232, 93, 4, 0.2);
            color: var(--dark-orange);
        }

        /* ============================================
           PAGINATION - Mobile
           ============================================ */
        .pagination {
            margin-top: 16px;
            justify-content: center;
            gap: 4px;
        }

        .pagination .page-link {
            background: rgba(13, 27, 42, 0.6);
            border: 1px solid rgba(168, 230, 0, 0.1);
            color: var(--text-light);
            padding: 6px 12px;
            font-size: 0.8rem;
            border-radius: 8px;
        }

        .pagination .page-link:hover {
            background: var(--lime-green);
            color: var(--deepseek-blue);
        }

        .pagination .active .page-link {
            background: var(--lime-green);
            color: var(--deepseek-blue);
            border-color: var(--lime-green);
        }

        .pagination .disabled .page-link {
            opacity: 0.3;
        }

        .pagination-info {
            color: var(--text-muted);
            font-size: 0.75rem;
            text-align: center;
            margin-top: 10px;
        }

        /* ============================================
           EMPTY STATE
           ============================================ */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }

        .empty-state i {
            font-size: 3rem;
            color: rgba(168, 230, 0, 0.12);
            margin-bottom: 15px;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 1rem;
            margin-bottom: 15px;
        }

        /* ============================================
           FORMULAIRES
           ============================================ */
        .form-control,
        .form-select {
            background: rgba(13, 27, 42, 0.6);
            border: 2px solid rgba(168, 230, 0, 0.12);
            color: var(--text-light);
            border-radius: 12px;
            padding: 10px 14px;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 0.9rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--lime-green);
            box-shadow: 0 0 0 3px rgba(168, 230, 0, 0.08);
            outline: none;
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        .form-select option {
            background: var(--deepseek-blue);
            color: var(--text-light);
        }

        .form-label {
            color: var(--text-light);
            font-weight: 600;
            margin-bottom: 6px;
            font-size: 0.85rem;
        }

        .form-label .required {
            color: var(--dark-orange);
        }

        .invalid-feedback {
            color: var(--dark-orange);
            font-size: 0.8rem;
            margin-top: 4px;
        }

        .btn-cancel {
            background: rgba(232, 93, 4, 0.12);
            border: 2px solid var(--dark-orange);
            color: var(--dark-orange);
            border-radius: 50px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex: 1;
            font-size: 0.85rem;
        }

        .btn-cancel:hover {
            background: var(--dark-orange);
            color: white;
        }

        /* ============================================
           ALERT
           ============================================ */
        .alert-success {
            background: rgba(168, 230, 0, 0.12);
            border: 1px solid var(--lime-green);
            color: var(--lime-green);
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 16px;
            font-size: 0.85rem;
        }

        .alert-success .btn-close {
            filter: brightness(0) invert(1);
        }

        /* ============================================
           FOOTER - Mobile
           ============================================ */
        .footer-credit {
            text-align: center;
            margin-top: 30px;
            padding: 16px 0;
            border-top: 1px solid rgba(168, 230, 0, 0.06);
            color: var(--text-muted);
            font-size: 0.7rem;
            opacity: 0.6;
            transition: opacity 0.3s ease;
        }

        .footer-credit:hover {
            opacity: 1;
        }

        .footer-credit .highlight {
            color: var(--lime-green);
            font-weight: 700;
        }

        .footer-credit .badge-m2 {
            display: inline-block;
            background: rgba(168, 230, 0, 0.1);
            color: var(--lime-green);
            padding: 1px 8px;
            border-radius: 50px;
            font-size: 0.55rem;
            font-weight: 600;
            margin-left: 4px;
            border: 1px solid rgba(168, 230, 0, 0.08);
        }

        .footer-credit .separator {
            margin: 0 8px;
            opacity: 0.2;
        }

        /* ============================================
           ANIMATIONS
           ============================================ */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .quote-card,
        .task-card {
            animation: fadeInUp 0.5s ease-out;
        }

        .task-item {
            animation: fadeInUp 0.4s ease-out;
            animation-fill-mode: both;
        }

        .task-item:nth-child(1) { animation-delay: 0.05s; }
        .task-item:nth-child(2) { animation-delay: 0.1s; }
        .task-item:nth-child(3) { animation-delay: 0.15s; }
        .task-item:nth-child(4) { animation-delay: 0.2s; }
        .task-item:nth-child(5) { animation-delay: 0.25s; }

        /* ============================================
           SCROLLBAR
           ============================================ */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: var(--deepseek-blue); }
        ::-webkit-scrollbar-thumb { background: var(--lime-green); border-radius: 10px; }

        /* ============================================
           RESPONSIVE - Mobile First
           ============================================ */

        /* Tablettes et petits écrans */
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }

            .navbar-links {
                display: none;
                flex-direction: column;
                align-items: stretch;
                gap: 6px;
                padding-top: 10px;
                border-top: 1px solid rgba(168, 230, 0, 0.08);
                margin-top: 10px;
            }

            .navbar-links.mobile-open {
                display: flex;
            }

            .nav-link-custom {
                justify-content: center;
                padding: 10px 14px;
                font-size: 0.85rem;
                width: 100%;
            }

            .dropdown-menu-custom {
                position: relative !important;
                transform: none !important;
                inset: auto !important;
                margin-top: 6px;
                width: 100%;
            }

            .task-meta {
                gap: 4px;
            }

            .task-actions {
                gap: 4px;
            }
        }

        /* Très petits écrans (téléphones) */
        @media (max-width: 480px) {
            body {
                padding: 8px 0 20px 0;
            }

            .main-container {
                padding: 0 8px;
            }

            .navbar-custom {
                padding: 10px 12px;
                border-radius: 12px;
            }

            .navbar-brand-custom {
                font-size: 0.95rem;
            }

            .navbar-brand-custom .brand-icon {
                font-size: 1.2rem;
            }

            .quote-card {
                padding: 14px 16px;
                border-radius: 12px;
            }

            .quote-text {
                font-size: 0.85rem;
            }

            .quote-author {
                font-size: 0.75rem;
            }

            .task-card {
                padding: 12px;
                border-radius: 12px;
            }

            .task-header h2 {
                font-size: 1.1rem;
            }

            .task-item {
                padding: 12px 14px;
                border-radius: 10px;
            }

            .task-title {
                font-size: 0.85rem;
            }

            .task-description {
                font-size: 0.7rem;
            }

            .task-meta {
                font-size: 0.55rem;
                gap: 3px;
            }

            .priority-tag {
                font-size: 0.5rem;
                padding: 1px 6px;
            }

            .category-tag {
                font-size: 0.5rem;
                padding: 1px 6px;
            }

            .btn-add {
                font-size: 0.75rem;
                padding: 6px 14px;
            }

            .btn-export {
                font-size: 0.75rem;
                padding: 6px 14px;
            }

            .form-control,
            .form-select {
                padding: 8px 12px;
                font-size: 0.85rem;
            }

            .footer-credit {
                font-size: 0.6rem;
                padding: 12px 0;
            }

            .filters-section {
                padding: 12px;
            }

            .filters-section .form-control,
            .filters-section .form-select {
                font-size: 0.8rem;
                padding: 6px 10px;
            }

            .empty-state {
                padding: 30px 15px;
            }

            .empty-state i {
                font-size: 2.5rem;
            }

            .empty-state p {
                font-size: 0.9rem;
            }
        }

        /* Grands écrans */
        @media (min-width: 769px) {
            .menu-toggle {
                display: none !important;
            }

            .navbar-links {
                display: flex !important;
                flex-wrap: wrap;
                width: auto;
            }

            .nav-link-custom {
                white-space: nowrap;
            }

            .task-header {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }

            .header-actions {
                width: auto;
            }

            .header-actions .btn-add,
            .header-actions .btn-export {
                flex: none;
            }

            .task-actions {
                margin-top: 0;
                border-top: none;
                padding-top: 0;
            }
        }
    </style>
</head>
<body>

    <div class="main-container">

        <!-- ==========================================
        NAVIGATION
        ========================================== -->
        <nav class="navbar-custom">
            <div class="navbar-top">
                <!-- Brand -->
                <a href="{{ route('tasks.index') }}" class="navbar-brand-custom">
                    <span class="brand-icon"><i class="fas fa-tasks"></i></span>
                    <span>
                        <span class="brand-text">ToDo</span>
                        <span style="color: var(--text-muted); font-weight: 400;">Manager</span>
                    </span>
                </a>

                <!-- Menu Toggle (Mobile) -->
                <button class="menu-toggle" id="menuToggle" aria-label="Menu">
                    <i class="fas fa-bars"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <div class="navbar-links" id="navbarLinks">
                <!-- Lien Tâches -->
                <a href="{{ route('tasks.index') }}" class="nav-link-custom {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                    <i class="fas fa-tasks nav-icon"></i>
                    Tâches
                    @auth
                        @php
                            $taskCount = \App\Models\Task::where('user_id', auth()->id())->where('is_completed', false)->count();
                        @endphp
                        @if($taskCount > 0)
                            <span class="nav-badge">{{ $taskCount }}</span>
                        @endif
                    @endauth
                </a>

                <!-- Lien Réunions -->
                <a href="{{ route('meetings.index') }}" class="nav-link-custom {{ request()->routeIs('meetings.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check nav-icon"></i>
                    Réunions
                    @auth
                        @php
                            $meetingCount = \App\Models\Meeting::where('user_id', auth()->id())->where('is_active', true)->count();
                        @endphp
                        @if($meetingCount > 0)
                            <span class="nav-badge">{{ $meetingCount }}</span>
                        @endif
                    @endauth
                </a>

                <!-- Lien Export -->
                <a href="{{ route('tasks.export.pdf') }}" class="nav-link-custom" style="background: rgba(232, 93, 4, 0.08); color: var(--dark-orange);">
                    <i class="fas fa-file-pdf nav-icon"></i>
                    Export
                </a>

                <!-- Menu utilisateur -->
                @auth
                    <div class="dropdown" style="display: inline-block; width: 100%;">
                        <button class="nav-link-custom" style="background: rgba(168, 230, 0, 0.05); cursor: pointer; border: none; width: 100%; justify-content: center;" 
                                data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle nav-icon"></i>
                            {{ auth()->user()->name }}
                            <i class="fas fa-chevron-down" style="font-size: 0.6rem; margin-left: 4px;"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-custom">
                            <li><span class="user-email"><i class="fas fa-envelope me-2"></i> {{ auth()->user()->email }}</span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item danger" style="border: none; background: none; width: 100%; text-align: left;">
                                        <i class="fas fa-sign-out-alt me-2"></i> Se déconnecter
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </nav>

        <!-- ==========================================
        CONTENU PRINCIPAL
        ========================================== -->
        @yield('content')

    </div>

    <!-- ==========================================
    FOOTER CREDIT
    ========================================== -->
    <footer class="footer-credit">
        <p style="margin: 0;">
           
            Fait avec <i class="fas fa-heart" style="color: #e85d04; margin: 0 3px;"></i> par 
            <span class="highlight">Youmbi Desire</span>
            <span class="badge-m2">L3 en informatique</span>
            <span class="separator">|</span>
             <i class="fas fa-phone-alt" style="color: var(--lime-green); margin-right: 4px; font-size: 0.6rem;"></i>
            <span style="opacity: 0.4;"> (+237) 674-52-62-47 / 658-95-10-81</span>
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Menu toggle pour mobile
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.getElementById('menuToggle');
            const navbarLinks = document.getElementById('navbarLinks');

            if (menuToggle && navbarLinks) {
                menuToggle.addEventListener('click', function() {
                    navbarLinks.classList.toggle('mobile-open');
                    const icon = menuToggle.querySelector('i');
                    if (navbarLinks.classList.contains('mobile-open')) {
                        icon.className = 'fas fa-times';
                    } else {
                        icon.className = 'fas fa-bars';
                    }
                });
            }

            // Auto-fermer les alertes
            const alerts = document.querySelectorAll('.alert-success');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const closeBtn = alert.querySelector('.btn-close');
                    if (closeBtn) {
                        closeBtn.click();
                    }
                }, 4000);
            });
        });
    </script>

</body>
</html>
