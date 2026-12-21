@extends('layouts.admin')

@section('title', 'Slides Hero (max 5 actives)')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <p class="text-sm text-[#475569]">
                Glissez-déposez les lignes (ou utilisez les flèches clavier) pour ordonner les séquences du Hero.
            </p>
            <div class="mt-2 inline-flex items-center gap-2 px-3 py-1 text-xs font-semibold border {{ $activeCount >= 5 ? 'border-amber-300 bg-amber-50 text-amber-900' : 'border-[#e3e8f0] bg-white text-[#134e6f]' }}">
                <span>{{ $activeCount }} / 5 actives</span>
                @if ($activeCount >= 5)
                    <span>— Limite atteinte</span>
                @endif
            </div>
        </div>

        <a
            href="{{ route('admin.hero-slides.create') }}"
            class="inline-flex items-center px-4 py-2.5 text-sm font-medium bg-[#134e6f] text-white hover:bg-[#0e3b54] transition-colors"
        >
            + Nouvelle slide
        </a>
    </div>

    <div
        id="hero-slides-list"
        data-reorder-url="{{ route('admin.hero-slides.reorder') }}"
        class="bg-white border border-[#e3e8f0] divide-y divide-[#e3e8f0]"
    >
        @forelse ($slides as $slide)
            <div
                data-slide-id="{{ $slide->id }}"
                draggable="true"
                class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-[#f8fafc] transition-colors"
            >
                <div class="flex items-start gap-4 min-w-0">
                    <div class="flex flex-col items-center gap-1 pt-1 shrink-0">
                        <span
                            class="cursor-grab text-[#475569] select-none px-1.5 py-0.5 border border-[#e3e8f0] text-xs"
                            title="Glisser pour réordonner"
                            aria-hidden="true"
                        >::</span>
                        <div class="flex items-center gap-1">
                            <button
                                type="button"
                                data-move="up"
                                class="w-6 h-6 text-xs border border-[#e3e8f0] bg-white text-[#134e6f] hover:bg-[#134e6f] hover:text-white"
                                aria-label="Monter la slide {{ $slide->plainTitle() }}"
                            >↑</button>
                            <button
                                type="button"
                                data-move="down"
                                class="w-6 h-6 text-xs border border-[#e3e8f0] bg-white text-[#134e6f] hover:bg-[#134e6f] hover:text-white"
                                aria-label="Descendre la slide {{ $slide->plainTitle() }}"
                            >↓</button>
                        </div>
                    </div>

                    @if ($slide->image_desktop)
                        <img
                            src="{{ asset('storage/' . $slide->image_desktop) }}"
                            alt="{{ $slide->image_alt }}"
                            class="w-28 h-16 object-cover border border-[#e3e8f0] shrink-0"
                            style="object-position: {{ $slide->focal_x }}% {{ $slide->focal_y }}%;"
                        >
                    @endif

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-mono text-[#475569]" data-pos-badge>#{{ $slide->position }}</span>
                            @if ($slide->kicker)
                                <span class="text-[11px] uppercase tracking-[0.12em] text-[#2e7d32] font-medium">
                                    {{ $slide->kicker }}
                                </span>
                            @endif
                            @if ($slide->forge_title)
                                <span class="text-[10px] uppercase tracking-[0.1em] px-1.5 py-0.5 bg-[#0f4c75]/10 text-[#0f4c75] font-medium">
                                    Révélation
                                </span>
                            @endif
                            @if ($slide->is_active)
                                <span class="text-[10px] uppercase tracking-[0.1em] px-1.5 py-0.5 bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    Active
                                </span>
                            @else
                                <span class="text-[10px] uppercase tracking-[0.1em] px-1.5 py-0.5 bg-slate-100 text-slate-600">
                                    Inactive
                                </span>
                            @endif
                        </div>

                        <p class="mt-1 font-[Montserrat] font-semibold text-base text-[#111827] truncate">
                            {{ $slide->plainTitle() }}
                        </p>
                        @if ($slide->description)
                            <p class="mt-0.5 text-xs text-[#475569] line-clamp-1">
                                {{ $slide->description }}
                            </p>
                        @endif
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <form action="{{ route('admin.hero-slides.toggle', $slide) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button
                            type="submit"
                            @disabled(! $slide->is_active && $activeCount >= 5)
                            class="px-3 py-1.5 text-xs font-medium border border-[#e3e8f0] transition-colors {{ ! $slide->is_active && $activeCount >= 5 ? 'opacity-40 cursor-not-allowed bg-slate-100 text-slate-500' : 'bg-white text-[#134e6f] hover:bg-[#134e6f] hover:text-white' }}"
                        >
                            {{ $slide->is_active ? 'Désactiver' : 'Activer' }}
                        </button>
                    </form>

                    <a
                        href="{{ route('admin.hero-slides.edit', $slide) }}"
                        class="px-3 py-1.5 text-xs font-medium border border-[#e3e8f0] bg-white text-[#111827] hover:border-[#134e6f]"
                    >
                        Modifier
                    </a>

                    <form
                        action="{{ route('admin.hero-slides.destroy', $slide) }}"
                        method="POST"
                        onsubmit="return confirm('Supprimer cette slide et toutes ses variantes d\'image ?');"
                    >
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="px-3 py-1.5 text-xs font-medium border border-red-200 text-red-700 hover:bg-red-50"
                        >
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-sm text-[#475569]">
                Aucune slide Hero enregistrée pour le moment.
            </div>
        @endforelse
    </div>
    <p class="mt-3 text-sm text-[#475569]" data-order-status role="status" aria-live="polite"></p>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const list = document.getElementById('hero-slides-list');
            if (!list) return;

            const reorderUrl = list.dataset.reorderUrl;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const orderStatus = document.querySelector('[data-order-status]');
            let dragged = null;
            let pendingOrder = Promise.resolve();
            let latestOrderVersion = 0;

            const persistOrder = () => {
                const items = Array.from(list.querySelectorAll('[data-slide-id]'));
                const ids = items.map((el, idx) => {
                    const badge = el.querySelector('[data-pos-badge]');
                    if (badge) badge.textContent = '#' + (idx + 1);
                    return Number(el.dataset.slideId);
                });

                const orderVersion = ++latestOrderVersion;
                if (orderStatus) orderStatus.textContent = 'Enregistrement de l’ordre…';

                pendingOrder = pendingOrder.then(async () => {
                    const response = await fetch(reorderUrl, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({ ids }),
                    });

                    if (!response.ok) {
                        throw new Error('Order could not be saved.');
                    }

                    if (orderStatus && orderVersion === latestOrderVersion) {
                        orderStatus.textContent = 'Ordre enregistré.';
                    }
                }).catch(() => {
                    if (orderStatus && orderVersion === latestOrderVersion) {
                        orderStatus.textContent = 'Impossible d’enregistrer l’ordre. Rechargez la page pour retrouver l’ordre sauvegardé.';
                    }
                });
            };

            list.addEventListener('dragstart', (e) => {
                const item = e.target.closest('[data-slide-id]');
                if (!item) return;
                dragged = item;
                item.classList.add('opacity-50');
            });

            list.addEventListener('dragend', () => {
                if (dragged) dragged.classList.remove('opacity-50');
                dragged = null;
            });

            list.addEventListener('dragover', (e) => {
                e.preventDefault();
                const target = e.target.closest('[data-slide-id]');
                if (!target || !dragged || target === dragged) return;
                const rect = target.getBoundingClientRect();
                const after = (e.clientY - rect.top) > rect.height / 2;
                list.insertBefore(dragged, after ? target.nextSibling : target);
            });

            list.addEventListener('drop', (e) => {
                e.preventDefault();
                persistOrder();
            });

            list.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-move]');
                if (!btn) return;
                const item = btn.closest('[data-slide-id]');
                if (!item) return;

                if (btn.dataset.move === 'up' && item.previousElementSibling) {
                    list.insertBefore(item, item.previousElementSibling);
                    persistOrder();
                } else if (btn.dataset.move === 'down' && item.nextElementSibling) {
                    list.insertBefore(item.nextElementSibling, item);
                    persistOrder();
                }
            });
        });
    </script>
@endsection
