{{-- resources/views/players/show.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        {{-- HERO / TOP BAR (EA FC vibe) --}}
        <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-zinc-950 shadow-2xl">
            <div class="absolute inset-0 opacity-30 bg-[radial-gradient(circle_at_30%_20%,rgba(34,197,94,0.35),transparent_55%),radial-gradient(circle_at_80%_10%,rgba(59,130,246,0.25),transparent_45%),radial-gradient(circle_at_70%_80%,rgba(16,185,129,0.20),transparent_55%)]"></div>

            <div class="relative px-6 py-6 sm:px-10 sm:py-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full bg-green-500/15 px-3 py-1 text-sm font-semibold text-green-300 ring-1 ring-green-400/25">
                            <span class="h-2 w-2 rounded-full bg-green-400 shadow-[0_0_12px_rgba(34,197,94,0.8)]"></span>
                            Player Detail
                        </div>

                        <h1 class="mt-3 text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                            👤 {{ $player->first_name }} {{ $player->last_name }}
                        </h1>

                        <div class="mt-2 flex flex-wrap items-center gap-2 text-sm text-zinc-300">
                            <span class="inline-flex items-center justify-center rounded-lg bg-white/5 px-2 py-1 font-semibold text-zinc-100 ring-1 ring-white/10">
                                #{{ $player->id }}
                            </span>

                            @php
                                $pos = $player->position ?? '-';
                                $posClass = match($pos) {
                                    'GK' => 'bg-sky-500/15 text-sky-200 ring-sky-400/30',
                                    'DF' => 'bg-emerald-500/15 text-emerald-200 ring-emerald-400/30',
                                    'MF' => 'bg-amber-500/15 text-amber-200 ring-amber-400/30',
                                    'FW' => 'bg-red-500/15 text-red-200 ring-red-400/30',
                                    default => 'bg-white/5 text-zinc-200 ring-white/10',
                                };
                            @endphp

                            <span class="inline-flex items-center justify-center rounded-full px-3 py-1 ring-1 {{ $posClass }}">
                                {{ $pos }}
                            </span>

                            <span class="inline-flex items-center justify-center rounded-full bg-white/5 px-3 py-1 ring-1 ring-white/10">
                                เบอร์: {{ $player->jersey_number ?? '-' }}
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('players.index') }}"
                           class="inline-flex items-center justify-center rounded-full bg-white/5 px-5 py-2.5 text-sm font-extrabold text-white ring-1 ring-white/15 hover:bg-white/10 transition">
                            ← กลับหน้ารายชื่อ
                        </a>
                    </div>
                </div>
            </div>

            <div class="h-2 bg-gradient-to-r from-green-400 via-green-500 to-emerald-400"></div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- MAIN CARD --}}
            <div class="rounded-2xl border border-white/10 bg-zinc-950/90 shadow-2xl overflow-hidden">
                <div class="px-6 py-5 sm:px-8 sm:py-6 border-b border-white/10">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                            📌 ข้อมูลนักฟุตบอล
                        </h2>

                        <div class="inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1 text-xs font-semibold text-zinc-200 ring-1 ring-white/10">
                            <span class="h-1.5 w-1.5 rounded-full bg-green-400"></span>
                            รายละเอียดครบ 15 ฟิลด์
                        </div>
                    </div>
                </div>

                <div class="p-4 sm:p-6">
                    {{-- Info grid --}}
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

                        {{-- Identity --}}
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="text-sm font-extrabold text-white">🪪 ข้อมูลพื้นฐาน</div>
                            <div class="mt-4 space-y-3 text-sm text-zinc-200">
                                <div class="flex justify-between gap-3">
                                    <span class="text-zinc-400">ชื่อ</span>
                                    <span class="font-semibold text-white">{{ $player->first_name }}</span>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <span class="text-zinc-400">นามสกุล</span>
                                    <span class="font-semibold text-white">{{ $player->last_name }}</span>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <span class="text-zinc-400">เบอร์เสื้อ</span>
                                    <span class="font-semibold text-white">{{ $player->jersey_number ?? '-' }}</span>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <span class="text-zinc-400">ตำแหน่ง</span>
                                    <span class="inline-flex items-center justify-center rounded-full px-3 py-1 ring-1 {{ $posClass }}">
                                        {{ $pos }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Bio --}}
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="text-sm font-extrabold text-white">🌍 ข้อมูลส่วนตัว</div>
                            <div class="mt-4 space-y-3 text-sm text-zinc-200">
                                <div class="flex justify-between gap-3">
                                    <span class="text-zinc-400">ทีมชาติ</span>
                                    <span class="font-semibold text-white">{{ $player->nationality ?? '-' }}</span>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <span class="text-zinc-400">วันเกิด</span>
                                    <span class="font-semibold text-white">{{ $player->date_of_birth ?? '-' }}</span>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <span class="text-zinc-400">ส่วนสูง (cm)</span>
                                    <span class="font-semibold text-white">{{ $player->height_cm ?? '-' }}</span>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <span class="text-zinc-400">น้ำหนัก (kg)</span>
                                    <span class="font-semibold text-white">{{ $player->weight_kg ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Team --}}
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="text-sm font-extrabold text-white">🏟️ สโมสร</div>
                            <div class="mt-4 space-y-3 text-sm text-zinc-200">
                                <div class="flex justify-between gap-3">
                                    <span class="text-zinc-400">ทีม</span>
                                    <span class="font-semibold text-white">{{ $player->team_name ?? '-' }}</span>
                                </div>
                                <div class="flex justify-between gap-3">
                                    <span class="text-zinc-400">ลีก</span>
                                    <span class="font-semibold text-white">{{ $player->league ?? '-' }}</span>
                                </div>

                                <div class="mt-4 h-px w-full bg-gradient-to-r from-transparent via-green-400/30 to-transparent"></div>

                                <div class="text-xs font-semibold text-zinc-400">Stats (ฤดูกาล/รวม)</div>

                                <div class="mt-3 grid grid-cols-4 gap-2">
                                    <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 px-3 py-3 text-center">
                                        <div class="text-xs text-zinc-400">G</div>
                                        <div class="mt-1 text-lg font-extrabold text-white">{{ $player->goals ?? 0 }}</div>
                                    </div>
                                    <div class="rounded-2xl bg-white/5 ring-1 ring-white/10 px-3 py-3 text-center">
                                        <div class="text-xs text-zinc-400">A</div>
                                        <div class="mt-1 text-lg font-extrabold text-white">{{ $player->assists ?? 0 }}</div>
                                    </div>
                                    <div class="rounded-2xl bg-amber-500/10 ring-1 ring-amber-400/25 px-3 py-3 text-center">
                                        <div class="text-xs text-amber-200/80">Y</div>
                                        <div class="mt-1 text-lg font-extrabold text-amber-200">{{ $player->yellow_cards ?? 0 }}</div>
                                    </div>
                                    <div class="rounded-2xl bg-red-500/10 ring-1 ring-red-400/25 px-3 py-3 text-center">
                                        <div class="text-xs text-red-200/80">R</div>
                                        <div class="mt-1 text-lg font-extrabold text-red-200">{{ $player->red_cards ?? 0 }}</div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                    {{-- bottom glow line --}}
                    <div class="mt-6 h-px w-full bg-gradient-to-r from-transparent via-green-400/40 to-transparent"></div>

                    {{-- bottom actions --}}
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                        <div class="text-xs text-zinc-400">
                            อัปเดตล่าสุด: <span class="text-zinc-200 font-semibold">{{ $player->updated_at ?? '-' }}</span>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('players.index') }}"
                               class="inline-flex items-center justify-center rounded-full bg-white/5 px-5 py-2.5 text-sm font-extrabold text-white ring-1 ring-white/15 hover:bg-white/10 transition">
                                ← กลับหน้ารายชื่อ
                            </a>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>