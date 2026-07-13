<div class="row g-3">

    <div class="col-md-6">

        <label class="form-label fw-semibold">

            Nama Produk

        </label>

        <input
            type="text"
            name="nama_produk"
            class="form-control"
            value="{{ old('nama_produk',$produk->nama_produk ?? '') }}"
            required>

    </div>

    <div class="col-md-6">

        <label class="form-label fw-semibold">

            Kategori Produk

        </label>

        <input
            type="text"
            name="kategori_produk"
            class="form-control"
            value="{{ old('kategori_produk',$produk->kategori_produk ?? '') }}"
            required>

    </div>

    <div class="col-md-6">

        <label class="form-label fw-semibold">

            Harga

        </label>

        <div class="input-group">

            <span class="input-group-text">

                Rp

            </span>

            <input
                type="number"
                name="harga"
                class="form-control"
                value="{{ old('harga',$produk->harga ?? '') }}"
                required>

        </div>

    </div>

    <div class="col-md-6">

        <label class="form-label fw-semibold">

            Stok

        </label>

        <input
            type="number"
            name="stok"
            class="form-control"
            value="{{ old('stok',$produk->stok ?? '') }}"
            required>

    </div>

    <div class="col-md-12">

        <label class="form-label fw-semibold">

            Deskripsi

        </label>

        <textarea
            name="deskripsi"
            rows="3"
            class="form-control">{{ old('deskripsi',$produk->deskripsi ?? '') }}</textarea>

    </div>
    <div class="col-md-6">

        <label class="form-label fw-semibold">
            Gambar Produk
        </label>

        <input
            type="file"
            name="gambar"
            class="form-control"
            accept="image/*">

        @if(!empty($produk->gambar))
        <img src="{{ Storage::url($produk->gambar) }}" width="80">
        @endif

    </div>

    <div class="col-md-6">

        <label class="form-label fw-semibold">

            Status

        </label>

        <select
            name="status"
            class="form-select">

            <option value="1"
                {{ old('status',$produk->status ?? '') == 1 ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="0"
                {{ old('status',$produk->status ?? '') == 0 ? 'selected' : '' }}>
                Tidak Aktif
            </option>

        </select>

    </div>

</div>