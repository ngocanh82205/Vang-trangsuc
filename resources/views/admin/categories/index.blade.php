@extends('layouts.admin')

@section('title', 'Quản Lý Danh Mục')
@section('page_title', 'Danh Mục Sản Phẩm')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Danh Sách Danh Mục</h2>
            <p class="text-xs text-slate-500 mt-0.5">Quản lý các nhóm sản phẩm (Áo, Quần, Giày, Phụ kiện...)</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs shadow-md shadow-indigo-500/20 transition">
            <i class="fa-solid fa-plus"></i>
            <span>Thêm Danh Mục Mới</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm text-slate-600">
            <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-400 font-bold border-b border-slate-100">
                <tr>
                    <th class="py-3.5 px-6">Hình ảnh</th>
                    <th class="py-3.5 px-4">Tên danh mục</th>
                    <th class="py-3.5 px-4">Slug</th>
                    <th class="py-3.5 px-4 text-center">Số sản phẩm</th>
                    <th class="py-3.5 px-4">Trạng thái</th>
                    <th class="py-3.5 px-6 text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($categories as $category)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6">
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200">
                        </td>
                        <td class="py-4 px-4 font-bold text-slate-900">
                            {{ $category->name }}
                            @if($category->description)
                                <p class="text-xs text-slate-400 font-normal line-clamp-1 mt-0.5">{{ $category->description }}</p>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-xs font-mono text-slate-500">
                            {{ $category->slug }}
                        </td>
                        <td class="py-4 px-4 text-center">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                {{ $category->products_count }} sản phẩm
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            @if($category->is_active)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hiển thị
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Ẩn
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="w-8 h-8 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-600 flex items-center justify-center transition" title="Chỉnh sửa">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition" title="Xóa">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-400">
                            Chưa có danh mục nào. Hãy thêm danh mục đầu tiên!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
