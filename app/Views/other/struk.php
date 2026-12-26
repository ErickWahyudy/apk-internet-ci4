<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Nota Pembayaran <?= esc((string)$id) ?></title>
    <link rel="shortcut icon" href="<?= base_url('themes/kassandra-wifi/img/favicon.ico') ?>" type="image/x-icon">
    <meta name="description" content="Nota pembayaran layanan hotspot SETYANET">
    <style>
    * {
        box-sizing: border-box
    }

    body {
        font-family: Arial, sans-serif;
        font-size: 12px;
        margin: 0;
        padding: 20px;
        background: #fff;
        color: #111
    }

    .container {
        width: 80%;
        margin: auto;
        border: 1px solid black;
        padding: 20px
    }

    .header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px
    }

    .header .logo {
        width: 20%
    }

    .header .logo img {
        max-width: 80px
    }

    .header .details {
        width: 80%;
        text-align: left
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px
    }

    .table th,
    .table td {
        border: 1px solid black;
        padding: 8px;
        text-align: left
    }

    .table th {
        background-color: #f2f2f2
    }

    .table .text-right {
        text-align: right
    }

    .table .total-row td,
    .table .total-row th {
        font-weight: bold
    }

    .footer {
        text-align: center;
        margin-top: 20px
    }

    .signature-table {
        width: 100%;
        margin-top: 20px;
        font-size: 12px;
        text-align: center
    }

    .signature-table img {
        width: 60px;
        height: 60px;
        object-fit: contain
    }

    .no-print {
        text-align: center;
        margin: 20px
    }

    .no-print button {
        padding: 8px 15px;
        cursor: pointer
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 10mm
        }

        body {
            margin: 0;
            padding: 0
        }

        .container {
            width: 100%;
            padding: 15px;
            border: 1px solid black
        }

        .no-print {
            display: none !important
        }
    }

    @media(max-width:700px) {
        .container {
            width: 100%;
            padding: 10px
        }

        .header .logo {
            width: 20%
        }

        .header .details {
            width: 80%;
            font-size: 11px
        }

        .table th,
        .table td {
            padding: 6px
        }
    }
    </style>
</head>

<body>
    <div id="loading" style="text-align:center;padding:20px">Memuat data struk...</div>
    <div id="error" style="display:none;text-align:center;color:#c0392b;padding:20px"></div>
    <div class="container" id="konten" style="display:none">
        <div class="header">
            <div class="logo">
                <img src="<?= base_url('themes/kassandra-wifi/img/setyanet.png') ?>" alt="Logo SETYANET">
            </div>
            <div class="details">
                <strong>SETYANET</strong><br>
                Jl. Raya Ngumpul - Balong, Ngumpul, Kec. Balong, Kabupaten Ponorogo, Jawa Timur 63461<br>
                Telp / WA: 081 456 141 227
            </div>
        </div>
        <table class="table" id="info"></table>
        <table class="table" id="tabelDetail"></table>
        <table class="signature-table">
            <tr>
                <td id="tanggalCetak"></td>
            </tr>
            <tr>
                <td>Diterima Oleh,<br><br><br><br><br><br>(<u>..................................</u>)</td>
                <td style="width:40%">&nbsp;</td>
                <td>Admin,<br>
                    <img src="<?= base_url('themes/kassandra-wifi/img/img/ttd-erik.jpg') ?>"
                        alt="Tanda Tangan Admin"><br>
                    (<u>Setyanet</u>)
                </td>
            </tr>
        </table>
        <br><br>
        <div class="footer">
            <p><strong>Terima Kasih Telah Melakukan Pembayaran</strong></p>
            <p>Simpanlah Struk Ini Sebagai Bukti Pembayaran</p>
        </div>
    </div>
    <div class="no-print">
        <button type="button" onclick="window.print()">Cetak Struk</button>
        <button type="button" onclick="window.location.reload()">Muat Ulang</button>
    </div>
    <script>
    const JENIS = <?= json_encode($jenis) ?>;
    const ID = <?= json_encode((string)$id) ?>;
    const API_BULANAN = <?= json_encode(base_url('home/api/v1/struk/bulanan')) ?>;
    const API_TAGIHAN_LAIN = <?= json_encode(base_url('home/api/v1/struk/tagihan-lain')) ?>;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function(c) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [c];
        });
    }

    function rupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function tglIndo(tanggal) {
        if (!tanggal || tanggal === '0000-00-00') return '-- / -- / ----';
        const p = String(tanggal).split('-');
        if (p.length !== 3) return escapeHtml(tanggal);
        const bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember'
        ];
        return p[2] + ' ' + bulan[Number(p[1]) - 1] + ' ' + p[0];
    }

    function tanggalSekarang() {
        const d = new Date();
        const bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
            'Oktober', 'November', 'Desember'
        ];
        return 'Ponorogo, ' + d.getDate() + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
    }

    async function loadStruk() {
        const loading = document.getElementById('loading');
        const error = document.getElementById('error');

        if (!ID) {
            loading.style.display = 'none';
            error.style.display = 'block';
            error.textContent = 'ID struk belum ditentukan.';
            return;
        }

        const endpoint = JENIS === 'lain' ? API_TAGIHAN_LAIN : API_BULANAN;

        try {
            const response = await fetch(endpoint + '/' + encodeURIComponent(ID), {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const json = await response.json().catch(() => null);

            if (!response.ok || !json) {
                throw new Error(json?.message || 'Gagal mengambil data struk dari API.');
            }

            if (json.status === false || json.status === 'error') {
                throw new Error(json.message || 'Data struk gagal dimuat.');
            }

            const d = json.data;

            if (!d) {
                throw new Error('Data struk tidak tersedia.');
            }

            const info = document.getElementById('info');
            const tabelDetail = document.getElementById('tabelDetail');

            const idInvoice = escapeHtml(JENIS === 'lain' ? (d.id_tagihan_lain || ID) : (d.id_tagihan || d.uuid ||
                ID));
            const nama = escapeHtml(d.nama || d.nama_pelanggan || '-');
            const alamat = escapeHtml(d.alamat || d.alamat_pelanggan || '-');

            let infoHtml = '<tr><th colspan="2">Bukti Pembayaran</th></tr>';
            infoHtml += '<tr><td>No. Invoice</td><td>' + idInvoice + '</td></tr>';
            infoHtml += '<tr><td>Nama Pelanggan</td><td>' + nama + '</td></tr>';
            infoHtml += '<tr><td>Alamat Pelanggan</td><td>' + alamat + '</td></tr>';

            if (JENIS === 'bulanan') {
                infoHtml += '<tr><td>ID Paket</td><td>' + escapeHtml(d.id_paket || '-') + '</td></tr>';
                infoHtml += '<tr><td>Tanggal Bayar</td><td>' + escapeHtml(tglIndo(d.tgl_bayar)) + '</td></tr>';
            }

            info.innerHTML = infoHtml;

            if (JENIS === 'bulanan') {
                const bulan = escapeHtml(d.nama_bulan || d.bulan || '-');
                const tahun = escapeHtml(d.tahun || '-');
                const tagihan = Number(d.tagihan || 0);
                const ppn = Number(d.ppn || 0);
                const total = tagihan + ppn;

                tabelDetail.innerHTML =
                    '<thead><tr><th>Keterangan</th><th>QTY</th><th>Biaya</th><th>Total</th></tr></thead>' +
                    '<tbody>' +
                    '<tr><td>Iuran Hotspot WiFi Bulan ' + bulan + ' / ' + tahun + '</td><td>1</td><td>' + rupiah(
                        tagihan) + '</td><td>' + rupiah(tagihan) + '</td></tr>' +
                    //PPN belum ditampilkan 
                    // '<tr><td colspan="3" class="text-right">PPN</td><td>' + rupiah(ppn) + '</td></tr>' +
                    '<tr class="total-row"><td colspan="3" class="text-right">Total Pembayaran</td><td>' + rupiah(
                        total) + '</td></tr>' +
                    '</tbody>';
            } else {
                const keterangan = escapeHtml(d.keterangan || 'Tagihan Lain');
                const tagihan = Number(d.tagihan || 0);

                tabelDetail.innerHTML =
                    '<thead><tr><th>Deskripsi Tagihan</th><th>Total</th></tr></thead>' +
                    '<tbody><tr><td>' + keterangan + '</td><td>' + rupiah(tagihan) + '</td></tr></tbody>' +
                    '<tfoot><tr><th>Total</th><td>' + rupiah(tagihan) + '</td></tr></tfoot>';
            }

            document.getElementById('tanggalCetak').textContent = tanggalSekarang();
            loading.style.display = 'none';
            document.getElementById('konten').style.display = 'block';

            setTimeout(function() {
                window.print();
            }, 500);

        } catch (e) {
            loading.style.display = 'none';
            error.style.display = 'block';
            error.textContent = e.message || 'Terjadi kesalahan saat memuat struk.';
        }
    }

    loadStruk();
    </script>
</body>

</html>