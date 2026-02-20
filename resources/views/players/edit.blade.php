<x-app-layout>
    <x-slot name="header">
        {{-- HERO (dark + neon green vibe) --}}
        <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-zinc-950 shadow-2xl">
            <div class="absolute inset-0 opacity-30 bg-[radial-gradient(circle_at_30%_20%,rgba(34,197,94,0.35),transparent_55%),radial-gradient(circle_at_80%_10%,rgba(59,130,246,0.25),transparent_45%),radial-gradient(circle_at_70%_80%,rgba(16,185,129,0.20),transparent_55%)]"></div>

            <div class="relative px-6 py-6 sm:px-10 sm:py-8">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <div class="inline-flex items-center gap-2 rounded-full bg-green-500/15 px-3 py-1 text-sm font-semibold text-green-300 ring-1 ring-green-400/25">
                            <span class="h-2 w-2 rounded-full bg-green-400 shadow-[0_0_12px_rgba(34,197,94,0.8)]"></span>
                            Edit Player
                        </div>

                        <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                            ✏️ แก้ไขข้อมูลนักฟุตบอล
                        </h2>
                        <p class="mt-1 text-sm text-zinc-300">
                            ปรับข้อมูลแล้วกด Update เพื่อบันทึก
                        </p>
                    </div>

                    <a href="{{ route('players.index') }}"
                       class="inline-flex items-center justify-center rounded-full bg-white/5 px-5 py-2.5 text-sm font-extrabold text-white ring-1 ring-white/15 hover:bg-white/10 transition">
                        ← Back
                    </a>
                </div>
            </div>

            <div class="h-2 bg-gradient-to-r from-green-400 via-green-500 to-emerald-400"></div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if ($message = Session::get('success'))
                <div class="mb-6 rounded-2xl border border-green-400/25 bg-green-500/10 px-5 py-4 text-green-200 shadow-[0_0_24px_rgba(34,197,94,0.20)]">
                    <div class="flex items-start gap-3">
                        <div class="mt-1 h-2.5 w-2.5 rounded-full bg-green-400 shadow-[0_0_14px_rgba(34,197,94,0.9)]"></div>
                        <div class="font-semibold">{{ $message }}</div>
                    </div>
                </div>
            @endif

            {{-- FORM CARD --}}
            <div class="rounded-2xl border border-white/10 bg-zinc-950/90 shadow-2xl overflow-hidden">
                <div class="px-6 py-5 sm:px-8 sm:py-6 border-b border-white/10">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg sm:text-xl font-extrabold text-white tracking-tight">
                            🛠️ ฟอร์มแก้ไข
                        </h3>

                        <div class="inline-flex items-center gap-2 rounded-full bg-white/5 px-3 py-1 text-xs font-semibold text-zinc-200 ring-1 ring-white/10">
                            <span class="h-1.5 w-1.5 rounded-full bg-green-400"></span>
                            Player ID: {{ $player->id }}
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <form action="{{ route('players.update', $player->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Name --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <x-input-label for="first_name" value="First name" class="text-zinc-200" />
                                <x-text-input id="first_name" name="first_name" type="text"
                                              class="mt-1 block w-full bg-white/5 border-white/10 text-white placeholder:text-zinc-400 focus:border-green-400 focus:ring-green-400"
                                              value="{{ old('first_name', $player->first_name) }}" />
                                <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="last_name" value="Last name" class="text-zinc-200" />
                                <x-text-input id="last_name" name="last_name" type="text"
                                              class="mt-1 block w-full bg-white/5 border-white/10 text-white placeholder:text-zinc-400 focus:border-green-400 focus:ring-green-400"
                                              value="{{ old('last_name', $player->last_name) }}" />
                                <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                            </div>
                        </div>

                        {{-- Basic --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <x-input-label for="jersey_number" value="Jersey number" class="text-zinc-200" />
                                <x-text-input id="jersey_number" name="jersey_number" type="number"
                                              class="mt-1 block w-full bg-white/5 border-white/10 text-white placeholder:text-zinc-400 focus:border-green-400 focus:ring-green-400"
                                              value="{{ old('jersey_number', $player->jersey_number) }}" />
                                <x-input-error :messages="$errors->get('jersey_number')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="position" value="Position" class="text-zinc-200" />
                                <select name="position"
                                        class="mt-1 block w-full rounded-md bg-white/5 border-white/10 text-white shadow-sm focus:border-green-400 focus:ring-green-400">
                                    <option value="" class="bg-zinc-900">-- Select position --</option>
                                    @foreach (['GK','DF','MF','FW'] as $pos)
                                        <option value="{{ $pos }}" @selected($pos == old('position', $player->position)) class="bg-zinc-900">
                                            {{ $pos }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('position')" class="mt-2" />
                            </div>
                        </div>

                        {{-- Nationality / DOB --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <x-input-label for="nationality" value="Nationality" class="text-zinc-200" />
                                <x-text-input id="nationality" name="nationality" type="text"
                                              class="mt-1 block w-full bg-white/5 border-white/10 text-white placeholder:text-zinc-400 focus:border-green-400 focus:ring-green-400"
                                              value="{{ old('nationality', $player->nationality) }}" />
                                <x-input-error :messages="$errors->get('nationality')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="date_of_birth" value="Date of birth" class="text-zinc-200" />
                                <x-text-input id="date_of_birth" name="date_of_birth" type="date"
                                              class="mt-1 block w-full bg-white/5 border-white/10 text-white focus:border-green-400 focus:ring-green-400"
                                              value="{{ old('date_of_birth', $player->date_of_birth) }}" />
                                <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
                            </div>
                        </div>

                        {{-- Height / Weight --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <x-input-label for="height_cm" value="Height (cm)" class="text-zinc-200" />
                                <x-text-input id="height_cm" name="height_cm" type="number"
                                              class="mt-1 block w-full bg-white/5 border-white/10 text-white placeholder:text-zinc-400 focus:border-green-400 focus:ring-green-400"
                                              value="{{ old('height_cm', $player->height_cm) }}" />
                                <x-input-error :messages="$errors->get('height_cm')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="weight_kg" value="Weight (kg)" class="text-zinc-200" />
                                <x-text-input id="weight_kg" name="weight_kg" type="number"
                                              class="mt-1 block w-full bg-white/5 border-white/10 text-white placeholder:text-zinc-400 focus:border-green-400 focus:ring-green-400"
                                              value="{{ old('weight_kg', $player->weight_kg) }}" />
                                <x-input-error :messages="$errors->get('weight_kg')" class="mt-2" />
                            </div>
                        </div>

                        {{-- Team / League --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <x-input-label for="team_name" value="Team name" class="text-zinc-200" />
                                <x-text-input id="team_name" name="team_name" type="text"
                                              class="mt-1 block w-full bg-white/5 border-white/10 text-white placeholder:text-zinc-400 focus:border-green-400 focus:ring-green-400"
                                              value="{{ old('team_name', $player->team_name) }}" />
                                <x-input-error :messages="$errors->get('team_name')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="league" value="League" class="text-zinc-200" />
                                <x-text-input id="league" name="league" type="text"
                                              class="mt-1 block w-full bg-white/5 border-white/10 text-white placeholder:text-zinc-400 focus:border-green-400 focus:ring-green-400"
                                              value="{{ old('league', $player->league) }}" />
                                <x-input-error :messages="$errors->get('league')" class="mt-2" />
                            </div>
                        </div>

                        {{-- Stats --}}
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                            <div class="mb-3 text-sm font-extrabold text-white tracking-tight">
                                📊 Match Stats
                            </div>

                            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                                <div>
                                    <x-input-label for="goals" value="Goals" class="text-zinc-200" />
                                    <x-text-input id="goals" name="goals" type="number"
                                                  class="mt-1 block w-full bg-zinc-950/40 border-white/10 text-white focus:border-green-400 focus:ring-green-400"
                                                  value="{{ old('goals', $player->goals) }}" />
                                </div>

                                <div>
                                    <x-input-label for="assists" value="Assists" class="text-zinc-200" />
                                    <x-text-input id="assists" name="assists" type="number"
                                                  class="mt-1 block w-full bg-zinc-950/40 border-white/10 text-white focus:border-green-400 focus:ring-green-400"
                                                  value="{{ old('assists', $player->assists) }}" />
                                </div>

                                <div>
                                    <x-input-label for="yellow_cards" value="Yellow cards" class="text-zinc-200" />
                                    <x-text-input id="yellow_cards" name="yellow_cards" type="number"
                                                  class="mt-1 block w-full bg-zinc-950/40 border-white/10 text-white focus:border-green-400 focus:ring-green-400"
                                                  value="{{ old('yellow_cards', $player->yellow_cards) }}" />
                                </div>

                                <div>
                                    <x-input-label for="red_cards" value="Red cards" class="text-zinc-200" />
                                    <x-text-input id="red_cards" name="red_cards" type="number"
                                                  class="mt-1 block w-full bg-zinc-950/40 border-white/10 text-white focus:border-green-400 focus:ring-green-400"
                                                  value="{{ old('red_cards', $player->red_cards) }}" />
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2">
                            <a href="{{ route('players.index') }}"
                               class="inline-flex items-center justify-center rounded-full bg-white/5 px-5 py-2.5 text-sm font-extrabold text-white ring-1 ring-white/15 hover:bg-white/10 transition">
                                Cancel
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center justify-center rounded-full bg-green-500 px-6 py-2.5 text-sm font-extrabold text-black shadow-[0_0_18px_rgba(34,197,94,0.55)] hover:bg-green-400 transition">
                                Update
                            </button>
                        </div>

                        <div class="mt-6 h-px w-full bg-gradient-to-r from-transparent via-green-400/35 to-transparent"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>