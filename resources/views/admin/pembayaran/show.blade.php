<x-layouts.admin title="Detail Tipe Pembayaran">
    @if (session('success'))
        <div class="toast toast-bottom toast-center z-50">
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
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">
                <h2 class="card-title text-2xl mb-6">Detail Tipe Pembayaran</h2>

                <form class="space-y-4">
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-semibold">Nama</span>
                        </label>
                        <input type="text" class="input input-bordered w-full"
                            value="{{ $tipePembayaran->nama }}" disabled />
                    </div>

                    <div class="card-actions justify-end mt-6">
                        <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-ghost">Kembali</a>
                        <a href="{{ route('admin.pembayaran.edit', $tipePembayaran->id) }}"
                            class="btn btn-primary">Edit</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>
