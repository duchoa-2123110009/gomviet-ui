@extends('layout')

@section('content')
<section class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Danh sách Vật liệu</h2>
        <a href="{{ route('materials.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded-md shadow hover:bg-green-700 transition">
            + Thêm Vật liệu
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-sm text-left text-gray-700">
            <thead class="bg-indigo-50 text-indigo-700 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Tên vật liệu</th>
                    <th class="px-4 py-3">Mô tả</th>
                    <th class="px-4 py-3">Số lượng</th>
                    <th class="px-4 py-3">Đơn vị</th>
                    <th class="px-4 py-3">Ngày nhập</th>
                    <th class="px-4 py-3 text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materials as $mt)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="px-4 py-3">{{ $mt->id }}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">{{ $mt->name }}</td>
                    <td class="px-4 py-3">{{ $mt->description }}</td>
                    <td class="px-4 py-3">{{ $mt->quantity }}</td>
                    <td class="px-4 py-3">{{ $mt->unit }}</td>
                    <td class="px-4 py-3">
                        {{ $mt->import_date ? \Carbon\Carbon::parse($mt->import_date)->format('d/m/Y') : '-' }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('materials.edit', $mt->id) }}"
                               class="px-3 py-1 bg-blue-500 text-white rounded text-xs hover:bg-blue-600 transition">
                                Sửa
                            </a>
                            <form action="{{ route('materials.destroy', $mt->id) }}" method="POST"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa vật liệu này?')">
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
                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                        Không có vật liệu nào được tạo.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $materials->links() }}
    </div>
</section>
@endsection