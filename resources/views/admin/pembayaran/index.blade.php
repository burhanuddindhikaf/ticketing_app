<x-layouts.admin title="Manajemen Tipe Pembayaran">
    @if (session('success'))
        <div class="toast toast-bottom toast-center">
            <div class="alert alert-success">
                <span>{{ session('success') }}</span>
            </div>
        </div>

        <script>
            setTimeout(() => {
                document.querySelector('.toast')?.remove()
            }, 3000)
        </script>
    @endif

    <div class="container mx-auto p-10">
        <div class="flex">
            <h1 class="text-3xl font-semibold mb-4">Manajemen Tipe Pembayaran</h1>
            <a href="{{ route('admin.pembayaran.create') }}" class="btn btn-primary ml-auto">
                Tambah Tipe Pembayaran
            </a>
        </div>

        <div class="overflow-x-auto rounded-box bg-white p-5 shadow-xs">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th class="w-56">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tipePembayarans as $index => $tp)
                        <tr>
                            <th>{{ $index + 1 }}</th>
                            <td class="font-medium">{{ $tp->nama }}</td>
                            <td>
                                <a href="{{ route('admin.pembayaran.show', $tp->id) }}"
                                    class="btn btn-sm btn-info mr-2">Detail</a>

                                <a href="{{ route('admin.pembayaran.edit', $tp->id) }}"
                                    class="btn btn-sm btn-primary mr-2">Edit</a>

                                <button class="btn btn-sm bg-red-500 text-white" onclick="openDeleteModal(this)"
                                    data-id="{{ $tp->id }}" data-nama="{{ $tp->nama }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">Tidak ada tipe pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Delete Modal -->
    <dialog id="delete_modal" class="modal">
        <form method="POST" class="modal-box">
            @csrf
            @method('DELETE')

            <input type="hidden" id="delete_id">

            <h3 class="text-lg font-bold mb-2">Hapus Tipe Pembayaran</h3>
            <p class="mb-4">
                Apakah Anda yakin ingin menghapus <span class="font-semibold" id="delete_nama"></span>?
            </p>

            <div class="modal-action">
                <button class="btn btn-primary" type="submit">Hapus</button>
                <button class="btn" onclick="delete_modal.close()" type="reset">Batal</button>
            </div>
        </form>
    </dialog>

    <script>
        function openDeleteModal(button) {
            const id = button.dataset.id;
            const nama = button.dataset.nama;

            const form = document.querySelector('#delete_modal form');
            document.getElementById('delete_id').value = id;
            document.getElementById('delete_nama').textContent = nama;

            // Set action dengan parameter ID
            form.action = `/admin/pembayaran/${id}`;

            delete_modal.showModal();
        }
    </script>
</x-layouts.admin>
