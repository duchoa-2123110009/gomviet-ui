@extends('layout')

@section('content')
<section class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Danh sách Đặt chỗ</h2>
        <a href="{{ route('bookings.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded-md shadow hover:bg-green-700 transition">
            + Thêm Đặt chỗ
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-auto">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-indigo-50 text-indigo-700 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Workshop</th>
                    <th class="px-4 py-3">Khách hàng</th>
                    <th class="px-4 py-3">SĐT</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Số lượng</th>
                    <th class="px-4 py-3">Trạng thái</th>
                    <th class="px-4 py-3">Thanh toán</th>
                    <th class="px-4 py-3">Tổng tiền</th>
                    <th class="px-4 py-3">Ghi chú</th>
                    <th class="px-4 py-3">Tạo lúc</th>
                    <th class="px-4 py-3">Cập nhật</th>
                    <th class="px-4 py-3 text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $bk)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="px-4 py-3">{{ $bk->id }}</td>
                    <td class="px-4 py-3">{{ $bk->workshop->title ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $bk->customer_name }}</td>
                    <td class="px-4 py-3">{{ $bk->customer_phone }}</td>
                    <td class="px-4 py-3">{{ $bk->customer_email }}</td>
                    <td class="px-4 py-3">{{ $bk->seats }}</td>
                    <td class="px-4 py-3">
                        @if($bk->status == 'confirmed')
                            <span class="text-green-600 font-semibold">Đã xác nhận</span>
                        @elseif($bk->status == 'canceled')
                            <span class="text-red-500 font-semibold">Đã hủy</span>
                        @else
                            <span class="text-yellow-600 font-semibold">Chờ xác nhận</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if($bk->payment_status == 'paid')
                            <span class="text-green-600 font-semibold">Đã thanh toán</span>
                        @else
                            <span class="text-gray-500">Chưa thanh toán</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">{{ number_format($bk->total_amount, 0, ',', '.') }} đ</td>
                    <td class="px-4 py-3">{{ $bk->note }}</td>
                    <td class="px-4 py-3">{{ $bk->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3">{{ $bk->updated_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('bookings.edit', $bk->id) }}"
                               class="px-3 py-1 bg-green-500 text-black rounded text-xs hover:bg-blue-600 transition">
                                Sửa
                            </a>
                            <form action="{{ route('bookings.destroy', $bk->id) }}" method="POST"
                                  onsubmit="return confirm('Bạn có chắc muốn xóa đặt chỗ này?')">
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
                    <td colspan="13" class="px-4 py-6 text-center text-gray-500">
                        Không có đặt chỗ nào.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $bookings->links() }}
    </div>
</section>
@endsection