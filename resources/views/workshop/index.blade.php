@extends('layout')

@section('content')
<section class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Danh sách Workshop</h2>
        <a href="{{ route('workshops.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded-md shadow hover:bg-green-700 transition">
            + Thêm Workshop
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="w-full text-sm text-left text-gray-700">
            <thead class="bg-indigo-50 text-indigo-700 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Tiêu đề</th>
                    <th class="px-4 py-3">Thời gian</th>
                    <th class="px-4 py-3">Địa điểm</th>
                    <th class="px-4 py-3 text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($workshops as $ws)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="px-4 py-3">{{ $ws->id }}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">{{ $ws->title }}</td>
                    <td class="px-4 py-3">
                        <span class="block text-sm text-gray-600">
                            {{ \Carbon\Carbon::parse($ws->start_time)->format('d/m/Y H:i') }}
                            -
                            {{ \Carbon\Carbon::parse($ws->end_time)->format('d/m/Y H:i') }}
                        </span>
                    </td>
                    <td class="px-4 py-3">{{ $ws->location }}</td>
                    <td class="px-4 py-3 text-center">
    <div class="flex justify-center gap-2">
        <!-- Nút Sửa -->
        <a href="{{ route('workshops.edit', $ws->id) }}"
           class="px-3 py-1 bg-yellow-500 text-white rounded text-xs hover:bg-blue-600 transition">
            Sửa
        </a>

        <!-- Nút Xóa -->
        <form action="{{ route('workshops.destroy', $ws->id) }}" method="POST"
              onsubmit="return confirm('Bạn có chắc muốn xóa workshop này?')">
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
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                        Không có workshop nào được tạo.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $workshops->links() }}
    </div>
</section>
@endsection