/**
 * UCS Administration - asynchronous navigation layer.
 * Uses Fetch/History APIs while retaining the legacy jQuery plugin contract
 * consumed by existing modules.
 */
(function (window, document) {
    'use strict';

    var config = window.UCS_ADMIN || {};
    var adminScriptUrl = document.currentScript && document.currentScript.src
        ? document.currentScript.src
        : window.location.href;
    // Resolve shared JavaScript from the application root, not the current
    // module URL (which may be /admin/modules/<module>/index.php).
    var defaultJsRoot = new URL('../../../js/', adminScriptUrl).toString();
    var containerSelector = '#mainContent';
    var activeRequest = null;
    var requestSequence = 0;
    var historyStack = [];
    var loadedAssets = Object.create(null);

    function resolveContainer(selector) {
        return document.querySelector(selector || containerSelector);
    }

    function absoluteUrl(url) {
        return new URL(url, window.location.href).toString();
    }

    function appendData(url, data) {
        if (!data) return url;
        var params = typeof data === 'string' ? data : new URLSearchParams(data).toString();
        if (!params) return url;
        return url + (url.indexOf('?') === -1 ? '?' : '&') + params.replace(/^\?/, '');
    }

    function loadScript(src) {
        var url = absoluteUrl(src);
        if (loadedAssets[url]) return loadedAssets[url];
        loadedAssets[url] = new Promise(function (resolve, reject) {
            var script = document.createElement('script');
            script.src = url;
            script.async = false;
            script.onload = resolve;
            script.onerror = function () {
                delete loadedAssets[url];
                reject(new Error('Unable to load administration asset: ' + url));
            };
            document.head.appendChild(script);
        });
        return loadedAssets[url];
    }

    function ensureCoreAssets() {
        var root = defaultJsRoot;
        return Promise.all([
            loadScript(root + 'gui.js'),
            loadScript(root + 'form.js')
        ]);
    }

    function loadPageAssets(html) {
        var root = defaultJsRoot;
        var assets = [];
        if (/Calendar\.setup|calendar\.js|showCalendar|datePicker/i.test(html)) {
            assets.push(loadScript(root + 'calendar.js'));
        }
        if (/tinyMCE|tiny_mce/i.test(html)) {
            assets.push(loadScript(root + 'tiny_mce/tiny_mce.js'));
        }
        return Promise.all(assets);
    }

    function executeStylesheets(container) {
        Array.prototype.slice.call(container.querySelectorAll('link[rel="stylesheet"]')).forEach(function (link) {
            var href = link.href;
            if (href && !document.querySelector('link[data-ucs-admin-style="' + href.replace(/"/g, '&quot;') + '"]')) {
                var stylesheet = document.createElement('link');
                stylesheet.rel = 'stylesheet';
                stylesheet.href = href;
                stylesheet.setAttribute('data-ucs-admin-style', href);
                document.head.appendChild(stylesheet);
            }
            link.remove();
        });
    }

    function executeScripts(container) {
        var scripts = Array.prototype.slice.call(container.querySelectorAll('script'));
        return scripts.reduce(function (chain, oldScript) {
            return chain.then(function () {
                var script = document.createElement('script');
                Array.prototype.forEach.call(oldScript.attributes, function (attr) {
                    script.setAttribute(attr.name, attr.value);
                });
                if (oldScript.src) {
                    script.src = absoluteUrl(oldScript.getAttribute('src'));
                    script.async = false;
                    return new Promise(function (resolve) {
                        script.onload = resolve;
                        script.onerror = resolve;
                        oldScript.parentNode.replaceChild(script, oldScript);
                    });
                }
                script.text = oldScript.textContent;
                oldScript.parentNode.replaceChild(script, oldScript);
                return Promise.resolve();
            });
        }, Promise.resolve());
    }

    function showLoading(container, enabled) {
        container.setAttribute('aria-busy', enabled ? 'true' : 'false');
        container.classList.toggle('is-loading', enabled);
        var loader = document.querySelector('.loader');
        if (loader) {
            if (enabled) {
                if (!loader.dataset.originalContent) loader.dataset.originalContent = loader.innerHTML;
                loader.textContent = config.loadingText || 'Loading…';
                loader.classList.add('loadingImage');
            } else {
                if (loader.dataset.originalContent) loader.innerHTML = loader.dataset.originalContent;
                loader.classList.remove('loadingImage');
            }
        }
    }

    function registerLegacyEvents(container) {
        if (window.jQuery && window.jQuery.fn.registerAdminEvents) {
            window.jQuery(container).registerAdminEvents({ ajaxifyLink: true, ajaxifyForm: true });
        }
        if (window.jQuery) window.jQuery(container).trigger('simbioAJAXloaded');
        container.dispatchEvent(new CustomEvent('ucs:content-loaded', { bubbles: true }));
    }

    function renderError(container, error) {
        var box = document.createElement('div');
        box.className = 'errorBox admin-load-error';
        box.setAttribute('role', 'alert');
        box.textContent = (config.errorText || 'Unable to load this page. Please try again.') +
            (error && error.message ? ' (' + error.message + ')' : '');
        container.replaceChildren(box);
    }

    function navigate(url, options) {
        options = options || {};
        var target = resolveContainer(options.container);
        if (!target) return Promise.reject(new Error('Administration content container was not found.'));

        var method = String(options.method || 'GET').toUpperCase();
        var data = options.data !== undefined ? options.data : options.addData;
        var requestUrl = absoluteUrl(method === 'GET' ? appendData(url, data) : url);
        var requestId = ++requestSequence;

        if (activeRequest) activeRequest.abort();
        var controller = new AbortController();
        activeRequest = controller;
        showLoading(target, true);

        var headers = new Headers({ 'X-Requested-With': 'XMLHttpRequest' });
        var body;
        if (method !== 'GET' && data) {
            if (data instanceof FormData || data instanceof URLSearchParams) {
                body = data;
            } else if (typeof data === 'string') {
                body = data;
                headers.set('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');
            } else {
                body = new URLSearchParams(data);
            }
        }

        return ensureCoreAssets().then(function () {
            return fetch(requestUrl, {
                method: method,
                body: body,
                headers: headers,
                credentials: 'same-origin',
                signal: controller.signal,
                redirect: 'follow'
            });
        }).then(function (response) {
            if (!response.ok) throw new Error('HTTP ' + response.status + ' ' + response.statusText);
            return response.text();
        }).then(function (html) {
            return loadPageAssets(html).then(function () { return html; });
        }).then(function (html) {
            if (requestId !== requestSequence) return target;
            var template = document.createElement('template');
            template.innerHTML = html;
            target.replaceChildren(template.content);
            executeStylesheets(target);
            return executeScripts(target).then(function () {
                showLoading(target, false);
                if (method === 'GET') syncModuleNavigation(requestUrl);
                registerLegacyEvents(target);
                if (options.history !== false && method === 'GET') {
                    var state = { url: requestUrl, container: options.container || containerSelector };
                    historyStack.unshift(state);
                    if (historyStack.length > 30) historyStack.pop();
                    window.jQuery && (window.jQuery.ajaxHistory = historyStack.map(function (item) {
                        return { url: item.url, elmt: target };
                    }));
                    if (options.pushState !== false) {
                        window.history.pushState({ ucsAdmin: true, url: requestUrl }, '', requestUrl);
                    }
                }
                return target;
            });
        }).catch(function (error) {
            if (error.name === 'AbortError') return target;
            if (requestId === requestSequence) {
                showLoading(target, false);
                renderError(target, error);
            }
            throw error;
        });
    }

    function syncModuleNavigation(url) {
        var parsed = new URL(url, window.location.href);
        var modulePath = parsed.searchParams.get('mod');
        if (!modulePath) return;
        var menu = document.querySelector('#mainMenu #menuList');
        if (!menu) return;
        Array.prototype.forEach.call(menu.querySelectorAll(':scope > li.module-menu-item'), function (item) {
            var moduleLink = item.querySelector(':scope > a.menu');
            var submenu = item.querySelector(':scope > .module-submenu');
            var itemUrl;
            try { itemUrl = new URL(moduleLink.href, window.location.href); } catch (ignore) { return; }
            var isCurrent = itemUrl.searchParams.get('mod') === modulePath;
            moduleLink.classList.toggle('menuCurrent', isCurrent);
            if (submenu) submenu.hidden = !isCurrent;
        });
    }

    function loadInitialModule() {
        var target = document.querySelector('#mainContent[data-initial-url]');
        if (target && target.dataset.initialUrl) {
            navigate(target.dataset.initialUrl, { pushState: false }).catch(function () {});
        }
    }

    document.addEventListener('click', function (event) {
        var moduleTitle = event.target.closest('#mainMenu li.module-menu-item > a.menu');
        if (moduleTitle && !event.defaultPrevented && event.button === 0 &&
            !event.metaKey && !event.ctrlKey && !event.shiftKey && !event.altKey) {
            event.preventDefault();
            var parentItem = moduleTitle.closest('li.module-menu-item');
            var submenu = parentItem.querySelector(':scope > .module-submenu');
            if (!submenu) return;
            var shouldOpen = submenu.hidden;
            var menu = parentItem.parentNode;
            Array.prototype.forEach.call(menu.querySelectorAll(':scope > li.module-menu-item > .module-submenu'), function (item) {
                item.hidden = true;
            });
            Array.prototype.forEach.call(menu.querySelectorAll(':scope > li.module-menu-item > a.menu'), function (item) {
                item.setAttribute('aria-expanded', 'false');
            });
            submenu.hidden = !shouldOpen;
            moduleTitle.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
            return;
        }

        var link = event.target.closest('#mainMenu a.subMenuItem, #mainContent a:not(.notAJAX)');
        if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (link.closest('#mainMenu') && !link.closest('li.module-menu-item')) return;
        var href = link.getAttribute('href');
        if (!href || href.charAt(0) === '#' || /^javascript:/i.test(href) || link.target || link.hasAttribute('download')) return;
        var parsed = new URL(href, window.location.href);
        if (parsed.origin !== window.location.origin) return;
        event.preventDefault();
        var loadContainer = link.getAttribute('loadcontainer');
        navigate(parsed.toString(), { container: loadContainer ? '#' + loadContainer : containerSelector })
            .catch(function () {});
    });

    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (event.defaultPrevented || !form.matches('#mainContent .menuBox form:not(.notAJAX), #mainContent form[data-ajax]')) return;
        if (form.target) return;
        event.preventDefault();
        var method = (form.method || 'GET').toUpperCase();
        var action = form.action || window.location.href;
        var data = method === 'GET' ? new URLSearchParams(new FormData(form)) : new FormData(form);
        navigate(action, { method: method, data: data, container: form.getAttribute('loadcontainer') ? '#' + form.getAttribute('loadcontainer') : containerSelector })
            .catch(function () {});
    });

    window.addEventListener('popstate', function (event) {
        if (event.state && event.state.ucsAdmin && event.state.url) {
            navigate(event.state.url, { history: false, pushState: false }).catch(function () {});
        } else if (window.location.pathname.indexOf('/admin/') !== -1) {
            window.location.reload();
        }
    });

    if (window.jQuery) {
        window.jQuery.ajaxHistory = [];
        window.jQuery.addAjaxHistory = function (url, element) {
            historyStack.unshift({ url: url, container: containerSelector });
            if (historyStack.length > 30) historyStack.pop();
        };
        window.jQuery.ajaxPrevious = function (steps) {
            var index = Math.max(0, (steps || 1) - 1);
            var entry = historyStack[index];
            if (entry) navigate(entry.url, { history: false }).catch(function () {});
            else window.history.back();
        };
        window.jQuery.fn.simbioAJAX = function (url, params, legacyData) {
            var options = {};
            if (typeof params === 'string') {
                options.method = params;
                options.addData = legacyData || '';
            } else if (params && typeof params === 'object') {
                options = params;
            }
            var selector = this.length && this[0].id ? '#' + this[0].id : containerSelector;
            options.container = selector;
            navigate(url, options).catch(function () {});
            return this;
        };
    }

    window.UCSAdmin = {
        navigate: navigate,
        loadAsset: loadScript,
        ensureCoreAssets: ensureCoreAssets,
        getLatestURL: function () { return historyStack.length ? historyStack[0].url : window.location.href; }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', loadInitialModule);
    } else {
        loadInitialModule();
    }
}(window, document));
