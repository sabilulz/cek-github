<div class="contaner">
    <h3>penjualan</h3>
    <form>
        @csrf


        <!-- data penjualan -->
        <div class="mb-3">
            <label>Tanggal penjualan</label>
            <input type="date" class="form-control" name="tanggal_penjualan" required value="{{$sales->date ?? date('Y-m-d')}}">
        </div>
        <div class="mb-3">
            <label>Nama Pelanggan</label>
            <input type="text" class="form-control" name="customer_name" required value="{{$sales->customer_name ?? ''}}">
        </div>

        <h5>Tabel Item</h5>

        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#itemModal">
            + Tambah Barang
        </button>
        <table class="table table-bordered" id="salesTable">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
        <hr>
        <button type="submit" class="btn btn-primary">Simpan Penjualan</button>
    </form>
    <!-- Modal Tambah Barang -->
    <div class="modal fade" id="itemModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Barang</label>
                        <select id="modalItem" class="form-control">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($item as $i)
                            <option value="{{ $i->id }}" data-cost="{{ $i->harga_beli ?? 0 }}" data-margin="{{ $i->laba ?? 0 }}">
                                {{ $i->nama }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Qty</label>
                        <input type="number" id="modalQty" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Harga</label>
                        <input type="number" id="modalPrice" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="saveItem">Simpan</button>
                </div>
            </div>
        </div>
    </div>

</div>