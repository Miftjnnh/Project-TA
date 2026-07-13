<div class="row">

    <!-- Nama Hewan -->
    <div class="col-12 mb-3">

        <div class="form-floating">

            <input
                type="text"
                class="form-control"
                id="nama_hewan"
                name="nama_hewan"
                value="{{ old('nama_hewan', $hewan->nama_hewan ?? '') }}"
                placeholder="Nama Hewan"
                required>

            <label for="nama_hewan">

                Nama Hewan

            </label>

        </div>

    </div>

</div>

<div class="row">

    <!-- Jenis Hewan -->
    <div class="col-md-6 mb-3">

        <div class="form-floating">

            <input
                type="text"
                class="form-control"
                id="jenis_hewan"
                name="jenis_hewan"
                value="{{ old('jenis_hewan', $hewan->jenis_hewan ?? '') }}"
                placeholder="Jenis Hewan"
                required>

            <label for="jenis_hewan">

                Jenis Hewan

            </label>

        </div>

    </div>

    <!-- Ras Hewan -->
    <div class="col-md-6 mb-3">

        <div class="form-floating">

            <input
                type="text"
                class="form-control"
                id="ras_hewan"
                name="ras_hewan"
                value="{{ old('ras_hewan', $hewan->ras_hewan ?? '') }}"
                placeholder="Ras Hewan">

            <label for="ras_hewan">

                Ras Hewan

            </label>

        </div>

    </div>

</div>

<div class="row">

    <!-- Jenis Kelamin -->
    <div class="col-md-6 mb-3">

        <div class="form-floating">

            <select
                name="jenis_kelamin"
                id="jenis_kelamin"
                class="form-select"
                required>

                <option
                    value="Jantan"
                    {{ old('jenis_kelamin', $hewan->jenis_kelamin ?? '') == 'Jantan' ? 'selected' : '' }}>

                    Jantan

                </option>

                <option
                    value="Betina"
                    {{ old('jenis_kelamin', $hewan->jenis_kelamin ?? '') == 'Betina' ? 'selected' : '' }}>

                    Betina

                </option>

            </select>

            <label for="jenis_kelamin">

                Jenis Kelamin

            </label>

        </div>

    </div>

    <!-- Umur -->
    <div class="col-md-6 mb-3">

        <div class="form-floating">

            <input
                type="number"
                min="0"
                class="form-control"
                id="umur"
                name="umur"
                value="{{ old('umur', $hewan->umur ?? '') }}"
                placeholder="Umur"
                required>

            <label for="umur">

                Umur (Tahun)

            </label>

        </div>

    </div>

</div>

<!-- Catatan -->
<div class="mb-3">

    <div class="form-floating">

        <textarea
            class="form-control"
            name="catatan"
            id="catatan"
            placeholder="Catatan"
            style="height: 120px">{{ old('catatan', $hewan->catatan ?? '') }}</textarea>

        <label for="catatan">

            Catatan Tambahan

        </label>

    </div>

    <small class="text-muted">

        Opsional. Misalnya riwayat penyakit, alergi, kondisi khusus, atau informasi penting lainnya.

    </small>

</div>