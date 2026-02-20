<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Insert Player
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('status'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6">

                <div class="flex justify-between mb-6">
                    <h2 class="text-lg font-bold">Add Player</h2>
                    <a href="{{ route('players.index') }}"
                       class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                        Back
                    </a>
                </div>

                <form action="{{ route('players.store') }}" method="POST" class="space-y-4">
                    @csrf

                    {{-- First name --}}
                    <div>
                        <x-input-label for="first_name" value="First name" />
                        <x-text-input id="first_name" name="first_name" type="text"
                                      class="mt-1 block w-full"
                                      value="{{ old('first_name') }}" />
                        <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                    </div>

                    {{-- Last name --}}
                    <div>
                        <x-input-label for="last_name" value="Last name" />
                        <x-text-input id="last_name" name="last_name" type="text"
                                      class="mt-1 block w-full"
                                      value="{{ old('last_name') }}" />
                        <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                    </div>

                    {{-- Jersey number --}}
                    <div>
                        <x-input-label for="jersey_number" value="Jersey number" />
                        <x-text-input id="jersey_number" name="jersey_number" type="number"
                                      class="mt-1 block w-full"
                                      value="{{ old('jersey_number') }}" />
                    </div>

                    {{-- Position --}}
                    <div>
                        <x-input-label for="position" value="Position" />
                        <select name="position"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">-- Select position --</option>
                            @foreach (['GK','DF','MF','FW'] as $pos)
                                <option value="{{ $pos }}" @selected(old('position') === $pos)>
                                    {{ $pos }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Nationality --}}
                    <div>
                        <x-input-label for="nationality" value="Nationality" />
                        <x-text-input id="nationality" name="nationality" type="text"
                                      class="mt-1 block w-full"
                                      value="{{ old('nationality') }}" />
                    </div>

                    {{-- Date of birth --}}
                    <div>
                        <x-input-label for="date_of_birth" value="Date of birth" />
                        <x-text-input id="date_of_birth" name="date_of_birth" type="date"
                                      class="mt-1 block w-full"
                                      value="{{ old('date_of_birth') }}" />
                    </div>

                    {{-- Height --}}
                    <div>
                        <x-input-label for="height_cm" value="Height (cm)" />
                        <x-text-input id="height_cm" name="height_cm" type="number"
                                      class="mt-1 block w-full"
                                      value="{{ old('height_cm') }}" />
                    </div>

                    {{-- Weight --}}
                    <div>
                        <x-input-label for="weight_kg" value="Weight (kg)" />
                        <x-text-input id="weight_kg" name="weight_kg" type="number"
                                      class="mt-1 block w-full"
                                      value="{{ old('weight_kg') }}" />
                    </div>

                    {{-- Team name --}}
                    <div>
                        <x-input-label for="team_name" value="Team name" />
                        <x-text-input id="team_name" name="team_name" type="text"
                                      class="mt-1 block w-full"
                                      value="{{ old('team_name') }}" />
                    </div>

                    {{-- League --}}
                    <div>
                        <x-input-label for="league" value="League" />
                        <x-text-input id="league" name="league" type="text"
                                      class="mt-1 block w-full"
                                      value="{{ old('league') }}" />
                    </div>

                    {{-- Stats --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="goals" value="Goals" />
                            <x-text-input id="goals" name="goals" type="number"
                                          class="mt-1 block w-full"
                                          value="{{ old('goals', 0) }}" />
                        </div>

                        <div>
                            <x-input-label for="assists" value="Assists" />
                            <x-text-input id="assists" name="assists" type="number"
                                          class="mt-1 block w-full"
                                          value="{{ old('assists', 0) }}" />
                        </div>

                        <div>
                            <x-input-label for="yellow_cards" value="Yellow cards" />
                            <x-text-input id="yellow_cards" name="yellow_cards" type="number"
                                          class="mt-1 block w-full"
                                          value="{{ old('yellow_cards', 0) }}" />
                        </div>

                        <div>
                            <x-input-label for="red_cards" value="Red cards" />
                            <x-text-input id="red_cards" name="red_cards" type="number"
                                          class="mt-1 block w-full"
                                          value="{{ old('red_cards', 0) }}" />
                        </div>
                    </div>

                    <div class="flex justify-end mt-6">
                        <x-primary-button>
                            Submit
                        </x-primary-button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>