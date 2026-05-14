@extends('layout')

@section('content')
<section class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Nhật ký kho</h2>
        <a href="{{ route('inventory.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded-md shadow hover:bg-green-700 transition">
            + Thêm nhật ký
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-auto">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-indigo-50 text-indigo-700 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Vật liệu</th>
                    <th class="px-4 py-3">Loại thao tác</th>
                    <th class="px-4 py-3">Số lượng</th>
                    <th class="px-4 py-3">Đơn vị</th>
                    <th class="px-4 py-3">Ghi chú</th>
                    <th class="px-4 py-3">Ngày tạo</th>
                    <th class="px-4 py-3 text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="px-4 py-3">{{ $log->id }}</td>
                    <td class="px-4 py-3">{{ $log->material->name }}</td>
                    <td class="px-4 py-3">
                        @if($log->action == 'import')
                            <span class="text-green-600 font-semibold">Nhập</span>
                        @elseif($log->action == 'export')
                            <span class="text-red-500 font-semibold">Xuất</span>
                        @else
                            <span class="text-yellow-600 font-semibold">Điều chỉnh</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">{{ $log->quantity }}</td>
                    <td class="px-4 py-3">{{ $log->unit }}</td>
                    <td class="px-4 py-3">{{ $log->note }}</td>
                    <td class="px-4 py-3">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('inventory.edit', $log->id) }}"
                               class="px-3 py-1 bg-blue-500 text-white rounded text-xs hover:bg-blue-600 transition">
                                Sửa
                            </a>
                            <form action="{{ route('inventory.destroy', $log->id) }}" method="POST"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa nhật ký này?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1 bg-red-500 text-white rounded text-xs hover:bg-red-600 transition">
                                    Xóa
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                        Không có nhật ký nào.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $logs->links() }}
    </div>
</section>
@endsection