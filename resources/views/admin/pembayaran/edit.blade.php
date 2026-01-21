<x-layouts.admin title="Edit Tipe Pembayaran">
    <div class="container mx-auto p-10">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-2xl mb-6">Edit Tipe Pembayaran</h2>

                <form class="space-y-4" method="POST"
                    action="{{ route('admin.pembayaran.update', $tipePembayaran->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Nama</span>
                        </label>
                        <input type="text" name="nama" placeholder="Contoh: QRIS / Transfer / Cash"
                            class="input input-bordered w-full"
                            value="{{ old('nama', $tipePembayaran->nama) }}" required />
                    </div>

                    <div class="card-actions justify-end mt-6">
                        <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-ghost">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        @if ($errors->any())
            <div class="toast toast-bottom toast-center z-50 mt-4">
                <ul class="alert alert-error">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

            <script>
                setTimeout(() => {
                    document.querySelector('.toast')?.remove()
                }, 5000)
            </script>
        @endif
    </div>
</x-layouts.admin>
