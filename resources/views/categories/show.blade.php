{{-- resources/views/categories/show.blade.php --}}
@extends('layouts.master')

@section('title', $category->name)

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-tag text-primary me-2"></i>
        {{ $category->name }}
    </h4>

    <div class="d-flex gap-2">
        <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline-primary">
            <i class="bi bi-pencil me-1"></i>
            Edit
        </a>
        <a href="{{ route('categories.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Slug</dt>
            <dd class="col-sm-9"><code>{{ $category->slug }}</code></dd>

            <dt class="col-sm-3">Deskripsi</dt>
            <dd class="col-sm-9">{{ $category->description ?: '—' }}</dd>

            <dt class="col-sm-3">Status</dt>
            <dd class="col-sm-9">
                @if ($category->is_active)
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-secondary">Nonaktif</span>
                @endif
            </dd>

            <dt class="col-sm-3">Jumlah Produk</dt>
            <dd class="col-sm-9">{{ $category->products_count }}</dd>
        </dl>
    </div>
</div>

<h6 class="fw-bold mb-3">Produk dalam Kategori Ini</h6>

<div class="card border-0 shadow-sm" style="border-radius:12px;">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Status</th>
                        <th class="text-end">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->status->value ?? $product->status }}</td>
                            <td class="text-end">{{ $product->formatted_price }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                Belum ada produk di kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $products->links() }}
        </div>
    </div>
</div>

@endsection
