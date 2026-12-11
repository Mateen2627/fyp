{{-- Page header: title, optional subtitle and the current session.
     Optional sections you can set on any page:
       @section('page_icon', 'fa-user-graduate')      Font Awesome icon class (default: fa-layer-group)
       @section('page_subtitle', 'Short description')  Line under the title --}}
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div id="page-header" class="page-header">
    <div class="ph-inner">
        <div class="ph-title">
            <span class="ph-icon" aria-hidden="true"><i class="fas @yield('page_icon', 'fa-layer-group')"></i></span>
            <div class="ph-text">
                <h1 class="ph-heading">@yield('page_title')</h1>
                @hasSection('page_subtitle')
                    <p class="ph-subtitle">@yield('page_subtitle')</p>
                @endif
            </div>
        </div>

        @if (Qs::userIsSuperAdmin())
            <!-- <a href="{{ route('settings') }}" class="ph-session" title="Change session settings">
                <span class="ph-session-icon" aria-hidden="true"><i class="fas fa-calendar-check"></i></span>
                <span class="ph-session-text">
                    <small>Current session</small>
                    <strong>{{ Qs::getSetting('current_session') }}</strong>
                </span>
                <i class="fas fa-chevron-right ph-session-arrow" aria-hidden="true"></i>
            </a> -->
        @else
            <!-- <span class="ph-session is-static">
                <span class="ph-session-icon" aria-hidden="true"><i class="fas fa-calendar-check"></i></span>
                <span class="ph-session-text">
                    <small>Current session</small>
                    <strong>{{ Qs::getSetting('current_session') }}</strong>
                </span>
            </span> -->
        @endif
    </div>
</div>

<style>
    #page-header.page-header {
        --ph-ink: #0f172a;
        --ph-muted: #64748b;
        --ph-line: #e2e8f0;
        --ph-primary: #4f46e5;

        margin: 0;
        padding: 20px 24px;
        background: #fff;
        border-bottom: 1px solid var(--ph-line);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }
    #page-header .ph-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px 24px;
    }
    #page-header .ph-title { display: flex; align-items: center; gap: 14px; min-width: 0; }
    #page-header .ph-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 14px;
        border: 1px solid #e0e7ff;
        background: linear-gradient(135deg, #eef2ff 0%, #fdf2f8 100%);
        color: var(--ph-primary);
        font-size: 1.05rem;
    }
    #page-header .ph-heading {
        margin: 0;
        font-size: 1.35rem;
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -0.02em;
        color: var(--ph-ink);
    }
    #page-header .ph-subtitle { margin: 2px 0 0; font-size: 0.875rem; color: var(--ph-muted); }

    /* Session chip */
    #page-header .ph-session {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 8px 14px 8px 8px;
        border: 1px solid var(--ph-line);
        border-radius: 14px;
        background: #f8fafc;
        color: var(--ph-ink);
        text-decoration: none;
        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }
    #page-header a.ph-session:hover {
        border-color: #c7d2fe;
        background: #fff;
        box-shadow: 0 10px 22px -16px rgba(79, 70, 229, 0.6);
        color: var(--ph-ink);
        text-decoration: none;
    }
    #page-header .ph-session-icon {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: #ecfdf5;
        color: #059669;
    }
    #page-header .ph-session-text { display: flex; flex-direction: column; line-height: 1.2; }
    #page-header .ph-session-text small {
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--ph-muted);
    }
    #page-header .ph-session-text strong { font-size: 0.95rem; font-weight: 700; }
    #page-header .ph-session-arrow { font-size: 0.7rem; color: #94a3b8; margin-left: 4px; }

    @media (max-width: 575.98px) {
        #page-header.page-header { padding: 16px; }
        #page-header .ph-heading { font-size: 1.15rem; }
        #page-header .ph-session { width: 100%; }
    }
</style>