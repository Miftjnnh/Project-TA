<div class="row g-3">

    <div class="col-md-6">

        <label class="form-label fw-semibold">

            Nama Layanan

        </label>

        <input
            type="text"
            name="nama_layanan"
            class="form-control"
            value="{{ old('nama_layanan',$layanan->nama_layanan ?? '') }}"
            required>

    </div>

    <div class="col-md-6">

        <label class="form-label fw-semibold">

            Kategori

        </label>

        <input
            type="text"
            name="kategori_layanan"
            class="form-control"
            value="{{ old('kategori_layanan',$layanan->kategori_layanan ?? '') }}"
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
                value="{{ old('harga',$layanan->harga ?? '') }}"
                required>

        </div>

    </div>

    <div class="col-md-6">

        <label class="form-label fw-semibold">

            Durasi (Menit)

        </label>

        <input
            type="number"
            name="durasi_menit"
            class="form-control"
            value="{{ old('durasi_menit',$layanan->durasi_menit ?? '') }}"
            required>

    </div>

    <div class="col-md-12">

        <label class="form-label fw-semibold">

            Deskripsi Layanan

        </label>

        <textarea
            name="deskripsi"
            rows="3"
            class="form-control">{{ old('deskripsi',$layanan->deskripsi ?? '') }}</textarea>

    </div>

    <div class="col-md-6">

        <label class="form-label fw-semibold">

            Status

        </label>

        <select
            name="status"
            class="form-select">

            <option value="1"
                {{ old('status',$layanan->status ?? '') == 1 ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="0"
                {{ old('status',$layanan->status ?? '') == 0 ? 'selected' : '' }}>
                Tidak Aktif
            </option>

        </select>

    </div>

</div>