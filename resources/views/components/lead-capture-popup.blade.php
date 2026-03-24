<div 
    x-data="leadCapturePopup()"
    x-ref="overlay"
    x-show="showPopup"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click.self="closePopup"
    class="fixed inset-0 z-50 flex items-center justify-center px-4 bg-black bg-opacity-75"
    style="display: none;"
>
    <div 
        x-ref="panel"
        x-show="showPopup"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="transform scale-90 opacity-0"
        x-transition:enter-end="transform scale-100 opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="transform scale-100 opacity-100"
        x-transition:leave-end="transform scale-90 opacity-0"
        class="relative w-full max-w-md p-8 bg-white rounded-lg shadow-2xl dark:bg-gray-800"
        @click.stop
    >
        {{-- Close Button --}}
        <button 
            @click="closePopup('close_button')"
            class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        {{-- Success Message --}}
        <div x-show="submitted" x-cloak class="text-center">
            <div class="mb-4 text-6xl">🎉</div>
            <h3 class="mb-2 text-2xl font-bold text-gray-900 dark:text-white" x-text="successMessage"></h3>
            <p class="text-gray-600 dark:text-gray-300">¡Nos vemos en la pista!</p>
            <button 
                @click="closePopup('success_close')"
                class="mt-6 px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg hover:from-purple-700 hover:to-indigo-700 transition"
            >
                Cerrar
            </button>
        </div>

        {{-- Form --}}
        <div x-show="!submitted" x-cloak>
            <div class="mb-6 text-center">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
                    🎧 ¡Únete a Lapsique!
                </h2>
                <p class="text-gray-600 dark:text-gray-300">
                    Recibe noticias exclusivas sobre eventos, DJs y música electrónica.
                </p>
            </div>

            <form x-ref="form" @submit.prevent="submitForm" class="space-y-4">
                {{-- Name --}}
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Nombre *
                    </label>
                    <input 
                        type="text"
                        x-model="formData.name"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                        placeholder="Tu nombre"
                    >
                </div>

                {{-- Email --}}
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Email *
                    </label>
                    <input 
                        type="email"
                        x-model="formData.email"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                        placeholder="tu@email.com"
                    >
                </div>

                {{-- Phone (Optional) --}}
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        WhatsApp (opcional)
                    </label>
                    <input 
                        type="tel"
                        x-model="formData.phone"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                        placeholder="+52 123 456 7890"
                    >
                </div>

                {{-- Instagram (Optional) --}}
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Instagram (opcional)
                    </label>
                    <input 
                        type="text"
                        x-model="formData.instagram_handle"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                        placeholder="@tuusuario"
                    >
                </div>

                {{-- Interests --}}
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                        Intereses
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="flex items-center">
                            <input type="checkbox" value="techno" x-model="formData.interests" class="mr-2">
                            <span class="text-sm dark:text-gray-300">Techno</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" value="house" x-model="formData.interests" class="mr-2">
                            <span class="text-sm dark:text-gray-300">House</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" value="minimal" x-model="formData.interests" class="mr-2">
                            <span class="text-sm dark:text-gray-300">Minimal</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" value="afterhours" x-model="formData.interests" class="mr-2">
                            <span class="text-sm dark:text-gray-300">After Hours</span>
                        </label>
                    </div>
                </div>

                {{-- Error Message --}}
                <div x-show="errorMessage" x-cloak class="p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg text-sm">
                    <span x-text="errorMessage"></span>
                </div>

                {{-- Submit Button --}}
                <button 
                    type="submit"
                    :disabled="loading"
                    class="w-full px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-semibold rounded-lg hover:from-purple-700 hover:to-indigo-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span x-show="!loading">¡Suscribirme! 🎉</span>
                    <span x-show="loading">Enviando...</span>
                </button>

                <p class="text-xs text-center text-gray-500 dark:text-gray-400">
                    Al suscribirte aceptas recibir emails sobre eventos y noticias de Lapsique.
                </p>
            </form>
        </div>
    </div>
</div>

<script>
function leadCapturePopup() {
    return {
        showPopup: false,
        submitted: false,
        loading: false,
        errorMessage: '',
        successMessage: '',
        openedAt: null,
        popupSubmitted: false,
        popupFormStarted: false,
        popupProgressMilestones: {},
        popupCompletedFields: {},
        popupScrollDepths: {},
        formData: {
            name: '',
            email: '',
            phone: '',
            instagram_handle: '',
            interests: []
        },

        init() {
            // Check if popup was already shown
            if (this.hasSeenPopup()) {
                return;
            }

            // Trigger popup based on user behavior
            this.setupTriggers();
            this.$nextTick(() => this.setupPopupAnalytics());
        },

        setupTriggers() {
            // Exit intent
            document.addEventListener('mouseleave', (e) => {
                if (e.clientY < 0 && !this.showPopup) {
                    this.openPopup('exit_intent');
                }
            });

            // Scroll trigger (50%)
            let scrollTriggered = false;
            window.addEventListener('scroll', () => {
                if (scrollTriggered) return;
                
                const scrollPercentage = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
                if (scrollPercentage > 50) {
                    scrollTriggered = true;
                    setTimeout(() => this.openPopup('page_scroll_50'), 1000);
                }
            });

            // Time trigger (30 seconds)
            setTimeout(() => {
                if (!this.showPopup && !this.hasSeenPopup()) {
                    this.openPopup('time_30s');
                }
            }, 30000);
        },

        setupPopupAnalytics() {
            const form = this.$refs.form;
            const panel = this.$refs.panel;

            if (form && form.dataset.analyticsBound !== '1') {
                form.dataset.analyticsBound = '1';

                ['input', 'change', 'focusout'].forEach((eventName) => {
                    form.addEventListener(eventName, (event) => this.handlePopupFieldEvent(event));
                });
            }

            if (panel && panel.dataset.analyticsScrollBound !== '1') {
                panel.dataset.analyticsScrollBound = '1';
                panel.addEventListener('scroll', () => this.handlePopupScroll(), { passive: true });
            }

            window.addEventListener('pagehide', () => {
                this.reportPopupClose('pagehide', true);
            });
        },

        hasSeenPopup() {
            const lastSeen = localStorage.getItem('lapsique_popup_seen');
            if (!lastSeen) return false;
            
            const daysSince = (Date.now() - parseInt(lastSeen)) / (1000 * 60 * 60 * 24);
            return daysSince < 7; // Don't show again for 7 days
        },

        resetPopupAnalytics() {
            this.openedAt = Date.now();
            this.popupSubmitted = false;
            this.popupFormStarted = false;
            this.popupProgressMilestones = {};
            this.popupCompletedFields = {};
            this.popupScrollDepths = {};
        },

        popupDurationSeconds() {
            if (!this.openedAt) {
                return 0;
            }

            return Math.max(1, Math.round((Date.now() - this.openedAt) / 1000));
        },

        trackPopupEvent(name, metadata = {}, useBeacon = false) {
            if (!window.LapsiqueTracker?.track) {
                return;
            }

            window.LapsiqueTracker.track(name, {
                category: 'lead',
                label: 'lead_popup',
                metadata,
                useBeacon,
            });
        },

        collectPopupProgress() {
            const items = [
                { name: 'name', completed: this.formData.name.trim() !== '' },
                { name: 'email', completed: this.formData.email.trim() !== '' },
                { name: 'phone', completed: this.formData.phone.trim() !== '' },
                { name: 'instagram_handle', completed: this.formData.instagram_handle.trim() !== '' },
                { name: 'interests', completed: Array.isArray(this.formData.interests) && this.formData.interests.length > 0 },
            ];

            const completedFields = items.filter((item) => item.completed).length;
            const totalFields = items.length;

            return {
                completedFields,
                totalFields,
                progressPercent: Math.round((completedFields / totalFields) * 100),
            };
        },

        handlePopupFieldEvent(event) {
            if (!this.showPopup) {
                return;
            }

            const target = event.target;
            if (!(target instanceof HTMLInputElement) || !target.name) {
                return;
            }

            const progress = this.collectPopupProgress();
            const fieldName = target.name === 'interests[]' ? 'interests' : target.name;
            const isCompleted = fieldName === 'interests'
                ? Array.isArray(this.formData.interests) && this.formData.interests.length > 0
                : String(target.value || '').trim() !== '';

            if (!this.popupFormStarted) {
                this.popupFormStarted = true;
                this.trackPopupEvent('lead_popup_form_started', {
                    total_fields: progress.totalFields,
                });
            }

            if (isCompleted && !this.popupCompletedFields[fieldName]) {
                this.popupCompletedFields[fieldName] = true;
                this.trackPopupEvent('lead_popup_field_completed', {
                    field_name: fieldName,
                    completed_fields: progress.completedFields,
                    total_fields: progress.totalFields,
                });
            }

            [25, 50, 75, 100].forEach((threshold) => {
                if (progress.progressPercent >= threshold && !this.popupProgressMilestones[threshold]) {
                    this.popupProgressMilestones[threshold] = true;
                    this.trackPopupEvent('lead_popup_form_progress', {
                        progress_percent: threshold,
                        completed_fields: progress.completedFields,
                        total_fields: progress.totalFields,
                    });
                }
            });
        },

        handlePopupScroll() {
            if (!this.showPopup || !this.$refs.panel) {
                return;
            }

            const panel = this.$refs.panel;
            const scrollable = panel.scrollHeight - panel.clientHeight;

            if (scrollable <= 0) {
                return;
            }

            const scrollPercent = Math.round((panel.scrollTop / scrollable) * 100);

            [25, 50, 75, 90].forEach((depth) => {
                if (scrollPercent >= depth && !this.popupScrollDepths[depth]) {
                    this.popupScrollDepths[depth] = true;
                    this.trackPopupEvent('lead_popup_scroll_depth', {
                        depth_percent: depth,
                    });
                }
            });
        },

        reportPopupClose(reason = 'dismissed', useBeacon = false) {
            if (!this.showPopup || this.popupSubmitted) {
                return;
            }

            const progress = this.collectPopupProgress();
            const metadata = {
                reason,
                duration_seconds: this.popupDurationSeconds(),
                completed_fields: progress.completedFields,
                total_fields: progress.totalFields,
                progress_percent: progress.progressPercent,
            };

            this.trackPopupEvent('lead_popup_closed', metadata, useBeacon);

            if (progress.completedFields > 0 || this.popupFormStarted) {
                this.trackPopupEvent('lead_popup_abandoned', metadata, useBeacon);
            }
        },

        openPopup(trigger = 'auto') {
            if (this.hasSeenPopup()) return;
            this.resetPopupAnalytics();
            this.showPopup = true;
            this.trackPopupEvent('lead_popup_opened', {
                trigger,
                page_type: document.body?.dataset?.pageType || 'site',
            });
            window.trackMetaPixelCustom('LeadPopupOpened', {
                page_type: document.body?.dataset?.pageType || 'site',
            });
        },

        closePopup(reason = 'dismissed') {
            this.reportPopupClose(reason);
            this.showPopup = false;
            localStorage.setItem('lapsique_popup_seen', Date.now().toString());
        },

        async submitForm() {
            this.loading = true;
            this.errorMessage = '';

            try {
                const progress = this.collectPopupProgress();
                const trackingContext = window.LapsiqueTracker?.getContext?.() || {};
                this.trackPopupEvent('lead_popup_submitted', {
                    duration_seconds: this.popupDurationSeconds(),
                    completed_fields: progress.completedFields,
                    total_fields: progress.totalFields,
                    progress_percent: progress.progressPercent,
                });
                const response = await fetch('{{ route('leads.capture') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        ...this.formData,
                        current_page: window.location.href,
                        referrer: document.referrer,
                        landing_page: trackingContext.landing_page,
                        landing_url: trackingContext.landing_url,
                        page_type: trackingContext.page_type,
                        page_name: trackingContext.page_name,
                        analytics_visitor_id: trackingContext.visitor_id,
                        analytics_session_id: trackingContext.session_id,
                        utm_source: trackingContext.utm_source,
                        utm_medium: trackingContext.utm_medium,
                        utm_campaign: trackingContext.utm_campaign,
                        utm_term: trackingContext.utm_term,
                        utm_content: trackingContext.utm_content,
                        fbp: trackingContext.fbp,
                        fbc: trackingContext.fbc,
                    })
                });

                const data = await response.json();

                if (data.success) {
                    this.popupSubmitted = true;
                    this.submitted = true;
                    this.successMessage = data.message;
                    localStorage.setItem('lapsique_popup_seen', Date.now().toString());
                    window.LapsiqueTracker.track('lead_captured', {
                        category: 'lead',
                        label: 'popup_capture',
                        metadata: {
                            new_customer: Boolean(data.new_customer),
                            duration_seconds: this.popupDurationSeconds(),
                        },
                    });
                    window.trackMetaPixel('Lead', {
                        content_name: 'Popup Lead',
                        content_category: 'newsletter',
                    });
                    
                    // Reset form
                    this.formData = {
                        name: '',
                        email: '',
                        phone: '',
                        instagram_handle: '',
                        interests: []
                    };
                } else {
                    this.errorMessage = data.message || 'Ocurrió un error. Por favor intenta de nuevo.';
                }
            } catch (error) {
                console.error('Error submitting form:', error);
                this.errorMessage = 'Ocurrió un error. Por favor intenta de nuevo.';
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>
