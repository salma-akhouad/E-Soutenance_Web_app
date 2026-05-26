<x-app-layout>

    <x-slot name="header">
        Configuration &rsaquo; <span class="font-semibold text-[#001429]">Rôles du jury</span>
    </x-slot>

    <div class="flex items-start justify-between mb-5">
        <div>
            <h1 class="text-[22px] font-semibold text-gray-900" style="font-family:'Source Serif 4',Georgia,serif">
                Rôles du jury
            </h1>
            <p class="text-[14px] text-gray-400 mt-1">
                Gérer les rôles attribués aux membres du jury de soutenance
            </p>
        </div>
        <a href="{{ route('roles-jury.create') }}"
            class="bg-[#001429] hover:bg-[#002244] text-white text-[13px] font-semibold px-4 py-2 rounded-lg transition-colors">
            + Nouveau rôle
        </a>
    </div>

    @if (session('success'))
        <div
            class="mb-5 bg-white border border-green-100 border-l-2 border-l-green-500 px-4 py-3 rounded-lg text-[13px] text-green-700">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div
            class="mb-5 bg-white border border-red-100 border-l-2 border-l-red-500 px-4 py-3 rounded-lg text-[13px] text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white border border-[#E8EDF3] rounded-xl overflow-hidden" x-data="{ open: false, roleCode: '', roleLabel: '' }">
        <div style="overflow-x:auto">
            <table id="rj-table" style="width:100%;table-layout:fixed;border-collapse:collapse">
                <colgroup>
                    <col style="width:90px">
                    <col style="width:220px">
                    <col style="width:90px">
                    <col style="width:150px">
                    <col style="width:110px">
                    <col style="width:80px">
                    <col style="width:150px">
                </colgroup>
                <thead>
                    <tr style="background:#FAFBFC;border-bottom:1px solid #EEF2F7">
                        <th class="rj-th" data-col="0">Code</th>
                        <th class="rj-th" data-col="1">Libellé<div class="rj-handle"></div>
                        </th>
                        <th class="rj-th" data-col="2">Abrév.<div class="rj-handle"></div>
                        </th>
                        <th class="rj-th" data-col="3">Libellé arabe<div class="rj-handle"></div>
                        </th>
                        <th class="rj-th" data-col="4">Abrév. arabe<div class="rj-handle"></div>
                        </th>
                        <th class="rj-th" data-col="5">Statut<div class="rj-handle"></div>
                        </th>
                        <th class="rj-th" style="text-align:right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rolesJury as $role)
                        <tr class="rj-row">
                            <td class="rj-td">
                                <span
                                    style="font-family:monospace;font-size:11px;font-weight:700;color:#001429;background:#EFF6FF;padding:2px 7px;border-radius:4px">
                                    {{ $role->cd_roj }}
                                </span>
                            </td>
                            <td class="rj-td" style="font-size:14px;font-weight:500;color:#1E293B">
                                {{ $role->lib_roj }}
                            </td>
                            <td class="rj-td" style="font-size:13px;color:#94A3B8">
                                {{ $role->lic_roj ?? '—' }}
                            </td>
                            <td class="rj-td" style="font-size:13px;color:#374151;direction:rtl;text-align:right">
                                {{ $role->lib_roj_arb ?? '—' }}
                            </td>
                            <td class="rj-td" style="font-size:13px;color:#94A3B8;direction:rtl;text-align:right">
                                {{ $role->lic_roj_arb ?? '—' }}
                            </td>
                            <td class="rj-td">
                                @if ($role->tem_en_sve_roj)
                                    <span style="font-size:12px;font-weight:600;color:#16A34A">Actif</span>
                                @else
                                    <span style="font-size:12px;color:#CBD5E1">Inactif</span>
                                @endif
                            </td>
                            <td class="rj-td" style="text-align:right">
                                <div style="display:flex;gap:6px;justify-content:flex-end">
                                    <a href="{{ route('roles-jury.edit', $role->cd_roj) }}"
                                        style="font-size:13px;font-weight:600;color:#001429;border:0.5px solid #C7D7F0;background:#fff;padding:4px 10px;border-radius:5px;text-decoration:none;white-space:nowrap">
                                        Éditer
                                    </a>
                                    <button
                                        @click="open = true; roleCode = '{{ $role->cd_roj }}'; roleLabel = '{{ $role->lib_roj }}'"
                                        style="font-size:13px;font-weight:600;color:#DC2626;border:0.5px solid #FECACA;background:#fff;padding:4px 10px;border-radius:5px;cursor:pointer;white-space:nowrap">
                                        Supprimer
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding:48px;text-align:center;color:#94A3B8;font-size:14px">
                                Aucun rôle jury trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{-- Modal suppression --}}
            <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center" style="display:none"
                x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100">
                <div class="absolute inset-0 bg-[#001429]/20 backdrop-blur-sm" @click="open = false"></div>
                <div class="relative bg-white rounded-2xl shadow-xl border border-gray-100 p-7 max-w-sm w-full mx-4 z-10"
                    x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100">
                    <h3
                        style="font-family:'Source Serif 4',Georgia,serif;font-size:16px;font-weight:600;color:#001429;margin-bottom:8px">
                        Supprimer ce rôle jury
                    </h3>
                    <p style="font-size:13px;color:#64748B;margin-bottom:6px;line-height:1.6">
                        Confirmez-vous la suppression du rôle
                        <span class="font-mono font-bold text-[#001429]" x-text="roleCode"></span>
                        — <span x-text="roleLabel"></span> ?
                    </p>
                    <p style="font-size:11px;color:#EF4444;margin-bottom:24px">
                        Cette action est irréversible.
                    </p>
                    <div class="flex gap-3 justify-end">
                        <button @click="open = false"
                            class="text-[12px] font-medium text-gray-500 border border-gray-200 px-4 py-2 rounded-lg hover:bg-gray-50 transition-colors">
                            Annuler
                        </button>
                        <form :action="'/roles-jury/' + roleCode" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-[12px] font-semibold text-white bg-[#001429] hover:bg-[#002244] px-4 py-2 rounded-lg transition-colors">
                                Confirmer
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    </div>

    <style>
        .rj-th {
            position: relative;
            padding: 9px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            color: #94A3B8;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            white-space: nowrap;
            overflow: hidden;
            border-right: 1px solid #EEF2F7;
            user-select: none;
        }

        .rj-th:last-child {
            border-right: none;
        }

        .rj-td {
            padding: 11px 16px;
            border-right: 1px solid #F1F5F9;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .rj-td:last-child {
            border-right: none;
        }

        .rj-row {
            border-bottom: 0.5px solid #F1F5F9;
            transition: background 0.1s;
        }

        .rj-row:last-child {
            border-bottom: none;
        }

        .rj-row:hover {
            background: #FAFBFD;
        }

        .rj-handle {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 6px;
            cursor: col-resize;
            z-index: 5;
        }

        .rj-handle:hover,
        .rj-handle.active {
            background: rgba(0, 20, 41, 0.15);
        }
    </style>

    <script>
        (function() {
            const table = document.getElementById('rj-table');
            const cols = table.querySelectorAll('colgroup col');
            let dragging = false;
            let colIndex, startX, startW;

            table.querySelectorAll('.rj-handle').forEach(handle => {
                handle.addEventListener('mousedown', e => {
                    e.preventDefault();
                    const th = handle.closest('th');
                    colIndex = parseInt(th.dataset.col);
                    startX = e.clientX;
                    startW = cols[colIndex].offsetWidth || parseInt(cols[colIndex].style.width);
                    dragging = true;
                    handle.classList.add('active');
                    document.body.style.cursor = 'col-resize';
                    document.body.style.userSelect = 'none';
                });
            });

            document.addEventListener('mousemove', e => {
                if (!dragging) return;
                const newW = Math.max(60, startW + (e.clientX - startX));
                cols[colIndex].style.width = newW + 'px';
            });

            document.addEventListener('mouseup', () => {
                if (!dragging) return;
                dragging = false;
                document.body.style.cursor = '';
                document.body.style.userSelect = '';
                table.querySelectorAll('.rj-handle').forEach(h => h.classList.remove('active'));
            });
        })();
    </script>

</x-app-layout>
