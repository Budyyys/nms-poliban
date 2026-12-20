<div class="surat-container" style="font-family: 'Times New Roman', serif; font-size: 13px; color: #000; padding: 20px;">

    <table style="width: 100%; border-collapse: collapse; border: none;">
        <tr>
            <td style="width: 150px; text-align: center; vertical-align: middle; padding: 0;">
                <img src="{{ public_path('images/Logo_Poliban.png') }}" style="width: 140px; height: auto;">
            </td>
            
            <td style="text-align: center; vertical-align: middle; padding: 0;">
                <div style="font-size: 20px; text-transform: uppercase; line-height: 1.2;">
                    Kementerian Pendidikan Tinggi,<br>
                    Sains, dan Teknologi<br>
                    Politeknik Negeri Banjarmasin
                </div>
                <div style="font-size: 20px; font-weight: bold; text-transform: uppercase; margin: 5px 0;">
                    Jurusan Teknik Elektro
                </div>
                <div style="font-size: 12px; line-height: 1.3;">
                    Jalan Brigjen H. Hasan Basri (Komplek ULM) Kayutangi, Banjarmasin 70123<br>
                    Telepon: (0511) 3305052, 3308245, Faksimili: 0511-3308244<br>
                    Laman: poliban.ac.id, E-mail: elektro@poliban.ac.id
                </div>
            </td>
            
            <td style="width: 120px; padding: 0;"></td>
        </tr>
    </table>

    <div style="margin-top: 10px; margin-bottom: 24px;">
        <div style="border-top: 1px solid #000; margin-bottom: 2px;"></div>
        <div style="border-top: 3px solid #000;"></div>
    </div>

    <div style="text-align: center; margin-bottom: 20px;">
        <div style="font-weight: bold; text-decoration: underline; font-size: 14px;">
            {{ $judul_surat }}
        </div>
        <div>Periode: {{ $periode_label }}</div>
    </div>

    <table style="width: 100%; border-collapse: collapse; margin-bottom: 24px;">
        <thead>
            <tr>
                @foreach ($headings as $h)
                    <th style="border: 1px solid #000; padding: 6px; background: #eee; font-size: 12px;">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td style="border: 1px solid #000; padding: 6px; font-size: 12px;">{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headings) }}" style="border: 1px solid #000; padding: 10px; text-align: center;">
                        Tidak ada data pada periode ini
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table style="width: 100%; margin-top: 40px;">
        <tr>
            <td style="width: 60%;"></td>
            <td style="text-align: center;">
                <div>{{ $dibuat_pada }}</div>
                <div>Mengetahui,</div>
                <div style="height: 60px;"></div>
                <div style="font-weight: bold; text-decoration: underline;">Agus Setiyo Budi Nugroho, S.T., M.Kom.</div>
                <div>NIP: 19750811 200012 1 002</div>
            </td>
        </tr>
    </table>

</div>
