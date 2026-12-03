<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frusphone Product Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">


        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                    Frusphone Product Management
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Akses Khusus Admin Untuk Kelola stok produk dengan mudah.
                </p>
            </div>

            <a href="{{ route('products.create') }}"
               class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Tambah Produk
            </a>
        </div>

        <!-- notif -->
        @if(session('success'))
            <div id="success-alert" class="mb-6 flex items-center justify-between rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3.5 text-emerald-800 shadow-sm">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="document.getElementById('success-alert').remove()"
                        class="text-emerald-600 hover:text-emerald-900 p-1 rounded-lg hover:bg-emerald-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        @endif

        <!-- tampilan total -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Model Produk</p>
                    <span class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-2xl font-bold text-slate-900">
                    {{ $products->count() }} <span class="text-sm font-normal text-slate-500">Varian</span>
                </p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Unit Stok</p>
                    <span class="p-2 bg-emerald-50 text-emerald-600 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-2xl font-bold text-slate-900">
                    {{ $products->sum('stock') }} <span class="text-sm font-normal text-slate-500">Unit</span>
                </p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200/80 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Stok Menipis (&le; 2)</p>
                    <span class="p-2 bg-amber-50 text-amber-600 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                        </svg>
                    </span>
                </div>
                <p class="mt-2 text-2xl font-bold text-amber-600">
                    {{ $products->where('stock', '<=', 2)->count() }} <span class="text-sm font-normal text-slate-500">Produk</span>
                </p>
            </div>
        </div>

     
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <th class="pl-6 pr-3 py-3.5 w-12">No</th>
                            <th class="px-4 py-3.5 min-w-[230px]">Nama Produk</th>
                            <th class="px-4 py-3.5 min-w-[280px]">Deskripsi</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Harga</th>
                            <th class="px-4 py-3.5 whitespace-nowrap">Stok</th>
                            <th class="pl-4 pr-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="productTableBody" class="divide-y divide-slate-100 text-sm">
                        @forelse($products as $product)
                            @php
                                $stockStatus = $product->stock == 0 ? 'empty' : ($product->stock <= 2 ? 'low' : 'ready');
                            @endphp
                            <tr class="product-row hover:bg-slate-50/90 transition-colors"
                                data-name="{{ strtolower($product->name . ' ' . ($product->description ?? '')) }}"
                                data-stock="{{ $stockStatus }}">
                                
                                <td class="pl-6 pr-3 py-4 text-slate-400 font-medium">
                                    {{ $loop->iteration }}
                                </td>

                                <!-- Nama Produk -->
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <div>
                                            <div class="font-semibold text-slate-900 leading-snug">
                                                {{ $product->name }}
                                            </div>
                                            <div class="text-xs text-slate-400 mt-0.5">
                                                ID #{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Deskripsi -->
                                <td class="px-4 py-4 max-w-md">
                                    <p class="text-slate-1000 line-clamp-4 leading-relaxed text-xs sm:text-sm"
                                       title="{{ $product->description ?? '' }}">
                                        {{ $product->description ?? '-' }}
                                    </p>
                                </td>

                                <!-- Harga -->
                                <td class="px-4 py-4 whitespace-nowrap font-semibold text-slate-900 tabular-nums">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>

                                <!-- Stok -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    @if($product->stock == 0)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                            Habis (0)
                                        </span>
                                    @elseif($product->stock <= 2)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Menipis ({{ $product->stock }})
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            {{ $product->stock }} Unit
                                        </span>
                                    @endif
                                </td>

                                <!-- icon edit dan hapus nyuk-->
                                <td class="pl-4 pr-6 py-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ route('products.edit', $product->id) }}"
                                           title="Edit Produk"
                                           class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-medium text-slate-600 bg-slate-100 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition-colors">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                            </svg>
                                            Edit
                                        </a>

                                        <form action="{{ route('products.destroy', $product->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    title="Hapus Produk"
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-medium text-[oklch(58.6%_0.253_17.585)] bg-[oklch(58.6%_0.253_17.585)/10] hover:bg-[oklch(58.6%_0.253_17.585)] hover:text-white rounded-lg transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <svg class="w-10 h-10 mb-2 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                                        </svg>
                                        <p class="text-sm font-medium text-slate-600">Belum ada produk</p>
                                        <p class="text-xs mt-0.5">Klik tombol "+ Tambah Produk" di atas untuk mulai mengisi katalog.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                      
                    </tbody>
                </table>
            </div>

            <!-- kasih footer duls -->
            <div class="px-6 py-3.5 bg-slate-50/70 border-t border-slate-200/80 flex items-center justify-between text-xs text-slate-500">
                <span>Menampilkan <strong id="visibleCount" class="text-slate-700">{{ $products->count() }}</strong> dari <strong class="text-slate-700">{{ $products->count() }}</strong> produk</span>
            </div>

        </div>

    </div>


</body>
</html>