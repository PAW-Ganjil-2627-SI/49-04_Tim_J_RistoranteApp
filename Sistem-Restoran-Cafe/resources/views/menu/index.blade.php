<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Restoran</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>

    <div class="container">
        <h1>Menu Restoran</h1>

        <div class="filter">
            @foreach ($kategoriList as $i => $kat)
                <button type="button" data-filter="{{ $kat }}" class="{{ $i === 0 ? 'aktif' : '' }}">
                    {{ $kat }}
                </button>
            @endforeach
        </div>

        <form method="POST" action="{{ route('orders.process') }}">
            @csrf
            <div class="menu">
                @foreach ($menus as $item)
                    <label class="menu-card" data-kategori="{{ $item->kategori }}" data-harga="{{ $item->harga }}">
                        <input type="checkbox" name="menu[]" value="{{ $item->id }}"
                            {{ in_array($item->id, $dipilih) ? 'checked' : '' }}>
                        <h3>{{ $item->nama }}</h3>
                        <p>{{ $item->kategori }}</p>
                        <p>Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                    </label>
                @endforeach
            </div>

            <div class="total">
                <p><span id="jumlah">{{ count($dipilih) }}</span> Item Selected</p>
                <h2 id="total">Rp {{ number_format($total, 0, ',', '.') }}</h2>

                <button type="submit" class="order">Lihat Pesanan</button>
               <a href="{{ route('menus.index') }}" class="order" style="text-decoration: none; display: inline-block;">Kelola Menu (CRUD)</a>
                @if ($errors->has('menu'))
                    <p class="error">{{ $errors->first('menu') }}</p>
                @endif
            </div>
        </form>

        @if (!empty($ringkasan) && count($ringkasan) > 0)
            <div class="ringkasan">
                <h3>Ringkasan Pesanan</h3>
                @foreach ($ringkasan as $item)
                    <p>{{ $item->nama }} - Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                @endforeach
                <p class="success">Total: Rp {{ number_format($total, 0, ',', '.') }}</p>
            </div>
        @endif
    </div>

    <script>
        const kartu = document.querySelectorAll(".menu-card");
        const tombolFilter = document.querySelectorAll(".filter button");

        tombolFilter.forEach(function (tombol) {
            tombol.addEventListener("click", function () {
                const kategori = tombol.dataset.filter;
                tombolFilter.forEach(function (t) { t.classList.remove("aktif"); });
                tombol.classList.add("aktif");

                kartu.forEach(function (k) {
                    const tampil = kategori === "ALL" || k.dataset.kategori === kategori;
                    k.style.display = tampil ? "block" : "none";
                });
            });
        });

        function hitungTotal() {
            let jumlah = 0;
            let total = 0;

            kartu.forEach(function (k) {
                if (k.querySelector("input").checked) {
                    jumlah++;
                    total += parseInt(k.dataset.harga);
                }
            });

            document.getElementById("jumlah").textContent = jumlah;
            document.getElementById("total").textContent = "Rp " + total.toLocaleString("id-ID");
        }

        kartu.forEach(function (k) {
            k.querySelector("input").addEventListener("change", hitungTotal);
        });
    </script>
</body>
</html>