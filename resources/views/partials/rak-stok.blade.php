{{-- Ilustrasi rak: sekaligus keterangan aturan status stok di aplikasi --}}
<ul class="rak">
    <li class="rak-tingkat">
        <div class="rak-isi" aria-hidden="true">
            <span class="tumpukan" style="--w:58px">
                <span class="kardus" style="--h:34px; --i:4"></span>
                <span class="kardus" style="--h:46px; --i:0"></span>
            </span>
            <span class="tumpukan" style="--w:76px">
                <span class="kardus" style="--h:72px; --i:1"></span>
            </span>
            <span class="tumpukan" style="--w:48px">
                <span class="kardus" style="--h:28px; --i:5"></span>
                <span class="kardus" style="--h:28px; --i:2"></span>
                <span class="kardus" style="--h:28px; --i:0"></span>
            </span>
            <span class="tumpukan" style="--w:66px">
                <span class="kardus" style="--h:54px; --i:3"></span>
            </span>
        </div>
        <div class="rak-label">
            <span class="badge text-bg-success">Stok Aman</span>
            <small>lebih dari 10</small>
        </div>
    </li>
    <li class="rak-tingkat">
        <div class="rak-isi" aria-hidden="true">
            <span class="tumpukan" style="--w:70px">
                <span class="kardus" style="--h:52px; --i:6"></span>
            </span>
            <span class="tumpukan" style="--w:50px">
                <span class="kardus" style="--h:36px; --i:7"></span>
            </span>
        </div>
        <div class="rak-label">
            <span class="badge text-bg-warning">Stok Menipis</span>
            <small>1 sampai 10</small>
        </div>
    </li>
    <li class="rak-tingkat">
        <div class="rak-isi" aria-hidden="true">
            <span class="slot-kosong"></span>
        </div>
        <div class="rak-label">
            <span class="badge text-bg-danger">Barang Habis</span>
            <small>stok 0</small>
        </div>
    </li>
</ul>
