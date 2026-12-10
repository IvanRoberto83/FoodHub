@extends('layouts.admin')

@section('title', 'Manajemen Kategori')

@section('content')
<div class="admin-page-heading">
    <h1 class="fw-bold mb-1">Manajemen Kategori Makanan</h1>
    <p class="text-muted small mb-0">Kelola master kategori menu makanan di FoodHub.</p>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <button class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCreateCategory">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </button>
</div>

<div class="admin-table-card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0 table-hover">
            <thead class="table-light small text-uppercase text-secondary">
                <tr>
                    <th class="ps-4">No</th>
                    <th>Gambar</th>
                    <th>Nama Kategori</th>
                    <th>Slug URL</th>
                    <th>Jumlah Menu</th>
                    <th class="pe-4 text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $index => $cat)
                    @php
                        if (!$cat->image) {
                            $catImageUrl = 'https://picsum.photos/seed/' . $cat->slug . '/100/100';
                        } elseif (str_starts_with($cat->image, 'http://') || str_starts_with($cat->image, 'https://')) {
                            $catImageUrl = $cat->image;
                        } elseif (file_exists(public_path($cat->image))) {
                            $catImageUrl = asset($cat->image);
                        } else {
                            $catImageUrl = asset('storage/' . $cat->image);
                        }
                    @endphp
                    <tr>
                        <td class="ps-4 text-muted">{{ $categories->firstItem() + $index }}</td>
                        <td>
                            <img src="{{ $catImageUrl }}"
                                 alt="{{ $cat->name }}"
                                 class="rounded-3 shadow-sm"
                                 style="width: 44px; height: 44px; object-fit: cover;">
                        </td>
                        <td class="fw-bold text-dark">{{ $cat->name }}</td>
                        <td><code>{{ $cat->slug }}</code></td>
                        <td>
                            <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                                {{ $cat->menus_count }} Menu
                            </span>
                        </td>
                        <td class="pe-4 text-end">
                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEditCategory{{ $cat->id }}">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                            <button class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#delete-category-{{ $cat->id }}">
                                <i class="bi bi-trash"></i> Hapus
                            </button>

                            {{-- Modal Hapus Konfirmasi --}}
                            <x-confirm-modal
                                id="delete-category-{{ $cat->id }}"
                                title="Hapus Kategori?"
                                confirm-text="Ya, Hapus"
                                confirm-class="btn-danger"
                                form-action="{{ route('admin.categories.destroy', $cat) }}"
                                method="DELETE"
                                icon="bi-trash-fill"
                                icon-class="text-danger"
                                >
                                <p>Apakah Anda yakin ingin menghapus kategori <strong>{{ $cat->name }}</strong>? Kategori yang memiliki menu tidak dapat dihapus.</p>
                            </x-confirm-modal>
                        </td>
                    </tr>

                    {{-- Modal Edit --}}
                    <div class="modal fade" id="modalEditCategory{{ $cat->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow rounded-4">
                                <form action="{{ route('admin.categories.update', $cat) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-bold">Edit Kategori</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body py-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Nama Kategori</label>
                                            <input type="text" name="name" class="form-control rounded-3" value="{{ $cat->name }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Ubah Foto Kategori</label>
                                            <div class="mb-2">
                                                <label class="form-label fw-semibold small text-muted mb-1">Foto Saat Ini</label><br>
                                                <img src="{{ $catImageUrl }}" alt="{{ $cat->name }}" class="rounded-3 shadow-sm border" style="height: 140px; object-fit: cover;">
                                            </div>
                                            <label class="form-label fw-semibold small text-muted">Ganti Foto Baru (Opsional)</label>
                                            <input type="file" name="image" class="form-control rounded-3 @error('image') is-invalid @enderror" accept="image/*" data-category-image-input>
                                            @error('image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="mt-3 d-none" data-category-image-preview>
                                                <span class="text-muted small d-block mb-1">Preview Foto Baru:</span>
                                                <img src="" alt="Pratinjau foto kategori baru" class="rounded-3 shadow-sm border" style="height: 140px; max-width: 100%; object-fit: cover;" data-category-image-preview-image>
                                            </div>
                                            <label class="form-label fw-semibold small text-muted d-block mt-1">Hapus Foto</label>
                                            <div class="form-check">
                                                <input type="checkbox" name="remove_image" value="1" class="form-check-input" id="removeCategoryImage{{ $cat->id }}">
                                                <label class="form-check-label small" for="removeCategoryImage{{ $cat->id }}">Hapus foto kategori saat ini.</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 pt-0">
                                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            <div class="d-flex justify-content-center">
                {{ $categories->links() }}
            </div>
        </div>
    @endif
</div>

{{-- Modal Create Category --}}
<div class="modal fade" id="modalCreateCategory" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Tambah Kategori Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kategori</label>
                        <input type="text" name="name" class="form-control rounded-3" placeholder="Contoh: Aneka Jus, Seafood..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto Kategori</label>
                        <div class="mb-2">
                            <label class="form-label fw-semibold small text-muted mb-1">Foto Saat Ini</label><br>
                            <img src="https://picsum.photos/seed/default/100/100" id="currentImage" alt="Default Image" class="rounded-3 shadow-sm border" style="height: 140px; object-fit: cover;">
                            <label class="form-label fw-semibold small text-muted d-block mt-1">Foto default akan digunakan jika tidak diunggah.</label>
                            <input type="file" name="image" id="menuImageInput" class="form-control rounded-3 @error('image') is-invalid @enderror" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Tambah Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
<<<<<<< Updated upstream

<script>
document.querySelectorAll('[data-category-image-input]').forEach(function(input) {
    const modal = input.closest('.modal');
    const preview = modal.querySelector('[data-category-image-preview]');
    const previewImage = preview.querySelector('[data-category-image-preview-image]');
    let previewUrl;

    input.addEventListener('change', function() {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        const file = input.files[0];
        if (!file) {
            preview.classList.add('d-none');
            previewImage.removeAttribute('src');
            return;
        }

        previewUrl = URL.createObjectURL(file);
        previewImage.src = previewUrl;
        preview.classList.remove('d-none');
    });
});
</script>
=======
>>>>>>> Stashed changes
@endsection