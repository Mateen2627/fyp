(function () {
    'use strict';

    var activeRequest = null;
    var wrapperSelector = '.content-wrapper';

    function isNavigable(link) {
        if (!link || !link.href || link.target || link.hasAttribute('download')) return false;
        var url;
        try { url = new URL(link.href, window.location.href); } catch (error) { return false; }
        return url.origin === window.location.origin && !link.hasAttribute('data-no-ajax');
    }

    function runPageScripts(root) {
        root.querySelectorAll('script').forEach(function (oldScript) {
            if (oldScript.src) return;
            var script = document.createElement('script');
            script.text = oldScript.textContent
                .replace(/document\.addEventListener\((['"])DOMContentLoaded\1\s*,\s*function\s*\(/g, "document.addEventListener('app:page-loaded', function (")
                .replace(/\$\(document\)\.ready\s*\(/g, "document.addEventListener('app:page-loaded', ");
            try { oldScript.replaceWith(script); }
            catch (error) { console.error('Page script initialization failed:', error); }
        });
        try { document.dispatchEvent(new CustomEvent('app:page-loaded')); }
        catch (error) { console.error('Page initialization event failed:', error); }
    }

    function syncSidebar(incomingDocument) {
        var currentSidebar = document.querySelector('.sidebar');
        var incomingSidebar = incomingDocument.querySelector('.sidebar');
        if (!currentSidebar || !incomingSidebar) return;

        var incomingLinks = {};
        incomingSidebar.querySelectorAll('a.nav-link[href]').forEach(function (link) {
            var key = link.getAttribute('href');
            if (!incomingLinks[key]) incomingLinks[key] = [];
            incomingLinks[key].push(link);
        });

        currentSidebar.querySelectorAll('a.nav-link[href]').forEach(function (link) {
            var matches = incomingLinks[link.getAttribute('href')] || [];
            var match = matches.shift();
            link.classList.toggle('active', !!match && match.classList.contains('active'));
        });

        currentSidebar.querySelectorAll('li.nav-item-submenu').forEach(function (item) {
            var hasActiveLink = !!item.querySelector('a.nav-link.active');
            item.classList.toggle('nav-item-expanded', hasActiveLink);
            item.classList.toggle('nav-item-open', hasActiveLink);
        });
    }

    function navigate(url, addHistory) {
        if (activeRequest) activeRequest.abort();
        activeRequest = new AbortController();
        var contentReplaced = false;
        document.documentElement.classList.add('module-loading');

        fetch(url, {
            method: 'GET',
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
            signal: activeRequest.signal
        }).then(function (response) {
            if (!response.ok) throw new Error('Navigation failed');
            return response.text().then(function (html) { return { html: html, url: response.url }; });
        }).then(function (result) {
            var parsed = new DOMParser().parseFromString(result.html, 'text/html');
            var incoming = parsed.querySelector(wrapperSelector);
            var current = document.querySelector(wrapperSelector);
            if (!incoming || !current) {
                window.location.assign(result.url);
                return;
            }

            current.replaceWith(incoming);
            contentReplaced = true;
            syncSidebar(parsed);
            document.title = parsed.title;
            document.body.className = parsed.body.className;
            if (addHistory) window.history.pushState({ moduleNavigation: true }, '', result.url);
            runPageScripts(incoming);
            window.scrollTo(0, 0);
            window.dispatchEvent(new CustomEvent('app:navigated', { detail: { url: result.url } }));
        }).catch(function (error) {
            if (error.name !== 'AbortError' && !contentReplaced) {
                var content = document.querySelector('.content');
                if (content) {
                    var alert = document.createElement('div');
                    alert.className = 'alert alert-danger';
                    alert.textContent = 'This page could not be loaded. Please try again.';
                    content.prepend(alert);
                }
                console.error('Module navigation failed:', error);
            }
        }).finally(function () {
            activeRequest = null;
            document.documentElement.classList.remove('module-loading');
        });
    }

    document.addEventListener('click', function (event) {
        var link = event.target.closest('.sidebar a[href]');
        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || !isNavigable(link)) return;
        var url = new URL(link.href, window.location.href);
        if (url.hash && url.pathname === window.location.pathname && url.search === window.location.search) return;
        event.preventDefault();
        navigate(url.href, true);
    });

    window.addEventListener('popstate', function () { navigate(window.location.href, false); });
})();
