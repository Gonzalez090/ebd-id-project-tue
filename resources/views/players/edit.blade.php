<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Player
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if ($message = Session::get('success'))
                <div class="mb-4 p-3 rounded bg-teal-100 text-teal-900 border-t-4 border-teal-500 shadow-md">
                    <p class="font-bold">{{ $message }}</p>
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6">

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-lg font-bold">Edit Player</h2>

                    <a href="{{ route('players.index') }}"
                       class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                        Back
                    </a>
                </div>

                <form action="{{ route('players.update', $player->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    {{-- First name --}}
                    <div>
                        <x-input-label for="first_name" value="First name" />
                        <x-text-input id="first_name" name="first_name" type="text"
                                      class="mt-1 block w-full"
                                      value="{{ old('first_name', $player->first_name) }}" />
                        <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                    </div>

                    {{-- Last name --}}
                    <div>
                        <x-input-label for="last_name" value="Last name" />
                        <x-text-input id="last_name" name="last_name" type="text"
                                      class="mt-1 block w-full"
                                      value="{{ old('last_name', $player->last_name) }}" />
                        <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                    </div>

                    {{-- Jersey number --}}
                    <div>
                        <x-input-label for="jersey_number" value="Jersey number" />
                        <x-text-input id="jersey_number" name="jersey_number" type="number"
                                      class="mt-1 block w-full"
                                      value="{{ old('jersey_number', $player->jersey_number) }}" />
                        <x-input-error :messages="$errors->get('jersey_number')" class="mt-2" />
                    </div>

                    {{-- Position --}}
                    <div>
                        <x-input-label for="position" value="Position" />
                        <select name="position"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">-- Select position --</option>
                            @foreach (['GK','DF','MF','FW'] as $pos)
                                <option value="{{ $pos }}" @selected($pos == old('position', $player->position))>
                                    {{ $pos }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('position')" class="mt-2" />
                    </div>

                    {{-- Nationality --}}
                    <div>
                        <x-input-label for="nationality" value="Nationality" />
                        <x-text-input id="nationality" name="nationality" type="text"
                                      class="mt-1 block w-full"
                                      value="{{ old('nationality', $player->nationality) }}" />
                        <x-input-error :messages="$errors->get('nationality')" class="mt-2" />
                    </div>

                    {{-- Date of birth --}}
                    <div>
                        <x-input-label for="date_of_birth" value="Date of birth" />
                        <x-text-input id="date_of_birth" name="date_of_birth" type="date"
                                      class="mt-1 block w-full"
                                      value="{{ old('date_of_birth', $player->date_of_birth) }}" />
                        <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
                    </div>

                    {{-- Height / Weight --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="height_cm" value="Height (cm)" />
                            <x-text-input id="height_cm" name="height_cm" type="number"
                                          class="mt-1 block w-full"
                                          value="{{ old('height_cm', $player->height_cm) }}" />
                            <x-input-error :messages="$errors->get('height_cm')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="weight_kg" value="Weight (kg)" />
                            <x-text-input id="weight_kg" name="weight_kg" type="number"
                                          class="mt-1 block w-full"
                                          value="{{ old('weight_kg', $player->weight_kg) }}" />
                            <x-input-error :messages="$errors->get('weight_kg')" class="mt-2" />
                        </div>
                    </div>

                    {{-- Team name --}}
                    <div>
                        <x-input-label for="team_name" value="Team name" />
                        <x-text-input id="team_name" name="team_name" type="text"
                                      class="mt-1 block w-full"
                                      value="{{ old('team_name', $player->team_name) }}" />
                        <x-input-error :messages="$errors->get('team_name')" class="mt-2" />
                    </div>

                    {{-- League --}}
                    <div>
                        <x-input-label for="league" value="League" />
                        <x-text-input id="league" name="league" type="text"
                                      class="mt-1 block w-full"
                                      value="{{ old('league', $player->league) }}" />
                        <x-input-error :messages="$errors->get('league')" class="mt-2" />
                    </div>

                    {{-- Stats --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <x-input-label for="goals" value="Goals" />
                            <x-text-input id="goals" name="goals" type="number"
                                          class="mt-1 block w-full"
                                          value="{{ old('goals', $player->goals) }}" />
                        </div>

                        <div>
                            <x-input-label for="assists" value="Assists" />
                            <x-text-input id="assists" name="assists" type="number"
                                          class="mt-1 block w-full"
                                          value="{{ old('assists', $player->assists) }}" />
                        </div>

                        <div>
                            <x-input-label for="yellow_cards" value="Yellow cards" />
                            <x-text-input id="yellow_cards" name="yellow_cards" type="number"
                                          class="mt-1 block w-full"
                                          value="{{ old('yellow_cards', $player->yellow_cards) }}" />
                        </div>

                        <div>
                            <x-input-label for="red_cards" value="Red cards" />
                            <x-text-input id="red_cards" name="red_cards" type="number"
                                          class="mt-1 block w-full"
                                          value="{{ old('red_cards', $player->red_cards) }}" />
                        </div>
                    </div>

                    <div class="flex justify-end mt-6">
                        <x-primary-button>
                            Update
                        </x-primary-button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>