
{{-- Tombol aksi baris tabel/kartu --}}
<div class="flex flex-wrap items-center justify-end gap-2">
    @isset($lihat)
        <a href="{{ $lihat }}"
           class="kp-aksi inline-flex items-center justify-center leading-none bg-brand-700 text-white hover:bg-brand-800">
            Kelola
        </a>
    @endisset

    <a href="{{ $ubah }}"
       class="kp-aksi inline-flex items-center justify-center leading-none bg-surface text-brand-800 hover:bg-brand-100">
        Edit
    </a>

    <form action="{{ $hapus }}" method="POST"
          class="m-0 flex items-center"
          onsubmit="return confirmHapusKospoint(event, @js($konfirmasi))">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="kp-aksi inline-flex items-center justify-center leading-none bg-red-50 text-red-600 hover:bg-red-100">
            Hapus
        </button>
    </form>
</div>
