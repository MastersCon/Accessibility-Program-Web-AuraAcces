<!-- 
    AuraAccess v2.0 - Premium Accessibility Suite
    Developed by ArcadigHub
-->
<div 
    x-data="accessibilitySystem" 
    @mousemove.window="trackGuide($event)"
    class="font-sans"
>
    <!-- Reading Guide Line -->
    <div 
        x-show="settings.readingGuide" 
        x-cloak 
        class="acc-reading-line"
        :style="'top: ' + guideY + 'px'"
    ></div>

    <div class="fixed bottom-6 right-6 z-[9999]">
        <!-- Floating Button -->
        <button 
            @click="open = !open" 
            x-data="{ open: false }"
            class="w-14 h-14 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full shadow-2xl flex items-center justify-center transition-all hover:scale-110 active:scale-95 group relative"
            aria-label="Menú de Accesibilidad AuraAccess"
            :aria-expanded="open"
        >
            <span class="material-icons-round text-3xl group-hover:rotate-12 transition-transform" x-show="!open">accessibility_new</span>
            <span class="material-icons-round text-3xl" x-show="open" x-cloak>close</span>
            <span class="absolute inset-0 rounded-full bg-indigo-500 animate-ping opacity-20 group-hover:hidden"></span>
        </button>

        <!-- Main Panel -->
        <div 
            x-show="open" 
            x-cloak
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-10 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            @click.away="open = false"
            class="absolute bottom-20 right-0 w-[380px] max-h-[80vh] bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl rounded-[2.5rem] shadow-2xl border border-slate-100 dark:border-slate-800 flex flex-col"
        >
            <div class="p-8 overflow-y-auto custom-scrollbar">
                <!-- Header -->
                <div class="flex items-center justify-between mb-8">
                    <div class="flex flex-col">
                        <h3 class="text-2xl font-black tracking-tight text-slate-800 dark:text-white">AuraAccess <span class="text-indigo-600">2.0</span></h3>
                        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-indigo-500/80">Premium Suite by ArcadigHub</span>
                    </div>
                    <button @click="resetSettings()" class="text-[10px] font-bold uppercase tracking-widest text-slate-400 hover:text-red-500 transition-colors bg-slate-50 dark:bg-slate-800 px-3 py-1.5 rounded-full">Reset</button>
                </div>

                <div class="space-y-10">
                    <!-- SECTION: VISTA -->
                    <section class="space-y-4">
                        <h4 class="text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 border-b border-slate-100 dark:border-slate-800 pb-2">Ajustes de Vista</h4>
                        <div class="grid grid-cols-2 gap-3">
                            <button @click="updateSetting('highContrast', !settings.highContrast)" :class="settings.highContrast ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-600'" class="p-4 rounded-2xl flex flex-col items-center gap-2 transition-all">
                                <span class="material-icons-round">contrast</span>
                                <span class="text-[10px] font-bold uppercase">Alto Contraste</span>
                            </button>
                            <button @click="updateSetting('grayscale', !settings.grayscale)" :class="settings.grayscale ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-600'" class="p-4 rounded-2xl flex flex-col items-center gap-2 transition-all">
                                <span class="material-icons-round">filter_b_and_w</span>
                                <span class="text-[10px] font-bold uppercase">Escala de Gris</span>
                            </button>
                            <button @click="updateSetting('invert', !settings.invert)" :class="settings.invert ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-600'" class="p-4 rounded-2xl flex flex-col items-center gap-2 transition-all">
                                <span class="material-icons-round">invert_colors</span>
                                <span class="text-[10px] font-bold uppercase">Invertir</span>
                            </button>
                            <button @click="updateSetting('bigCursor', !settings.bigCursor)" :class="settings.bigCursor ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-600'" class="p-4 rounded-2xl flex flex-col items-center gap-2 transition-all">
                                <span class="material-icons-round">ads_click</span>
                                <span class="text-[10px] font-bold uppercase">Cursor Grande</span>
                            </button>
                        </div>
                    </section>

                    <!-- SECTION: TEXTO & TIPOGRAFÍA -->
                    <section class="space-y-6">
                        <h4 class="text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 border-b border-slate-100 dark:border-slate-800 pb-2">Texto y Tipografía</h4>
                        
                        <!-- Font Size Slider -->
                        <div class="space-y-3">
                            <div class="flex justify-between text-[10px] font-bold uppercase text-slate-500">
                                <span>Tamaño de Texto</span>
                                <span x-text="Math.round(settings.fontScale * 100) + '%'"></span>
                            </div>
                            <input type="range" min="0.8" max="1.5" step="0.1" x-model="settings.fontScale" @input="updateSetting('fontScale', settings.fontScale)" class="w-full h-1.5 bg-slate-100 rounded-lg appearance-none accent-indigo-600">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <button @click="updateSetting('dyslexiaFont', !settings.dyslexiaFont)" :class="settings.dyslexiaFont ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-600'" class="p-4 rounded-2xl flex flex-col items-center gap-2 transition-all">
                                <span class="material-icons-round">font_download</span>
                                <span class="text-[10px] font-bold uppercase">Fuente Dislexia</span>
                            </button>
                            <button @click="updateSetting('underlineLinks', !settings.underlineLinks)" :class="settings.underlineLinks ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-600'" class="p-4 rounded-2xl flex flex-col items-center gap-2 transition-all">
                                <span class="material-icons-round">link</span>
                                <span class="text-[10px] font-bold uppercase">Enlaces</span>
                            </button>
                        </div>
                    </section>

                    <!-- SECTION: HERRAMIENTAS -->
                    <section class="space-y-4">
                        <h4 class="text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 border-b border-slate-100 dark:border-slate-800 pb-2">Herramientas de Enfoque</h4>
                        <div class="grid grid-cols-2 gap-3">
                            <button @click="updateSetting('readingGuide', !settings.readingGuide)" :class="settings.readingGuide ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-600'" class="p-4 rounded-2xl flex flex-col items-center gap-2 transition-all">
                                <span class="material-icons-round">horizontal_rule</span>
                                <span class="text-[10px] font-bold uppercase">Guía de Lectura</span>
                            </button>
                            <button @click="updateSetting('stopAnimations', !settings.stopAnimations)" :class="settings.stopAnimations ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-600'" class="p-4 rounded-2xl flex flex-col items-center gap-2 transition-all">
                                <span class="material-icons-round">motion_photos_off</span>
                                <span class="text-[10px] font-bold uppercase">Parar Animación</span>
                            </button>
                            <button @click="updateSetting('highlightHeadings', !settings.highlightHeadings)" :class="settings.highlightHeadings ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-600'" class="p-4 rounded-2xl flex flex-col items-center gap-2 transition-all">
                                <span class="material-icons-round">format_list_bulleted</span>
                                <span class="text-[10px] font-bold uppercase">Resaltar Títulos</span>
                            </button>
                            <!-- Spell / Voice Toggle -->
                            <button @click="updateSetting('spellEnabled', !settings.spellEnabled)" :class="settings.spellEnabled ? 'bg-indigo-600 text-white' : 'bg-slate-50 text-slate-600'" class="p-4 rounded-2xl flex flex-col items-center gap-2 transition-all">
                                <span class="material-icons-round">record_voice_over</span>
                                <span class="text-[10px] font-bold uppercase">Asistente Voz</span>
                            </button>
                        </div>
                    </section>
                </div>

                <!-- Footer / Feedback -->
                <div class="mt-12 pt-6 border-t border-slate-100 dark:border-slate-800">
                    <div class="bg-indigo-50 dark:bg-indigo-900/40 p-4 rounded-3xl flex gap-4 items-center">
                        <div class="material-icons-round text-indigo-600 dark:text-indigo-400">info</div>
                        <p class="text-[10px] font-medium text-slate-500 dark:text-slate-400 leading-tight">
                            El Asistente de Voz lee botones y enlaces al hacer clic. Ideal para usuarios con baja visión.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
