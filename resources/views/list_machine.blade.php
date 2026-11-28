@extends('layouts.app')

@section('title', 'إدارة العدادات')

@section('body-class', 'bg-gray-100 min-h-screen p-6')

@section('content')
    <div class="max-w-7xl mx-auto mt-10 bg-white rounded-2xl shadow-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">قائمة العدادات</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-right">التاريخ</th>
                        <th class="px-4 py-3 text-right">الموظف</th>
                        <th class="px-4 py-3 text-right">سعر اللتر</th>
                        <th class="px-4 py-3 text-right">صافي اللتر</th>
                        <th class="px-4 py-3 text-right">الإجمالي</th>
                        <th class="px-4 py-3 text-right">إجمالي المبيعات (نهاية الوردية)</th>
                        <th class="px-4 py-3 text-right">المصروفات</th>
                        <th class="px-4 py-3 text-right">الصافي المستحق على الموظف</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($machines as $date => $dayMachines)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <button type="button" onclick="toggleDetails('{{ $date }}')"
                                    class="flex items-center gap-1 font-medium text-primary-strong">
                                    <svg id="icon-{{ $date }}" xmlns="http://www.w3.org/2000/svg"
                                        class="h-4 w-4 transition-transform" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 011.08 1.04l-4.25 4.25a.75.75 0 01-1.08 0L5.25 8.27a.75.75 0 01-.02-1.06z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    {{ $date }}
                                </button>
                            </td>
                            <td class="px-4 py-3">{{ $dayMachines->first()->employee->name }}</td>
                            <td class="px-4 py-3">{{ number_format($dayMachines->first()->price) }}</td>
                            <td class="px-4 py-3">{{ number_format($dayMachines->sum('net')) }}</td>
                            <td class="px-4 py-3">{{ number_format($dayMachines->sum('total')) }}</td>
                            <td class="px-4 py-3">{{ number_format($summaries[$date]['shift_total'] ?? 0) }}</td>
                            <td class="px-4 py-3">{{ number_format($summaries[$date]['expenses_total'] ?? 0) }}</td>
                            <td class="px-4 py-3 font-bold text-primary-strong">{{ number_format($summaries[$date]['net_owed'] ?? 0) }}</td>
                        </tr>
                        <tr id="details-{{ $date }}" class="hidden bg-gray-50 border-b">
                            <td colspan="8" class="px-4 py-3">
                                <div class="overflow-x-auto">
                                    <table class="w-full border-collapse text-sm">
                                        <thead class="bg-white text-gray-600">
                                            <tr>
                                                <th class="px-3 py-2 text-right">#</th>
                                                <th class="px-3 py-2 text-right">الماكينة</th>
                                                <th class="px-3 py-2 text-right">المسدس</th>
                                                <th class="px-3 py-2 text-right">عداد البداية</th>
                                                <th class="px-3 py-2 text-right">عداد النهاية</th>
                                                <th class="px-3 py-2 text-right">صافي اللتر</th>
                                                <th class="px-3 py-2 text-right">سعر اللتر</th>
                                                <th class="px-3 py-2 text-right">الإجمالي</th>
                                                @canany(['machine_details.edit', 'machine_details.delete'])
                                                    <th class="px-3 py-2 text-right">الإجراءات</th>
                                                @endcanany
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($dayMachines as $machine)
                                                <tr class="border-t hover:bg-white">
                                                    <td class="px-3 py-2">{{ $loop->iteration }}</td>
                                                    <td class="px-3 py-2">{{ $machine->machine->name ?? '-' }}</td>
                                                    <td class="px-3 py-2">{{ $machine->gun->name ?? '-' }}</td>
                                                    <td class="px-3 py-2">{{ number_format($machine->start_counter) }}</td>
                                                    <td class="px-3 py-2">{{ number_format($machine->end_counter) }}</td>
                                                    <td class="px-3 py-2">{{ number_format($machine->net) }}</td>
                                                    <td class="px-3 py-2">{{ number_format($machine->price) }}</td>
                                                    <td class="px-3 py-2">{{ number_format($machine->total) }}</td>
                                                    @canany(['machine_details.edit', 'machine_details.delete'])
                                                        <td class="px-3 py-2 flex gap-2">
                                                            @can('machine_details.edit')
                                                                <a href="{{ route('machine_detail.edit', $machine->id) }}"
                                                                    class="bg-primary-strong text-white px-3 py-1 rounded-lg hover:bg-primary-strong">تعديل</a>
                                                            @endcan
                                                            @can('machine_details.delete')
                                                                <form action="{{ route('machine_detail.delete', $machine->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                        class="delete-btn bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700">حذف</button>
                                                                </form>
                                                            @endcan
                                                        </td>
                                                    @endcanany
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center bg-yellow-50 border border-yellow-300 text-yellow-700 rounded-lg p-4">
                                لا توجد أي عمليات متاحة حاليًا.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('messages')

    <script>
        function toggleDetails(id) {
            const details = document.getElementById(`details-${id}`);
            const icon = document.getElementById(`icon-${id}`);
            if (!details) return;
            details.classList.toggle('hidden');
            if (icon) icon.classList.toggle('rotate-180');
        }

        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                const form = this.closest('form');

                Swal.fire({
                    title: 'هل أنت متأكد؟',
                    text: "لن تتمكن من التراجع عن هذه العملية!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'نعم، احذفها',
                    cancelButtonText: 'إلغاء'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
