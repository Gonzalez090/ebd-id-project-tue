<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient from-green-800 via-green-700 to-green-900 py-6 sm:rounded-lg shadow-lg">
            <h1 class="text-center text-4xl sm:text-5xl font-extrabold text-white tracking-wide">⚽ Football Players</h1>
            <p class="text-center text-green-200 mt-2">ระบบจัดการข้อมูลนักฟุตบอล</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/90 backdrop-blur-lg rounded-2xl shadow-2xl p-6">

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-green-800">🏟️ รายชื่อนักฟุตบอล</h2>

                    <a href="{{ route('players.create') }}"
                       class="px-4 py-2 rounded-lg bg-green-700 text-white font-semibold hover:bg-green-800 transition">
                        + เพิ่มนักฟุตบอล
                    </a>
                </div>

                @if (session('success'))
                    <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-800 font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse rounded-xl overflow-hidden">
                        <thead>
                            <tr class="bg-green-800 text-white text-lg">
                                <th class="py-3 px-4 text-center">ID</th>
                                <th class="py-3 px-4 text-left">ชื่อ</th>
                                <th class="py-3 px-4 text-left">นามสกุล</th>
                                <th class="py-3 px-4 text-center">เบอร์เสื้อ</th>
                                <th class="py-3 px-4 text-center">ตำแหน่ง</th>
                                <th class="py-3 px-4 text-left">ทีมชาติ</th>
                                <th class="py-3 px-4 text-left">วันเกิด</th>
                                <th class="py-3 px-4 text-left">ส่วนสูง</th>
                                <th class="py-3 px-4 text-left">น้ำหนัก</th>
                                <th class="py-3 px-4 text-left">ทีม</th>
                                <th class="py-3 px-4 text-left">ลีก</th>
                                <th class="py-3 px-4 text-center">Goals</th>
                                <th class="py-3 px-4 text-center">Assists</th>
                                <th class="py-3 px-4 text-center">Yellow</th>
                                <th class="py-3 px-4 text-center">Red</th>
                                <th class="py-3 px-4 text-center">จัดการ</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($players as $item)
                                <tr class="border-b hover:bg-green-50 transition">
                                    <td class="py-3 px-4 text-center font-semibold">{{ $item->id }}</td>
                                    <td class="py-3 px-4 font-bold text-green-900">{{ $item->first_name }}</td>
                                    <td class="py-3 px-4">{{ $item->last_name }}</td>
                                    <td class="py-3 px-4 text-center">{{ $item->jersey_number ?? '-' }}</td>
                                    <td class="py-3 px-4 text-center">{{ $item->position ?? '-' }}</td>
                                    <td class="py-3 px-4">{{ $item->nationality ?? '-' }}</td>
                                    <td class="py-3 px-4">{{ $item->date_of_birth ?? '-' }}</td>
                                    <td class="py-3 px-4">{{ $item->height_cm ?? '-' }}</td>
                                    <td class="py-3 px-4">{{ $item->weight_kg ?? '-' }}</td>
                                    <td class="py-3 px-4">{{ $item->team_name ?? '-' }}</td>
                                    <td class="py-3 px-4">{{ $item->league ?? '-' }}</td>
                                    <td class="py-3 px-4 text-center">{{ $item->goals ?? 0 }}</td>
                                    <td class="py-3 px-4 text-center">{{ $item->assists ?? 0 }}</td>
                                    <td class="py-3 px-4 text-center">{{ $item->yellow_cards ?? 0 }}</td>
                                    <td class="py-3 px-4 text-center">{{ $item->red_cards ?? 0 }}</td>

                                    <td class="py-3 px-4 text-center">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('players.edit', $item->id) }}"
                                               class="px-3 py-1 rounded-lg bg-yellow-500 text-white hover:bg-yellow-600 transition">
                                                แก้ไข
                                            </a>

                                            <form action="{{ route('players.destroy', $item->id) }}" method="POST"
                                                  onsubmit="return confirm('ยืนยันการลบข้อมูลนักฟุตบอลคนนี้?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1 rounded-lg bg-red-600 text-white hover:bg-red-700 transition">
                                                    ลบ
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="16" class="py-6 text-center text-gray-600">
                                        ยังไม่มีข้อมูลนักฟุตบอล
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>