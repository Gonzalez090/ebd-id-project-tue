<x-app-layout>
    <x-slot name="header">
        {{-- HERO / TOP BAR (EA FC vibe: dark + neon green) --}}
        <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-zinc-950 shadow-2xl">
            <div class="absolute inset-0 opacity-30 bg-[radial-gradient(circle_at_30%_20%,rgba(34,197,94,0.35),transparent_55%),radial-gradient(circle_at_80%_10%,rgba(59,130,246,0.25),transparent_45%),radial-gradient(circle_at_70%_80%,rgba(16,185,129,0.20),transparent_55%)]"></div>

            <div class="relative px-6 py-6 sm:px-10 sm:py-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full bg-green-500/15 px-3 py-1 text-sm font-semibold text-green-300 ring-1 ring-green-400/25">
                            <span class="h-2 w-2 rounded-full bg-green-400 shadow-[0_0_12px_rgba(34,197,94,0.8)]"></span>
                            Football Players
                        </div>

                        <h1 class="mt-3 text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                            ⚽ ระบบจัดการข้อมูลนักฟุตบอล
                        </h1>
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('players.create') }}"
                           class="inline-flex items-center justify-center rounded-full bg-green-500 px-5 py-2.5 text-sm font-extrabold text-black shadow-[0_0_18px_rgba(34,197,94,0.55)] hover:bg-green-400 transition">
                            + เพิ่มนักฟุตบอล
                        </a>
                    </div>
                </div>
            </div>

            {{-- Neon strip --}}
            <div class="h-2 bg-gradient-to-r from-green-400 via-green-500 to-emerald-400"></div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-green-400/25 bg-green-500/10 px-5 py-4 text-green-200 shadow-[0_0_24px_rgba(34,197,94,0.20)]">
                    <div class="flex items-start gap-3">
                        <div class="mt-1 h-2.5 w-2.5 rounded-full bg-green-400 shadow-[0_0_14px_rgba(34,197,94,0.9)]"></div>
                        <div class="font-semibold">{{ session('success') }}</div>
                    </div>
                </div>
            @endif

            {{-- MAIN CARD --}}
            <div class="rounded-2xl border border-white/10 bg-zinc-950/90 shadow-2xl overflow-hidden">
                <div class="px-6 py-5 sm:px-8 sm:py-6 border-b border-white/10">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-white tracking-tight">
                            🏟️ รายชื่อนักฟุตบอล
                        </h2>

                        {{-- small hint / badge --}}
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1 text-xs font-semibold text-zinc-200 ring-1 ring-white/10">
                            <span class="h-1.5 w-1.5 rounded-full bg-green-400"></span>
                            ตารางข้อมูลพร้อมจัดการ
                        </div>
                    </div>
                </div>

                <div class="p-4 sm:p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full border-separate border-spacing-y-2">
                            <thead>
                                <tr class="text-xs uppercase tracking-wider text-zinc-300">
                                    <th class="px-4 py-3 text-left">ID</th>
                                    <th class="px-4 py-3 text-left">ชื่อ</th>
                                    <th class="px-4 py-3 text-left">นามสกุล</th>
                                    <th class="px-4 py-3 text-center">เบอร์</th>
                                    <th class="px-4 py-3 text-center">ตำแหน่ง</th>
                                    <th class="px-4 py-3 text-left">ทีมชาติ</th>
                                    <th class="px-4 py-3 text-left">วันเกิด</th>
                                    <th class="px-4 py-3 text-left">ส่วนสูง</th>
                                    <th class="px-4 py-3 text-left">น้ำหนัก</th>
                                    <th class="px-4 py-3 text-left">ทีม</th>
                                    <th class="px-4 py-3 text-left">ลีก</th>
                                    <th class="px-4 py-3 text-center">G</th>
                                    <th class="px-4 py-3 text-center">A</th>
                                    <th class="px-4 py-3 text-center">Y</th>
                                    <th class="px-4 py-3 text-center">R</th>
                                    <th class="px-4 py-3 text-center">จัดการ</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($players as $item)
                                    <tr class="bg-white/5 hover:bg-white/8 transition rounded-xl">
                                        <td class="px-4 py-3 text-sm text-zinc-200">
                                            <span class="inline-flex items-center justify-center rounded-lg bg-white/5 px-2 py-1 font-semibold text-zinc-100 ring-1 ring-white/10">
                                                #{{ $item->id }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-3 text-sm font-extrabold text-white">
                                            {{ $item->first_name }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-zinc-200">
                                            {{ $item->last_name }}
                                        </td>

                                        <td class="px-4 py-3 text-center text-sm text-zinc-200">
                                            <span class="inline-flex items-center justify-center rounded-full bg-white/5 px-3 py-1 ring-1 ring-white/10">
                                                {{ $item->jersey_number ?? '-' }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-3 text-center text-sm">
                                            @php
                                                $pos = $item->position ?? '-';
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
                                        </td>

                                        <td class="px-4 py-3 text-sm text-zinc-200">
                                            {{ $item->nationality ?? '-' }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-zinc-200">
                                            {{ $item->date_of_birth ?? '-' }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-zinc-200">
                                            {{ $item->height_cm ?? '-' }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-zinc-200">
                                            {{ $item->weight_kg ?? '-' }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-zinc-200">
                                            {{ $item->team_name ?? '-' }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-zinc-200">
                                            {{ $item->league ?? '-' }}
                                        </td>

                                        {{-- Stats pill-style --}}
                                        <td class="px-4 py-3 text-center text-sm">
                                            <span class="inline-flex min-w-10 items-center justify-center rounded-full bg-white/5 px-3 py-1 text-zinc-100 ring-1 ring-white/10">
                                                {{ $item->goals ?? 0 }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm">
                                            <span class="inline-flex min-w-10 items-center justify-center rounded-full bg-white/5 px-3 py-1 text-zinc-100 ring-1 ring-white/10">
                                                {{ $item->assists ?? 0 }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm">
                                            <span class="inline-flex min-w-10 items-center justify-center rounded-full bg-amber-500/15 px-3 py-1 text-amber-200 ring-1 ring-amber-400/25">
                                                {{ $item->yellow_cards ?? 0 }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center text-sm">
                                            <span class="inline-flex min-w-10 items-center justify-center rounded-full bg-red-500/15 px-3 py-1 text-red-200 ring-1 ring-red-400/25">
                                                {{ $item->red_cards ?? 0 }}
                                            </span>
                                        </td>


                                        <td class="px-4 py-3">
                                            <div class="flex items-center justify-center gap-2">

                                                <a href="{{ route('players.show', $item->id) }}"
                                                    class="inline-flex items-center justify-center rounded-full bg-white/5 px-4 py-2 text-xs font-extrabold text-white ring-1 ring-white/15 hover:bg-white/10 transition">
                                                     ดู
                                                </a>

                                                <a href="{{ route('players.edit', $item->id) }}"
                                                   class="inline-flex items-center justify-center rounded-full bg-white/5 px-4 py-2 text-xs font-extrabold text-white ring-1 ring-white/15 hover:bg-white/10 transition">
                                                    แก้ไข
                                                </a>

                                                <form action="{{ route('players.destroy', $item->id) }}" method="POST"
                                                      onsubmit="return confirm('ยืนยันการลบข้อมูลนักฟุตบอลคนนี้?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="inline-flex items-center justify-center rounded-full bg-red-500 px-4 py-2 text-xs font-extrabold text-black shadow-[0_0_14px_rgba(239,68,68,0.45)] hover:bg-red-400 transition">
                                                        ลบ
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="16" class="py-10 text-center text-zinc-300">
                                            <div class="mx-auto max-w-md rounded-2xl border border-white/10 bg-white/5 px-6 py-6">
                                                <div class="text-lg font-extrabold text-white">ยังไม่มีข้อมูลนักฟุตบอล</div>
                                                <div class="mt-1 text-sm text-zinc-300">กด “เพิ่มนักฟุตบอล” เพื่อเริ่มต้น</div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- bottom glow line --}}
                    <div class="mt-6 h-px w-full bg-gradient-to-r from-transparent via-green-400/40 to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>