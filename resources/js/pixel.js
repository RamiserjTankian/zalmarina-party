const pixelConfig = window.LapsiquePixel || {};
const pixelQueue = Array.isArray(window.__lapsiquePixelQueue) ? window.__lapsiquePixelQueue : [];

function ensurePixel() {
    if (!pixelConfig.enabled || !pixelConfig.id) {
        return false;
    }

    if (typeof window.fbq !== 'function') {
        (function (f, b, e, v, n, t, s) {
            if (f.fbq) {
                return;
            }

            n = f.fbq = function () {
                n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments);
            };

            if (!f._fbq) {
                f._fbq = n;
            }

            n.push = n;
            n.loaded = true;
            n.version = '2.0';
            n.queue = [];
            t = b.createElement(e);
            t.async = true;
            t.src = v;
            s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s);
        })(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
    }

    if (!window.__lapsiquePixelInitialized) {
        window.fbq('init', pixelConfig.id);

        if (pixelConfig.trackPageView !== false) {
            window.fbq('track', 'PageView');
        }

        window.__lapsiquePixelInitialized = true;
    }

    return typeof window.fbq === 'function';
}

function trackMetaPixel(eventName, payload = {}) {
    if (!ensurePixel()) {
        return;
    }

    window.fbq('track', eventName, payload);
}

function trackMetaPixelCustom(eventName, payload = {}) {
    if (!ensurePixel()) {
        return;
    }

    window.fbq('trackCustom', eventName, payload);
}

window.trackMetaPixel = trackMetaPixel;
window.trackMetaPixelCustom = trackMetaPixelCustom;

ensurePixel();

while (pixelQueue.length > 0) {
    const queuedEvent = pixelQueue.shift();
    if (!queuedEvent?.eventName) {
        continue;
    }

    if (queuedEvent.method === 'trackCustom') {
        trackMetaPixelCustom(queuedEvent.eventName, queuedEvent.payload || {});
        continue;
    }

    trackMetaPixel(queuedEvent.eventName, queuedEvent.payload || {});
}

if (pixelConfig.autoTrack) {
    document.addEventListener('click', (event) => {
        const target = event.target?.closest?.('[data-meta-event]');
        if (!target) {
            return;
        }

        const eventName = target.getAttribute('data-meta-event');
        if (!eventName) {
            return;
        }

        let params = {};
        const rawParams = target.getAttribute('data-meta-params');
        if (rawParams) {
            try {
                params = JSON.parse(rawParams);
            } catch (error) {
                params = {};
            }
        }

        trackMetaPixel(eventName, params);
    });

    document.addEventListener('click', (event) => {
        const target = event.target?.closest?.('[data-meta-custom-event]');
        if (!target) {
            return;
        }

        const eventName = target.getAttribute('data-meta-custom-event');
        if (!eventName) {
            return;
        }

        let params = {};
        const rawParams = target.getAttribute('data-meta-params');
        if (rawParams) {
            try {
                params = JSON.parse(rawParams);
            } catch (error) {
                params = {};
            }
        }

        trackMetaPixelCustom(eventName, params);
    });
}
