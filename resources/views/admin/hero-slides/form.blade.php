@extends('layouts.admin')

@section('title', $slide->exists ? 'Modifier une slide Hero' : 'Nouvelle slide Hero')

@section('content')
    @php
        $action = $slide->exists ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store');
        $desktopSrc = $slide->image_desktop ? asset('storage/' . $slide->image_desktop) : '';
        $mobileSrc = $slide->image_mobile ? asset('storage/' . $slide->image_mobile) : '';
        $limitReached = ! $slide->is_active && ($activeCount ?? 0) >= 5;
    @endphp

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-8 items-start">
        <form
            action="{{ $action }}"
            method="POST"
            enctype="multipart/form-data"
            class="xl:col-span-7 bg-white border border-[#e3e8f0] p-6 sm:p-8 space-y-6"
        >
            @csrf
            @if ($slide->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="kicker" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#475569] mb-2">
                        Kicker (majuscules)
                    </label>
                    <input
                        id="kicker"
                        name="kicker"
                        type="text"
                        maxlength="120"
                        value="{{ old('kicker', $slide->kicker) }}"
                        class="w-full border border-[#e3e8f0] px-3.5 py-2.5 text-sm focus:border-[#134e6f] focus:outline-none"
                        placeholder="EX : GOMA • ATELIER MÉCANIQUE"
                    >
                </div>

                <div>
                    <label for="position" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#475569] mb-2">
                        Position d'affichage
                    </label>
                    <input
                        id="position"
                        name="position"
                        type="number"
                        min="0"
                        max="999"
                        value="{{ old('position', $slide->position) }}"
                        class="w-full border border-[#e3e8f0] px-3.5 py-2.5 text-sm focus:border-[#134e6f] focus:outline-none"
                    >
                </div>
            </div>

            <div>
                <label for="title" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#475569] mb-2">
                    Titre principal * <span class="font-normal normal-case text-[#64748b]">(utilisez <code>&#123;&#123;mot&#125;&#125;</code> pour mettre en valeur en italique)</span>
                </label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    required
                    maxlength="200"
                    value="{{ old('title', $slide->title) }}"
                    class="w-full border border-[#e3e8f0] px-3.5 py-2.5 text-sm focus:border-[#134e6f] focus:outline-none"
                    placeholder="La maîtrise du geste {{technique}}"
                >
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#475569] mb-2">
                    Description (220 caractères max)
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    maxlength="220"
                    class="w-full border border-[#e3e8f0] px-3.5 py-2.5 text-sm focus:border-[#134e6f] focus:outline-none"
                >{{ old('description', $slide->description) }}</textarea>
                <p class="mt-1 text-xs text-[#64748b]"><span id="desc-counter">0</span> / 220 caractères</p>
            </div>

            {{-- Upload Desktop + Point Focal --}}
            <div class="border border-[#e3e8f0] p-4 space-y-4 bg-[#f8fafc]">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-[0.1em] text-[#134e6f]">
                        Image Desktop (16:9, min 1920×1080, WebP auto) {{ $slide->exists ? '' : '*' }}
                    </span>
                    <span class="text-[11px] text-[#64748b]">JPG / PNG / WebP • 6 Mo max</span>
                </div>

                <div
                    id="drop-desktop"
                    class="border-2 border-dashed border-[#cbd5e1] bg-white p-4 text-center cursor-pointer hover:border-[#134e6f] transition-colors"
                >
                    <input
                        id="image_desktop"
                        name="image_desktop"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="sr-only"
                        {{ $slide->exists ? '' : 'required' }}
                    >
                    <label for="image_desktop" class="cursor-pointer text-xs text-[#475569] block">
                        Glissez-déposez l'image desktop ici ou <span class="text-[#134e6f] font-semibold underline">parcourir</span>
                    </label>
                </div>

                <div>
                    <p class="text-xs font-medium text-[#475569] mb-2">
                        Sélecteur de point focal (cliquez sur l'image pour cibler le sujet) :
                        <strong class="text-[#134e6f]"><span id="focal-readout">{{ old('focal_x', $slide->focal_x) }}% / {{ old('focal_y', $slide->focal_y) }}%</span></strong>
                    </p>
                    <div
                        id="focal-picker"
                        class="relative aspect-[16/9] w-full overflow-hidden border border-[#e3e8f0] bg-[#0f4c75] cursor-crosshair select-none"
                    >
                        <img
                            id="focal-preview-img"
                            src="{{ $desktopSrc }}"
                            alt=""
                            class="w-full h-full object-cover {{ $desktopSrc ? '' : 'hidden' }}"
                        >
                        <div
                            id="focal-reticle"
                            class="absolute w-5 h-5 -ml-2.5 -mt-2.5 rounded-full border-2 border-white shadow ring-2 ring-[#0f4c75] pointer-events-none"
                            style="left: {{ old('focal_x', $slide->focal_x) }}%; top: {{ old('focal_y', $slide->focal_y) }}%;"
                        ></div>
                    </div>
                    <input type="hidden" id="focal_x" name="focal_x" value="{{ old('focal_x', $slide->focal_x) }}">
                    <input type="hidden" id="focal_y" name="focal_y" value="{{ old('focal_y', $slide->focal_y) }}">
                </div>
            </div>

            {{-- Upload Mobile optionnel --}}
            <div class="border border-[#e3e8f0] p-4 space-y-3 bg-[#f8fafc]">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-[0.1em] text-[#134e6f]">
                        Image Mobile optionnelle (4:5, min 1080×1350, WebP auto)
                    </span>
                    <span class="text-[11px] text-[#64748b]">Optionnelle</span>
                </div>

                <div
                    id="drop-mobile"
                    class="border-2 border-dashed border-[#cbd5e1] bg-white p-4 text-center cursor-pointer hover:border-[#134e6f] transition-colors"
                >
                    <input
                        id="image_mobile"
                        name="image_mobile"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="sr-only"
                    >
                    <label for="image_mobile" class="cursor-pointer text-xs text-[#475569] block">
                        Glissez-déposez l'image mobile (4:5) ou <span class="text-[#134e6f] font-semibold underline">parcourir</span>
                    </label>
                </div>

                @if ($slide->image_mobile)
                    <label class="inline-flex items-center gap-2 text-xs text-red-700">
                        <input type="checkbox" name="remove_image_mobile" value="1">
                        Supprimer l'image mobile actuelle
                    </label>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="image_alt" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#475569] mb-2">
                        Texte alternatif (alt) *
                    </label>
                    <input
                        id="image_alt"
                        name="image_alt"
                        type="text"
                        required
                        maxlength="200"
                        value="{{ old('image_alt', $slide->image_alt) }}"
                        class="w-full border border-[#e3e8f0] px-3.5 py-2.5 text-sm focus:border-[#134e6f] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="overlay_opacity" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#475569] mb-2">
                        Opacité du voile de lisibilité : <span id="overlay-val">{{ old('overlay_opacity', $slide->overlay_opacity) }}</span>%
                    </label>
                    <input
                        id="overlay_opacity"
                        name="overlay_opacity"
                        type="range"
                        min="0"
                        max="80"
                        value="{{ old('overlay_opacity', $slide->overlay_opacity) }}"
                        class="w-full accent-[#134e6f]"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="cta1_label" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#475569] mb-2">
                        Bouton 1 — Libellé
                    </label>
                    <input
                        id="cta1_label"
                        name="cta1_label"
                        type="text"
                        maxlength="80"
                        value="{{ old('cta1_label', $slide->cta1_label) }}"
                        class="w-full border border-[#e3e8f0] px-3.5 py-2.5 text-sm focus:border-[#134e6f] focus:outline-none"
                    >
                </div>
                <div>
                    <label for="cta1_url" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#475569] mb-2">
                        Bouton 1 — URL (/... ou https://...)
                    </label>
                    <input
                        id="cta1_url"
                        name="cta1_url"
                        type="text"
                        maxlength="255"
                        value="{{ old('cta1_url', $slide->cta1_url) }}"
                        class="w-full border border-[#e3e8f0] px-3.5 py-2.5 text-sm focus:border-[#134e6f] focus:outline-none"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="cta2_label" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#475569] mb-2">
                        Bouton 2 — Libellé (optionnel)
                    </label>
                    <input
                        id="cta2_label"
                        name="cta2_label"
                        type="text"
                        maxlength="80"
                        value="{{ old('cta2_label', $slide->cta2_label) }}"
                        class="w-full border border-[#e3e8f0] px-3.5 py-2.5 text-sm focus:border-[#134e6f] focus:outline-none"
                    >
                </div>
                <div>
                    <label for="cta2_url" class="block text-xs font-semibold uppercase tracking-[0.1em] text-[#475569] mb-2">
                        Bouton 2 — URL (optionnel)
                    </label>
                    <input
                        id="cta2_url"
                        name="cta2_url"
                        type="text"
                        maxlength="255"
                        value="{{ old('cta2_url', $slide->cta2_url) }}"
                        class="w-full border border-[#e3e8f0] px-3.5 py-2.5 text-sm focus:border-[#134e6f] focus:outline-none"
                    >
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-6 pt-2">
                <label class="inline-flex items-center gap-2 text-sm text-[#111827]">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(old('is_active', $slide->is_active))
                        @disabled($limitReached)
                        class="w-4 h-4 accent-[#134e6f]"
                    >
                    Slide active {{ $limitReached ? '(limite 5/5 atteinte)' : '' }}
                </label>

                <label class="inline-flex items-center gap-2 text-sm text-[#111827]">
                    <input
                        type="checkbox"
                        name="forge_title"
                        value="1"
                        @checked(old('forge_title', $slide->forge_title))
                        class="w-4 h-4 accent-[#134e6f]"
                    >
                    Révélation du titre (apparition progressive des lettres)
                </label>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-[#e3e8f0]">
                <button
                    type="submit"
                    class="px-5 py-2.5 text-sm font-medium bg-[#134e6f] text-white hover:bg-[#0e3b54] transition-colors"
                >
                    {{ $slide->exists ? 'Enregistrer les modifications' : 'Créer la slide' }}
                </button>
                <a href="{{ route('admin.hero-slides.index') }}" class="text-sm text-[#475569] hover:text-[#111827]">
                    Annuler
                </a>
            </div>
        </form>

        {{-- Aperçu en direct Desktop & Mobile --}}
        <aside class="xl:col-span-5 space-y-6 xl:sticky xl:top-8">
            <div class="bg-white border border-[#e3e8f0] p-4 space-y-3">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#134e6f]">
                    Aperçu Desktop (16:9)
                </p>
                <div class="relative aspect-[16/9] overflow-hidden bg-[#0f4c75] text-white flex items-center justify-center p-6 text-center">
                    <img
                        id="preview-desktop-img"
                        src="{{ $desktopSrc }}"
                        alt=""
                        class="absolute inset-0 w-full h-full object-cover {{ $desktopSrc ? '' : 'hidden' }}"
                        style="object-position: {{ old('focal_x', $slide->focal_x) }}% {{ old('focal_y', $slide->focal_y) }}%;"
                    >
                    <div
                        id="preview-desktop-overlay"
                        class="absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(15,76,117,{{ old('overlay_opacity', $slide->overlay_opacity) / 100 }}) 0%, rgba(20,64,90,{{ min(0.92, (old('overlay_opacity', $slide->overlay_opacity) + 18) / 100) }}) 100%);"
                    ></div>
                    <div class="relative z-10 max-w-md space-y-2">
                        <p id="preview-kicker" class="text-[10px] uppercase tracking-[0.16em] text-[#8fd0f0]"></p>
                        <p id="preview-title" class="font-[Montserrat] font-extrabold text-xl leading-tight"></p>
                        <p id="preview-desc" class="text-xs text-white/85"></p>
                        <div class="pt-2 flex flex-wrap justify-center gap-2">
                            <span id="preview-cta1" class="hidden px-3 py-1 rounded-full bg-white text-[#0f4c75] text-[11px] font-semibold"></span>
                            <span id="preview-cta2" class="hidden px-3 py-1 rounded-full border border-white/60 text-white text-[11px]"></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-[#e3e8f0] p-4 space-y-3">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#134e6f]">
                    Aperçu Mobile (4:5)
                </p>
                <div class="relative mx-auto w-56 aspect-[4/5] overflow-hidden bg-[#0f4c75] text-white flex items-center justify-center p-4 text-center">
                    <img
                        id="preview-mobile-img"
                        src="{{ $mobileSrc ?: $desktopSrc }}"
                        alt=""
                        class="absolute inset-0 w-full h-full object-cover {{ ($mobileSrc || $desktopSrc) ? '' : 'hidden' }}"
                        style="object-position: {{ old('focal_x', $slide->focal_x) }}% {{ old('focal_y', $slide->focal_y) }}%;"
                    >
                    <div
                        id="preview-mobile-overlay"
                        class="absolute inset-0"
                        style="background: linear-gradient(180deg, rgba(15,76,117,{{ old('overlay_opacity', $slide->overlay_opacity) / 100 }}) 0%, rgba(20,64,90,{{ min(0.92, (old('overlay_opacity', $slide->overlay_opacity) + 18) / 100) }}) 100%);"
                    ></div>
                    <div class="relative z-10 space-y-1.5">
                        <p id="preview-m-kicker" class="text-[9px] uppercase tracking-[0.14em] text-[#8fd0f0]"></p>
                        <p id="preview-m-title" class="font-[Montserrat] font-extrabold text-sm leading-tight"></p>
                        <p id="preview-m-desc" class="text-[11px] text-white/85 line-clamp-3"></p>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const kickerEl = document.getElementById('kicker');
            const titleEl = document.getElementById('title');
            const descEl = document.getElementById('description');
            const descCounter = document.getElementById('desc-counter');
            const overlayEl = document.getElementById('overlay_opacity');
            const overlayVal = document.getElementById('overlay-val');
            const focalXEl = document.getElementById('focal_x');
            const focalYEl = document.getElementById('focal_y');
            const focalPicker = document.getElementById('focal-picker');
            const focalReticle = document.getElementById('focal-reticle');
            const focalReadout = document.getElementById('focal-readout');
            const focalImg = document.getElementById('focal-preview-img');
            const prevDesktopImg = document.getElementById('preview-desktop-img');
            const prevMobileImg = document.getElementById('preview-mobile-img');
            const prevDesktopOv = document.getElementById('preview-desktop-overlay');
            const prevMobileOv = document.getElementById('preview-mobile-overlay');
            const cta1Label = document.getElementById('cta1_label');
            const cta2Label = document.getElementById('cta2_label');

            const formatTitleSafe = (raw) => {
                const escaped = raw
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;');
                return escaped.replace(/\{\{(.+?)\}\}/g, '<em class="italic text-[#8fd0f0]">$1</em>');
            };

            const syncPreview = () => {
                if (descCounter && descEl) descCounter.textContent = descEl.value.length;
                const kicker = (kickerEl?.value || '').toUpperCase();
                const titleHtml = formatTitleSafe(titleEl?.value || '');
                const desc = descEl?.value || '';

                document.getElementById('preview-kicker').textContent = kicker;
                document.getElementById('preview-m-kicker').textContent = kicker;
                document.getElementById('preview-title').innerHTML = titleHtml;
                document.getElementById('preview-m-title').innerHTML = titleHtml;
                document.getElementById('preview-desc').textContent = desc;
                document.getElementById('preview-m-desc').textContent = desc;

                const c1 = document.getElementById('preview-cta1');
                const c2 = document.getElementById('preview-cta2');
                c1.textContent = cta1Label?.value || '';
                c1.classList.toggle('hidden', !cta1Label?.value);
                c2.textContent = cta2Label?.value || '';
                c2.classList.toggle('hidden', !cta2Label?.value);

                const op = Number(overlayEl?.value || 45);
                if (overlayVal) overlayVal.textContent = op;
                const bg = `linear-gradient(180deg, rgba(15,76,117,${op / 100}) 0%, rgba(20,64,90,${Math.min(0.92, (op + 18) / 100)}) 100%)`;
                prevDesktopOv.style.background = bg;
                prevMobileOv.style.background = bg;
            };

            [kickerEl, titleEl, descEl, overlayEl, cta1Label, cta2Label].forEach((el) => {
                el?.addEventListener('input', syncPreview);
            });
            syncPreview();

            focalPicker?.addEventListener('click', (e) => {
                const rect = focalPicker.getBoundingClientRect();
                const x = Math.min(100, Math.max(0, Math.round(((e.clientX - rect.left) / rect.width) * 100)));
                const y = Math.min(100, Math.max(0, Math.round(((e.clientY - rect.top) / rect.height) * 100)));
                focalXEl.value = x;
                focalYEl.value = y;
                focalReticle.style.left = x + '%';
                focalReticle.style.top = y + '%';
                focalReadout.textContent = `${x}% / ${y}%`;
                prevDesktopImg.style.objectPosition = `${x}% ${y}%`;
                prevMobileImg.style.objectPosition = `${x}% ${y}%`;
            });

            const wireDropzone = (dropId, inputId, onFile) => {
                const zone = document.getElementById(dropId);
                const input = document.getElementById(inputId);
                if (!zone || !input) return;

                zone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    zone.classList.add('border-[#134e6f]');
                });
                zone.addEventListener('dragleave', () => zone.classList.remove('border-[#134e6f]'));
                zone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    zone.classList.remove('border-[#134e6f]');
                    if (e.dataTransfer?.files?.length) {
                        input.files = e.dataTransfer.files;
                        onFile(e.dataTransfer.files[0]);
                    }
                });
                input.addEventListener('change', () => {
                    if (input.files?.length) onFile(input.files[0]);
                });
            };

            wireDropzone('drop-desktop', 'image_desktop', (file) => {
                const url = URL.createObjectURL(file);
                [focalImg, prevDesktopImg].forEach((img) => {
                    img.src = url;
                    img.classList.remove('hidden');
                });
                if (!prevMobileImg.dataset.hasMobile) {
                    prevMobileImg.src = url;
                    prevMobileImg.classList.remove('hidden');
                }
            });

            wireDropzone('drop-mobile', 'image_mobile', (file) => {
                const url = URL.createObjectURL(file);
                prevMobileImg.dataset.hasMobile = '1';
                prevMobileImg.src = url;
                prevMobileImg.classList.remove('hidden');
            });
        });
    </script>
@endsection
